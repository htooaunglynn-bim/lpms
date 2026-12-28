#!/usr/bin/env python3
"""Test upgrades and downgrades under the active balance-based tier policy."""
import argparse
import datetime
import getpass
import json
import os
import re
import secrets
import sys
from urllib import error, parse, request


class NoRedirect(request.HTTPRedirectHandler):
    def redirect_request(self, *args):
        return None


def check(condition, message):
    if not condition:
        raise RuntimeError(message)


def step(message):
    global number
    number += 1
    print(f"[{number:02}] {message}", flush=True)


def api(path, body=None, expected=None):
    role = path.split('/')[0]
    headers = {'Accept': 'application/json'}
    if role in tokens:
        headers['Authorization'] = 'Bearer ' + tokens[role]
    if body is not None:
        headers['Content-Type'] = 'application/json'
    req = request.Request(base + '/' + path, None if body is None else json.dumps(body).encode(), headers)
    label = path.split('?')[0]
    try:
        with client.open(req, timeout=30) as response:
            result = json.load(response)
    except error.HTTPError as exc:
        try:
            detail = json.load(exc)
        except ValueError:
            detail = {}
        code = detail.get('error_code')
        if expected and exc.code == 422 and code == expected:
            print('     PASS rejected', expected)
            return
        fields = ', '.join(detail.get('errors') or {})
        raise RuntimeError(f'{label} HTTP {exc.code} {code or ""} {fields}') from None
    check(not expected, f'{label} accepted a request that should fail with {expected}')
    return result.get('data')


def verify(index, balance, used):
    profile = api('customer/me')
    check(profile['member_code'] == pid and profile['uuid'] == uid, 'Customer identity mismatch')
    check(float(profile['points_balance']) == balance,
          f"Expected balance {balance}, got {profile['points_balance']}")
    state = api('customer/tier/progress')
    tier = tiers[index]
    actual = state['current_tier'] or {}
    check(actual.get('id') == tier['id'], f"Expected {tier['slug']}, got {actual.get('slug')}")
    services = {s['department'].strip().casefold() for s in state['services_used']}
    check(state['distinct_services_used'] == len(used) and services == used,
          f'Expected services {sorted(used)}, got {sorted(services)}')
    nxt = state['next_tier']
    required = 0
    if index == len(tiers) - 1:
        check(nxt is None, 'Highest tier still has a next tier')
    else:
        target = tiers[index + 1]
        check(nxt and nxt['tier']['id'] == target['id'], 'Unexpected next tier')
        needed = max(0, target['min_points'] - balance)
        check(nxt['points_needed'] == needed, f"Expected {needed} points needed, got {nxt['points_needed']}")
        keys = {'minimum_distinct_services', 'distinct_services_used', 'distinct_services_needed'}
        if combined:
            check(keys <= nxt.keys(), 'Expected points_and_services. Check Central policy.')
            required = nxt['minimum_distinct_services']
            check(nxt['distinct_services_used'] == len(used)
                  and nxt['distinct_services_needed'] == max(0, required - len(used)),
                  'Incorrect next-tier service progress')
        else:
            check(keys.isdisjoint(nxt), 'Expected points_only. Check Central policy.')
        print(f"     Next {target['slug']} needs {needed} more points and {max(0, required-len(used))} more services")
    print(f"     PASS {tier['slug']} | {balance} points | {len(used)} distinct services")
    return required


def run():
    global uid, tiers, combined
    step(f'Staff login on {base}')
    login = api('staff/login', dict(email=args.admin_email, password=password, device_name='tier-e2e'))
    tokens['staff'] = login.get('access_token') or login['token']
    step(f'Create one demo customer {pid}')
    print(f'     Cleanup preview: ./scripts/e2e-cleanup.sh --tenant={tenant} --prefix={pid}', flush=True)
    phone = '+9599' + f'{secrets.randbelow(100000000):08d}'
    api('customer/qr/onboarding/create', dict(qr_string=f'{pid},Tier Demo,U Test,1990-01-01,{phone},M,normal'))
    step('Sign in with test OTP and verify member code')
    auth = dict(phone=phone, purpose='login')
    api('customer/otp/request', auth)
    tokens['customer'] = api('customer/otp/verify', dict(auth, code=otp, device_name='tier-e2e'))['access_token']
    profile = api('customer/me')
    check(profile['member_code'] == pid, 'Unexpected customer. Stopping before adjustments.')
    uid = profile['uuid']
    tiers = api('customer/tiers')
    floors = [int(t['min_points']) for t in tiers]
    check(len(floors) >= 2 and floors[0] == 0 and floors == sorted(set(floors)),
          'Need a zero-point entry tier and increasing active thresholds')
    used = set()
    balance = 0
    step('Detect tenant upgrade policy from next-tier progress')
    nxt = api('customer/tier/progress')['next_tier']
    check(nxt, 'Cannot detect policy without a next tier')
    combined = 'minimum_distinct_services' in nxt
    print('     Detected', 'points + services' if combined else 'points only')
    required = verify(0, balance, used)
    departments = []
    amount = args.amount
    if combined:
        settings = api('staff/settings?group=points')['points']
        amount = max(amount, int(settings.get('minimum_invoice_amount', 5000)))
        for row in settings['department_formulas']:
            name = row['department'].strip()
            if name and name.casefold() != 'default' and row.get('isActive', True):
                departments.append(name)
        check(departments, 'Configure named departments before testing services')
    step('Verify POS token, slug and customer')
    qr = api('customer/pos-scan', {})['qr_string']
    lookup = api(pos + '/customers/lookup?' + parse.urlencode({'qr_content': qr}))
    check(lookup['member_code'] == pid, 'POS returned a different member')

    def move(value, index, reason):
        nonlocal balance
        step(f'{reason} → {value} points')
        delta = value - balance
        if delta:
            api(f'staff/customers/{uid}/points/adjust',
                dict(type='add' if delta > 0 else 'deduct', points=abs(delta), reason=f'{pid} {reason}'))
        balance = value
        return verify(index, balance, used)

    today = datetime.datetime.now(datetime.timezone(datetime.timedelta(hours=6, minutes=30))).date()
    invoice = 'customer/qr/invoice/earn'

    def earn(name, index, probe=False, upgrade=False):
        nonlocal balance
        bid = pid + secrets.token_hex(2).upper()
        step(f'Invoice {bid} | {name} | {amount} MMK')
        prefix = f'{pid},{bid},{name},{amount},'
        body = dict(qr_string=prefix + str(today))
        if probe:
            api(invoice, dict(qr_string=prefix + str(today - datetime.timedelta(days=1))),
                'INVOICE_DATE_NOT_TODAY')
        points = float(api(invoice, body)['transaction']['points'])
        check(points > 0 and points.is_integer(), 'Expected positive whole invoice points')
        balance += int(points)
        used.add(name.casefold())
        expected = index + int(upgrade)
        check(expected+1 == len(floors) or balance < floors[expected+1],
              'Invoice reached another threshold. Retry with lower --amount.')
        verify(expected, balance, used)
        if probe:
            step('Duplicate bill must leave progress unchanged')
            api(invoice, body, 'INVOICE_ALREADY_PROCESSED')
            verify(index, balance, used)
            step('Cancel the only bill and verify the service disappears')
            api(pos + '/bill/cancel', dict(bill_id=bid, reason='Tier demo cancellation'))
            balance -= int(points)
            used.remove(name.casefold())
            verify(index, balance, used)
        return bid, int(points)

    for i, threshold in enumerate(floors[1:], 1):
        print(f"\nTarget {tiers[i]['slug']} | {threshold} points | {required} services")
        if required > len(used):
            check(required <= len(departments), f'Need {required} active named departments')
            move(threshold, i-1, 'Points alone must not upgrade')
            move(floors[i-1], i-1, 'Return to current tier minimum')
            if not used:
                earn(departments[0], i-1, probe=True)
                earn(departments[0], i-1)
                earn(departments[0], i-1)
            while len(used) < required:
                if len(used) == required-1:
                    move(threshold, i-1, 'One service short must block upgrade')
                    name = departments[len(used)]
                    bill, points = earn(name, i-1, upgrade=True)
                    step('Cancel the qualifying bill at the tier minimum and keep the tier')
                    api(pos + '/bill/cancel', dict(bill_id=bill, reason='Tier demo service removal'))
                    balance -= points
                    used.remove(name.casefold())
                    verify(i, balance, used)
                    step('Record a fresh bill to restore the qualifying service')
                    earn(name, i, upgrade=False)
                else:
                    earn(departments[len(used)], i-1)
        move(threshold-1, i-1, 'Verify lower tier one point before upgrade')
        required = move(threshold, i, 'Exact threshold upgrade')

    for i in range(1, len(tiers)):
        low, high = tiers[i-1]['slug'], tiers[i]['slug']
        threshold = floors[i]
        move(floors[i-1], i-1, f'Prepare {low} → {high} boundary checks')
        move(threshold, i, f'Upgrade {low} → {high} at exact minimum')
        if i+1 == len(floors) or threshold+1 < floors[i+1]:
            move(threshold+1, i, f'Stay {high} one point above minimum')
            move(threshold, i, f'Deduct to {high} minimum and stay in tier')
        move(threshold-1, i-1, f'Deduct one point below minimum and downgrade {high} → {low}')
        move(threshold, i, f'Requalify for {high}')

        step(f'POS redeem one point and downgrade {high} → {low}')
        qr = api('customer/pos-scan', {})['qr_string']
        receipt = pid + secrets.token_hex(4).upper()
        redeemed = api(pos + '/points/process', dict(
            qr_content=qr, type='redeem', points=1, reference=receipt,
        ))
        balance -= 1
        verify(i-1, balance, used)
        step(f'Cancel POS redemption and requalify for {high}')
        api(pos + '/bill/cancel', dict(
            bill_id=receipt, redemption_id=redeemed['transaction']['reference_id'],
            reason='Tier demo recharge',
        ))
        balance += 1
        verify(i, balance, used)

    for upper in range(2, len(tiers)):
        for lower in range(upper-1):
            low, high = tiers[lower]['slug'], tiers[upper]['slug']
            move(floors[upper], upper, f'Prepare direct downgrade from {high}')
            move(floors[lower], lower, f'Downgrade directly {high} → {low}')
            move(floors[upper], upper, f'Upgrade directly {low} → {high}')



parser = argparse.ArgumentParser(description=__doc__, allow_abbrev=False)
for flag in ('api', 'slug', 'admin-email'):
    parser.add_argument('--' + flag, required=True)
parser.add_argument('--tenant', help='Cleanup tenant ID if different from first hostname label')
parser.add_argument('--token', help='POS token (default prompts privately)')
parser.add_argument('--admin-password', help='Staff password (default prompts privately)')
parser.add_argument('--amount', type=int, default=10000, help='Invoice MMK before minimum enforcement')
args = parser.parse_args()
url = parse.urlsplit(args.api.rstrip('/'))
tenant = args.tenant or (url.hostname or '').split('.')[0]
if (not url.hostname or url.username is not None or url.query or url.fragment
        or url.path not in ('', '/api/v1') or url.scheme not in ('http', 'https')
        or (url.scheme == 'http' and not url.hostname.endswith('.localhost'))
        or not all(re.fullmatch('[a-zA-Z0-9-]+', s) for s in (tenant, args.slug)) or args.amount <= 0):
    parser.error('Use a tenant HTTPS origin or http://tenant.localhost, valid tenant/slug and positive amount')
base = f'{url.scheme}://{url.netloc}/api/v1'
pos = 'public/' + args.slug
pid = 'E2E-T' + secrets.token_hex(6).upper()
client = request.build_opener(NoRedirect)
tokens = {'public': args.token or getpass.getpass('POS token: ')}
password = args.admin_password or getpass.getpass('Staff password: ')
otp = os.getenv('OTP') or getpass.getpass('Test OTP: ')
number = 0
try:
    run()
except (RuntimeError, OSError, ValueError, KeyError, TypeError, KeyboardInterrupt) as exc:
    print(f'FAIL step {number}: {exc}', file=sys.stderr)
    sys.exit(1)
finally:
    for role in ('customer', 'staff'):
        if role in tokens:
            try:
                api(role + '/logout', {})
            except Exception:
                print(f'WARNING: {role} logout failed', file=sys.stderr)
    print(f'Cleanup preview: ./scripts/e2e-cleanup.sh --tenant={tenant} --prefix={pid}')
print(f"PASS {'points + services' if combined else 'points only'} | {number} steps | demo retained")
