// ─────────────────────────────────────────────────────────
// API Response Wrappers
// ─────────────────────────────────────────────────────────

export interface ApiResponse<T> {
    success: true;
    message: string;
    data: T;
}

export interface ApiErrorResponse {
    success: false;
    message: string;
    error_code: string;
    errors?: Record<string, string[]>;
}

export interface PaginatedResponse<T> {
    success: true;
    data: T[];
    meta: PaginationMeta;
}

export interface PaginationMeta {
    current_page: number;
    per_page: number;
    total: number;
    last_page: number;
    from: number;
    to: number;
}

// ─────────────────────────────────────────────────────────
// Entity Types
// ─────────────────────────────────────────────────────────

export interface Tier {
    id: number;
    name_en: string;
    name_my: string;
    slug: string;
    min_points: number;
    points_multiplier: number;
    benefits_en: string[];
    benefits_my: string[];
    color: string;
    icon: string | null;
    sort_order: number;
}

export interface CustomerProfile {
    uuid: string;
    member_code: string;
    name: string;
    phone: string;
    email: string | null;
    phone_verified: boolean;
    date_of_birth: string | null;
    gender: "male" | "female" | "other" | null;
    preferred_language: "en" | "my";
    is_active: boolean;
    points_balance: number;
    lifetime_points: number;
    tier: Tier | null;
    last_visit_at: string | null;
    registered_at: string;
}

export interface PointTransaction {
    uuid: string;
    type: "earned" | "redeemed" | "adjusted" | "expired" | "transferred";
    points: number;
    balance_after: number;
    description_en: string;
    description_my: string;
    location_id: number | null;
    /**
     * Display label for the channel that performed the transaction — NOT the stored machine
     * value. Render it; do not branch on it.
     */
    reference_type: "POS" | "Mobile App" | "Admin Portal" | "System";
    reference_id: string | null;
    expires_at: string | null;
    expired_at: string | null;
    adjustment_reason: string | null;
    created_by_name: string | null;
    created_at: string;
}

export interface Reward {
    id: number;
    name_en: string;
    name_my: string;
    description_en: string | null;
    description_my: string | null;
    points_required: number;
    category: "discount" | "service" | "product" | "voucher";
    image_url: string | null;
    tiers: Tier[];
    stock_quantity: number | null;
    valid_from: string | null;
    valid_until: string | null;
    is_active: boolean;
    /** Computed by the server based on customer's current tier and points balance. May Change. */
    is_redeemable: boolean;
    redemption_instructions_en: string | null;
    redemption_instructions_my: string | null;
}

export interface Redemption {
    uuid: string;
    reward: Reward;
    points_spent: number;
    /** QR code content for pending redemptions. Null for non-pending. May Change. */
    qr_code: string | null;
    qr_expires_at: string | null;
    status: "pending" | "fulfilled" | "expired" | "cancelled";
    validated_at: string | null;
    validated_at_location: string | null;
    notes: string | null;
    created_at: string;
}

export interface FamilyMember {
    /** Linked customer's internal id. Use `uuid` to address the link in staff family routes. */
    id: number;
    uuid: string;
    primary_customer?: CustomerProfile;
    linked_customer: CustomerProfile;
    customer_relation_type?: { id: number; name: string };
    can_earn_points: boolean;
    can_redeem_points: boolean;
    approved: boolean;
    approved_at: string | null;
    approved_by_type: "customer" | "user" | "system" | null;
    linked_at: string | null;
}

/**
 * Screen key to route on. Stable and immutable once released — switch on this,
 * not on `event_code` (two event codes can share one destination).
 */
export type NotificationRedirectType =
    | "point_history"
    | "points_expiring"
    | "redemption_detail"
    | "tier_progress"
    | "support_chat";

/**
 * Self-describing deep-link block inside `NotificationLog.metadata`.
 *
 * Delivered as a nested object by `GET /customer/notifications`, and as a
 * JSON-encoded **string** in the FCM push `data` map (FCM data values must be
 * strings) — decode before use. Absent entirely for events with no destination
 * (`registration_success`, `login_otp`, `qr_scan_failure`).
 */
export interface NotificationRedirect {
    type: NotificationRedirectType;
    /** Entity `resource_id` refers to — needed because some routes are list endpoints. */
    source: "point_transaction" | "redemption" | "chat_thread" | null;
    /** Route-key value: numeric `id` for point transactions, `uuid` for redemption/thread. */
    resource_id: number | string | null;
    method: "GET";
    /** Endpoint backing the screen; `null` if the target entity was missing at send time. */
    route: string | null;
    /** Query params to send with `route`. `null` when there are none — never send `?type=`. */
    params: Record<string, string | number | boolean> | null;
}

export interface NotificationLog {
    uuid: string;
    channel: "push" | "email" | "sms" | "in_app";
    type:
        | "points_earned"
        | "points_redeemed"
        | "tier_upgrade"
        | "points_expiring"
        | "redemption_ready"
        | "general";
    /** Canonical event identifier — the notification category. */
    event_code: string | null;
    subject: string;
    content: string;
    status: "sent" | "failed" | "pending";
    /** Template variables for the event, plus the `redirect` deep-link block. */
    metadata: (Record<string, unknown> & {
        redirect?: NotificationRedirect;
    }) | null;
    is_read: boolean;
    read_at: string | null;
    sent_at: string | null;
    created_at: string;
}

// ─────────────────────────────────────────────────────────
// Inline Response Shapes
// ─────────────────────────────────────────────────────────

export interface PointsBalance {
    balance: number;
    lifetime_earned: number;
    lifetime_redeemed: number;
    expiring_soon: {
        points: number;
        expiry_date: string | null;
    };
}

export interface ExpiringPointsEntry {
    expiry_date: string;
    points: number;
    days_remaining: number;
}

export interface TierProgress {
    current_tier: Tier;
    next_tier: Tier | null;
    points_balance: number;
    points_to_next_tier: number | null;
    progress_percentage: number;
}

export interface MemberQr {
    qr_content: string;
    member_code: string;
}

export interface RedemptionQr {
    qr_code: string;
    qr_expires_at: string;
}

export interface OtpRequestData {
    otp_expires_in: number;
}

export interface RegisterData {
    phone: string;
    otp_expires_in: number;
}

export interface OtpVerifyData {
    access_token: string;
    token_type: "Bearer";
    customer: CustomerProfile;
}

export interface FamilyData {
    is_primary: boolean;
    primary_account: FamilyMember | null;
    members: FamilyMember[];
    combined_points: number;
}

// ─────────────────────────────────────────────────────────
// Request Body Types
// ─────────────────────────────────────────────────────────

export interface CustomerRegisterRequest {
    name: string;
    phone: string;
    email?: string;
    date_of_birth?: string;
    gender?: "male" | "female" | "other";
    preferred_language?: "en" | "my";
}

export interface OtpRequestRequest {
    phone: string;
    purpose: "registration" | "login" | "phone_change";
}

export interface OtpVerifyRequest {
    phone: string;
    code: string;
    purpose: "registration" | "login" | "phone_change";
    device_name?: string;
}

export interface ProfileUpdateRequest {
    name?: string;
    email?: string;
    date_of_birth?: string;
    gender?: "male" | "female" | "other";
    preferred_language?: "en" | "my";
}

export interface DeviceRegisterRequest {
    device_id: string;
    token: string;
    platform: "ios" | "android";
    app_version?: string;
    device_name?: string;
}

export interface FamilyLinkRequest {
    primary_phone: string;
    relationship: "spouse" | "child" | "parent" | "sibling" | "other";
}
