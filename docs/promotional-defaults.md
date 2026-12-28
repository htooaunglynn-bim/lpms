# Central promotional defaults

PC-BE-02, PC-BE-04 and PC-BE-06 · 21 December 2026

## Installation and lifecycle

For a separately approved Central installation, verify the database connection, back up the catalog, audit history and Central public files, and apply the forward Central migrations through the normal migration workflow. Both the master and promotional_content_defaults receipt table must exist. Keep tenant tenancy uninitialized. For the catalog alone use the command verified in the disposable Central environment.

```sh
php artisan db:seed --class=PromotionalContentTypeSeeder
```

DatabaseSeeder also calls this seeder before the existing Pinlon setup. Do not use the general seeder for a catalog-only upgrade, as it also provisions a tenant. No deployment hook was added. Never run through tenants:seed.

A fresh catalog has 43 definitions in the order below. There are 39 URL, two image and two text definitions. The first 15 are active, the other 28 inactive. Central can edit these through Governance → Promotional Content Types under existing authorization and usage rules. Codes remain immutable. Staff see only active options. A disabled linked master hides its content from staff and customers.

Each stable code is claimed once on the explicit Central connection. Master and receipt commit together per code. An existing master is adopted without changing any field or file, including earlier monograms. Admin-created rows are left alone. A deletion retains its receipt, even after audit pruning. When upgrading, retained Central delete events also reserve missing codes. If historical deletes may be absent from audit and receipts, compare with backups before the first seed. There is no reliable inference for a missing historical event. Never clear receipts to restore a type. After owner review, recreate an intentionally removed type via the normal audited Central form with an approved icon. Its ID is new.

## Files and recovery

Each source under [icons](../resources/assets/promotional-content-types/icons/) is copied to a temporary upload and passes the same 2 MiB file gate and PromotionIcon sanitizer as Central uploads. Only sanitized bytes reach the Central public disk at promotional-content-types/icons/{uuid}.svg. No tenant copies or runtime provider downloads. The existing public disk URL must be an absolute Central origin, with /storage served on the trusted Dashboard origin under the existing media and CSP controls. Verify HTTPS, SVG content type, no sniffing and actual staff/customer reachability before release. The dashboard uses img and a local fallback on rejected or broken URLs.

A missing source, invalid markup or failed publication stops the run. Earlier committed codes remain. Check receipts, masters and storage before resuming. Reconcile any unreferenced file after an interrupted write or uncertain commit. Never retry an uncertain mutation blindly. A seed rerun does not repair missing files.

```sh
php artisan promotions:repair-icons
php artisan promotions:repair-icons --apply
```

Preview first. Apply only after reviewing the missing paths and pausing independent file writers. The command locks each master, skips existing objects and only restores a missing file for the original code, ID, path and matching sanitized SHA-256. A replaced or adopted missing file needs manual recovery from backup or a new authorized upload. A changed digest requires review of the original source and sanitizer version. The command never changes master fields. A manual case or failed write returns nonzero.

## Existing content

Follow the [rollout procedure](promotional-types.md). Run `php artisan promotions:reconcile TENANT_ID` before applying or enforcing. Inspect **inactive_would_hide** for an inactive candidate and **inactive_hidden** for an already linked inactive type. Both count toward review and return nonzero. Apply leaves these rows untouched while processing other eligible rows. Resolve each with an authorized activation or a reviewed alternative before strict mode. Inventory before the tenant reference migration must be followed by another preview after migration.

Mapping uses parsed HTTP(S) hosts and subdomain boundaries, known Google service paths, one populated payload and compatible legacy kinds. Ordinary URL records default to Website. Unknown social providers, mixed content and missing images need review. Host matching cannot validate the destination account, resolve redirects or verify brand rights. Only the reference is updated on approved matches. Check titles, URLs, text, files, timestamps and counts against the backup.

## Artwork and usage

The [review gallery](../reports/promotional-types/gallery.html) and [Chrome capture](../reports/promotional-types/gallery.png) are development evidence outside the application.

All 43 paths come from [Font Awesome Free, 7.x metadata](https://github.com/FortAwesome/Font-Awesome/blob/7.x/metadata/icons.json) by Fonticons, Inc. Each entry below links to its individual SVG. The free SVG license is [CC BY 4.0](https://creativecommons.org/licenses/by/4.0/). Retain [the upstream notice](../resources/assets/promotional-content-types/FONT-AWESOME-LICENSE.txt), file credits and this inventory when redistributing. The glyphs have uniform scaling, centering, color and a rounded tile. Each SVG contains a credit and the [license page](https://fontawesome.com/license/free). Trademark owners retain their rights. Recheck current terms and destination eligibility before public use, especially after edits to a title, format or destination. Do not suggest endorsement or use a platform mark for a different service.

Seven marks are for identifying the named destination only. Use [Telegram](https://telegram.org/press/) for Telegram messaging, [LinkedIn](https://brand.linkedin.com/in-logo) for the member's own profile, company or group page, [Pinterest](https://business.pinterest.com/brand-guidelines/) and [Bluesky](https://bsky.social/about/support/branding) for the operator's own profiles, [Tumblr](https://help.tumblr.com/knowledge-base/trademark-guidelines/) for Tumblr services, [Mastodon](https://joinmastodon.org/branding) as a compact service identifier, and [Spotify](https://developer.spotify.com/business/documentation/design) for a Spotify destination using green on black. Keep clear space and observe minimum sizes in each client. The size tests do not grant permission to use marks at every preview size.

The owner authorized neutral symbols when mark permission was missing. **Neutral** in the inventory identifies all 30 such cases. The six generic entries also use Free Solid artwork. No brand-specific clearance is asserted for these replacements.

- [Facebook](https://www.meta.com/brand/resources/facebook/logo/), [Messenger](https://www.meta.com/brand/resources/facebook/messenger-icon/), [Instagram](https://www.meta.com/brand/resources/instagram/instagram-brand/), [Threads](https://www.meta.com/brand/resources/threads/) and [WhatsApp](https://www.meta.com/brand/resources/whatsapp/whatsapp-brand/) have official asset and usage conditions. No terms accepted on behalf of LPMS.
- [YouTube](https://www.youtube.com/howyoutubeworks/resources/brand-resources/) and [TikTok](https://developers.tiktok.com/docs/en/getting-started-design-guidelines) have approval requirements. No approval was supplied or inferred for Douyin.
- No product or store badge authorization was assumed for [Google Maps, Google Business, Google Play](https://about.google/brand-resource-center/guidance/) or [App Store](https://developer.apple.com/app-store/marketing/guidelines/).
- A compatible general catalog use was unconfirmed for Viber, X, Snapchat, Reddit, Twitch, [Discord](https://discord.com/branding), Weibo, LINE, WeChat, Signal, KakaoTalk, Vimeo, Dailymotion, SoundCloud, Medium, [Substack](https://substack.com/brand), Bilibili and Linktree. Use reviewed replacement assets through Central if permissions become available.

## Source inventory

| Order | Code | Title | Format | Active | Artwork | License | Tile / ink |
|---:|---|---|---|---|---|---|---|
| 1 | `facebook` | Facebook | url | Yes | Neutral [user-group](https://github.com/FortAwesome/Font-Awesome/blob/7.x/svgs/solid/user-group.svg) | CC BY 4.0 | 355572 / FFFFFF |
| 2 | `messenger` | Messenger | url | Yes | Neutral [comment-dots](https://github.com/FortAwesome/Font-Awesome/blob/7.x/svgs/solid/comment-dots.svg) | CC BY 4.0 | 29666C / FFFFFF |
| 3 | `youtube` | YouTube | url | Yes | Neutral [circle-play](https://github.com/FortAwesome/Font-Awesome/blob/7.x/svgs/solid/circle-play.svg) | CC BY 4.0 | 754366 / FFFFFF |
| 4 | `instagram` | Instagram | url | Yes | Neutral [camera](https://github.com/FortAwesome/Font-Awesome/blob/7.x/svgs/solid/camera.svg) | CC BY 4.0 | 695586 / FFFFFF |
| 5 | `tiktok` | TikTok | url | Yes | Neutral [video](https://github.com/FortAwesome/Font-Awesome/blob/7.x/svgs/solid/video.svg) | CC BY 4.0 | 374E72 / FFFFFF |
| 6 | `telegram` | Telegram | url | Yes | [telegram](https://github.com/FortAwesome/Font-Awesome/blob/7.x/svgs/brands/telegram.svg) | CC BY 4.0 | FFFFFF / 26A5E4 |
| 7 | `viber` | Viber | url | Yes | Neutral [phone-volume](https://github.com/FortAwesome/Font-Awesome/blob/7.x/svgs/solid/phone-volume.svg) | CC BY 4.0 | 496283 / FFFFFF |
| 8 | `whatsapp` | WhatsApp | url | Yes | Neutral [phone](https://github.com/FortAwesome/Font-Awesome/blob/7.x/svgs/solid/phone.svg) | CC BY 4.0 | 15655B / FFFFFF |
| 9 | `website` | Website | url | Yes | [globe](https://github.com/FortAwesome/Font-Awesome/blob/7.x/svgs/solid/globe.svg) | CC BY 4.0 | 205579 / FFFFFF |
| 10 | `google_maps` | Google Maps | url | Yes | Neutral [location-dot](https://github.com/FortAwesome/Font-Awesome/blob/7.x/svgs/solid/location-dot.svg) | CC BY 4.0 | 176068 / FFFFFF |
| 11 | `banner` | Promotion Banner | image | Yes | [panorama](https://github.com/FortAwesome/Font-Awesome/blob/7.x/svgs/solid/panorama.svg) | CC BY 4.0 | 5D4A99 / FFFFFF |
| 12 | `information` | Information | text | Yes | [circle-info](https://github.com/FortAwesome/Font-Awesome/blob/7.x/svgs/solid/circle-info.svg) | CC BY 4.0 | 196B69 / FFFFFF |
| 13 | `other` | Other Link | url | Yes | [link](https://github.com/FortAwesome/Font-Awesome/blob/7.x/svgs/solid/link.svg) | CC BY 4.0 | 334155 / FFFFFF |
| 14 | `other_image` | Other Image | image | Yes | [image](https://github.com/FortAwesome/Font-Awesome/blob/7.x/svgs/solid/image.svg) | CC BY 4.0 | 226284 / FFFFFF |
| 15 | `other_text` | Other Text | text | Yes | [align-left](https://github.com/FortAwesome/Font-Awesome/blob/7.x/svgs/solid/align-left.svg) | CC BY 4.0 | 465778 / FFFFFF |
| 16 | `x` | X (Twitter) | url | No | Neutral [bullhorn](https://github.com/FortAwesome/Font-Awesome/blob/7.x/svgs/solid/bullhorn.svg) | CC BY 4.0 | 404F65 / FFFFFF |
| 17 | `threads` | Threads | url | No | Neutral [at](https://github.com/FortAwesome/Font-Awesome/blob/7.x/svgs/solid/at.svg) | CC BY 4.0 | 315573 / FFFFFF |
| 18 | `linkedin` | LinkedIn | url | No | [linkedin](https://github.com/FortAwesome/Font-Awesome/blob/7.x/svgs/brands/linkedin.svg) | CC BY 4.0 | FFFFFF / 0A66C2 |
| 19 | `pinterest` | Pinterest | url | No | [pinterest](https://github.com/FortAwesome/Font-Awesome/blob/7.x/svgs/brands/pinterest.svg) | CC BY 4.0 | FFFFFF / E60023 |
| 20 | `snapchat` | Snapchat | url | No | Neutral [camera-retro](https://github.com/FortAwesome/Font-Awesome/blob/7.x/svgs/solid/camera-retro.svg) | CC BY 4.0 | 75512B / FFFFFF |
| 21 | `reddit` | Reddit | url | No | Neutral [users](https://github.com/FortAwesome/Font-Awesome/blob/7.x/svgs/solid/users.svg) | CC BY 4.0 | 355572 / FFFFFF |
| 22 | `tumblr` | Tumblr | url | No | [tumblr](https://github.com/FortAwesome/Font-Awesome/blob/7.x/svgs/brands/tumblr.svg) | CC BY 4.0 | 001935 / FFFFFF |
| 23 | `bluesky` | Bluesky | url | No | [bluesky](https://github.com/FortAwesome/Font-Awesome/blob/7.x/svgs/brands/bluesky.svg) | CC BY 4.0 | FFFFFF / 1185FE |
| 24 | `mastodon` | Mastodon | url | No | [mastodon](https://github.com/FortAwesome/Font-Awesome/blob/7.x/svgs/brands/mastodon.svg) | CC BY 4.0 | FFFFFF / 6364FF |
| 25 | `twitch` | Twitch | url | No | Neutral [gamepad](https://github.com/FortAwesome/Font-Awesome/blob/7.x/svgs/solid/gamepad.svg) | CC BY 4.0 | 51427D / FFFFFF |
| 26 | `discord` | Discord | url | No | Neutral [headset](https://github.com/FortAwesome/Font-Awesome/blob/7.x/svgs/solid/headset.svg) | CC BY 4.0 | 256469 / FFFFFF |
| 27 | `weibo` | Weibo | url | No | Neutral [rss](https://github.com/FortAwesome/Font-Awesome/blob/7.x/svgs/solid/rss.svg) | CC BY 4.0 | 83455B / FFFFFF |
| 28 | `line` | LINE | url | No | Neutral [message](https://github.com/FortAwesome/Font-Awesome/blob/7.x/svgs/solid/message.svg) | CC BY 4.0 | 2E656E / FFFFFF |
| 29 | `wechat` | WeChat | url | No | Neutral [comments](https://github.com/FortAwesome/Font-Awesome/blob/7.x/svgs/solid/comments.svg) | CC BY 4.0 | 53617D / FFFFFF |
| 30 | `signal` | Signal | url | No | Neutral [shield-halved](https://github.com/FortAwesome/Font-Awesome/blob/7.x/svgs/solid/shield-halved.svg) | CC BY 4.0 | 325769 / FFFFFF |
| 31 | `kakaotalk` | KakaoTalk | url | No | Neutral [comment](https://github.com/FortAwesome/Font-Awesome/blob/7.x/svgs/solid/comment.svg) | CC BY 4.0 | 774854 / FFFFFF |
| 32 | `vimeo` | Vimeo | url | No | Neutral [photo-film](https://github.com/FortAwesome/Font-Awesome/blob/7.x/svgs/solid/photo-film.svg) | CC BY 4.0 | 405C81 / FFFFFF |
| 33 | `dailymotion` | Dailymotion | url | No | Neutral [clapperboard](https://github.com/FortAwesome/Font-Awesome/blob/7.x/svgs/solid/clapperboard.svg) | CC BY 4.0 | 694454 / FFFFFF |
| 34 | `spotify` | Spotify | url | No | [spotify](https://github.com/FortAwesome/Font-Awesome/blob/7.x/svgs/brands/spotify.svg) | CC BY 4.0 | 000000 / 1ED760 |
| 35 | `soundcloud` | SoundCloud | url | No | Neutral [headphones](https://github.com/FortAwesome/Font-Awesome/blob/7.x/svgs/solid/headphones.svg) | CC BY 4.0 | 7C532E / FFFFFF |
| 36 | `medium` | Medium | url | No | Neutral [newspaper](https://github.com/FortAwesome/Font-Awesome/blob/7.x/svgs/solid/newspaper.svg) | CC BY 4.0 | 405470 / FFFFFF |
| 37 | `substack` | Substack | url | No | Neutral [envelope-open-text](https://github.com/FortAwesome/Font-Awesome/blob/7.x/svgs/solid/envelope-open-text.svg) | CC BY 4.0 | 55623E / FFFFFF |
| 38 | `bilibili` | Bilibili | url | No | Neutral [tv](https://github.com/FortAwesome/Font-Awesome/blob/7.x/svgs/solid/tv.svg) | CC BY 4.0 | 56497A / FFFFFF |
| 39 | `douyin` | Douyin | url | No | Neutral [film](https://github.com/FortAwesome/Font-Awesome/blob/7.x/svgs/solid/film.svg) | CC BY 4.0 | 404F65 / FFFFFF |
| 40 | `google_business` | Google Business | url | No | Neutral [store](https://github.com/FortAwesome/Font-Awesome/blob/7.x/svgs/solid/store.svg) | CC BY 4.0 | 1C6367 / FFFFFF |
| 41 | `linktree` | Linktree | url | No | Neutral [sitemap](https://github.com/FortAwesome/Font-Awesome/blob/7.x/svgs/solid/sitemap.svg) | CC BY 4.0 | 3C6551 / FFFFFF |
| 42 | `app_store` | App Store | url | No | Neutral [mobile-screen-button](https://github.com/FortAwesome/Font-Awesome/blob/7.x/svgs/solid/mobile-screen-button.svg) | CC BY 4.0 | 405C81 / FFFFFF |
| 43 | `google_play` | Google Play | url | No | Neutral [download](https://github.com/FortAwesome/Font-Awesome/blob/7.x/svgs/solid/download.svg) | CC BY 4.0 | 256469 / FFFFFF |
