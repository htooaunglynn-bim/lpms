import type {
    ApiResponse,
    PaginatedResponse,
    CustomerProfile,
    PointsBalance,
    TierProgress,
    Tier,
    Reward,
    Redemption,
    PointTransaction,
    NotificationLog,
    FamilyData,
    OtpVerifyData,
    ExpiringPointsEntry,
    MemberQr,
} from "./types";

// ─────────────────────────────────────────────────────────
// Shared Fixtures
// ─────────────────────────────────────────────────────────

const tierBronze: Tier = {
    id: 1,
    name_en: "Bronze",
    name_my: "ကြေး",
    slug: "bronze",
    min_points: 0,
    points_multiplier: 1.0,
    benefits_en: ["1x points on all services", "Access to member rewards"],
    benefits_my: [
        "ဝန်ဆောင်မှုအားလုံးတွင် ၁ ဆ အမှတ်",
        "အဖွဲ့ဝင် ဆုများ ရယူနိုင်သည်",
    ],
    color: "#CD7F32",
    icon: "bronze-badge",
    sort_order: 1,
};

const tierSilver: Tier = {
    id: 2,
    name_en: "Silver",
    name_my: "ငွေ",
    slug: "silver",
    min_points: 1000,
    points_multiplier: 1.5,
    benefits_en: [
        "1.5x points on all services",
        "Priority appointment booking",
    ],
    benefits_my: [
        "ဝန်ဆောင်မှုအားလုံးတွင် ၁.၅ ဆ အမှတ်",
        "ဦးစားပေး ချိန်းဆိုမှု",
    ],
    color: "#C0C0C0",
    icon: "silver-badge",
    sort_order: 2,
};

const tierGold: Tier = {
    id: 3,
    name_en: "Gold",
    name_my: "ရွှေ",
    slug: "gold",
    min_points: 3000,
    points_multiplier: 2.0,
    benefits_en: [
        "2x points on all services",
        "Free annual health screening",
        "Dedicated concierge line",
    ],
    benefits_my: [
        "ဝန်ဆောင်မှုအားလုံးတွင် ၂ ဆ အမှတ်",
        "နှစ်စဉ် ကျန်းမာရေးစစ်ဆေးမှု အခမဲ့",
        "သီးသန့် ကွန်စစ်ဂျ်လိုင်းဝန်ဆောင်မှု",
    ],
    color: "#FFD700",
    icon: "gold-badge",
    sort_order: 3,
};

const tierPlatinum: Tier = {
    id: 4,
    name_en: "Platinum",
    name_my: "ပလက်တီနမ်",
    slug: "platinum",
    min_points: 8000,
    points_multiplier: 3.0,
    benefits_en: [
        "3x points on all services",
        "Free annual health screening",
        "Dedicated concierge line",
        "VIP lounge access",
        "Specialist consultation discount 20%",
    ],
    benefits_my: [
        "ဝန်ဆောင်မှုအားလုံးတွင် ၃ ဆ အမှတ်",
        "နှစ်စဉ် ကျန်းမာရေးစစ်ဆေးမှု အခမဲ့",
        "သီးသန့် ကွန်စစ်ဂျ်လိုင်းဝန်ဆောင်မှု",
        "VIP ပရောင်း ဝင်ခွင့်",
        "အထူးကုဆရာဝန် ဆွေးနွေးမှု ၂၀% လျှော့",
    ],
    color: "#E5E4E2",
    icon: "platinum-badge",
    sort_order: 4,
};

const profileBase: CustomerProfile = {
    uuid: "9b1deb4d-3b7d-4bad-9bdd-2b0d7b3dcb6d",
    member_code: "HYG-000123",
    name: "Aung Kyaw Zin",
    phone: "+959123456789",
    email: "aung@example.com",
    phone_verified: true,
    date_of_birth: "1990-05-15",
    gender: "male",
    preferred_language: "my",
    is_active: true,
    points_balance: 1250,
    lifetime_points: 3400,
    tier: tierSilver,
    last_visit_at: "2025-01-10T14:30:00+06:30",
    registered_at: "2024-06-01T09:00:00+06:30",
};

// ─────────────────────────────────────────────────────────
// 1. Dashboard: Profile, Points Balance, Tier Progress
// ─────────────────────────────────────────────────────────

export const mockProfile: ApiResponse<CustomerProfile> = {
    success: true,
    message: "Profile retrieved.",
    data: profileBase,
};

export const mockPointsBalance: ApiResponse<PointsBalance> = {
    success: true,
    message: "Points balance retrieved.",
    data: {
        balance: 1250,
        lifetime_earned: 3400,
        lifetime_redeemed: 2150,
        expiring_soon: {
            points: 200,
            expiry_date: "2025-02-28",
        },
    },
};

export const mockTierProgress: ApiResponse<TierProgress> = {
    success: true,
    message: "Tier progress retrieved.",
    data: {
        current_tier: tierSilver,
        next_tier: tierGold,
        points_balance: 1250,
        points_to_next_tier: 1750,
        progress_percentage: 41.7,
    },
};

// ─────────────────────────────────────────────────────────
// 2. Rewards: List and Detail
// ─────────────────────────────────────────────────────────

const rewardBpCheck: Reward = {
    id: 7,
    name_en: "Free Blood Pressure Check",
    name_my: "သွေးပေါင်ချိန် အခမဲ့စစ်ဆေးခြင်း",
    description_en: "Complimentary blood pressure screening at any branch.",
    description_my: "မည်သည့်ဌာနခွဲတွင်မဆို သွေးပေါင်ချိန် အခမဲ့စစ်ဆေးခြင်း",
    points_required: 300,
    category: "service",
    image_url: "https://cdn.loyalty.com/rewards/bp-check.jpg",
    tiers: [],
    stock_quantity: 50,
    valid_from: "2025-01-01",
    valid_until: "2025-12-31",
    is_active: true,
    is_redeemable: true,
    redemption_instructions_en: "Present the QR code at the reception desk.",
    redemption_instructions_my: "လက်ခံကောင်တာတွင် QR ကုဒ်ကို ပြသပါ။",
};

const rewardDiscount10: Reward = {
    id: 12,
    name_en: "10% Discount on Lab Tests",
    name_my: "ဓာတ်ခွဲစစ်ဆေးမှု ၁၀% လျှော့ကြေး",
    description_en: "10% discount on any laboratory test order.",
    description_my: "မည်သည့် ဓာတ်ခွဲစစ်ဆေးမှုကမဆို ၁၀% လျှော့ကြေးရရှိမည်",
    points_required: 500,
    category: "discount",
    image_url: null,
    tiers: [tierSilver],
    stock_quantity: null,
    valid_from: "2025-01-01",
    valid_until: "2025-06-30",
    is_active: true,
    is_redeemable: true,
    redemption_instructions_en: "Show QR code to the lab registration counter.",
    redemption_instructions_my: "ဓာတ်ခွဲမှတ်ပုံတင်ကောင်တာတွင် QR ကုဒ်ပြသပါ။",
};

const rewardVitaminC: Reward = {
    id: 15,
    name_en: "Vitamin C Supplement Pack",
    name_my: "ဗီတာမင် C ဖြည့်စွက်စာ အထုပ်",
    description_en: "One month supply of Vitamin C 500mg.",
    description_my: "ဗီတာမင် C 500mg တစ်လစာ",
    points_required: 800,
    category: "product",
    image_url: "https://cdn.loyalty.com/rewards/vitamin-c.jpg",
    tiers: [],
    stock_quantity: 20,
    valid_from: null,
    valid_until: null,
    is_active: true,
    is_redeemable: false,
    redemption_instructions_en:
        "Collect from the pharmacy counter with your QR code.",
    redemption_instructions_my: "QR ကုဒ်ဖြင့် ဆေးဝါးကောင်တာမှ ထုတ်ယူပါ။",
};

const rewardCoffeeVoucher: Reward = {
    id: 19,
    name_en: "Hospital Café Coffee Voucher",
    name_my: "ဆေးရုံ ကဖေး ကော်ဖီ ဘောင်ချာ",
    description_en: "One free beverage at the hospital café.",
    description_my: "ဆေးရုံ ကဖေးတွင် အဖျော်ယမကာ တစ်ခု အခမဲ့",
    points_required: 150,
    category: "voucher",
    image_url: null,
    tiers: [],
    stock_quantity: 100,
    valid_from: "2025-01-01",
    valid_until: "2025-03-31",
    is_active: true,
    is_redeemable: true,
    redemption_instructions_en: "Present QR code to the café cashier.",
    redemption_instructions_my: "ကဖေး ငွေကိုင်ထံ QR ကုဒ် ပြသပါ။",
};

export const mockRewardsList: PaginatedResponse<Reward> = {
    success: true,
    data: [
        rewardBpCheck,
        rewardDiscount10,
        rewardVitaminC,
        rewardCoffeeVoucher,
    ],
    meta: {
        current_page: 1,
        per_page: 20,
        total: 4,
        last_page: 1,
        from: 1,
        to: 4,
    },
};

export const mockRewardDetail: ApiResponse<Reward> = {
    success: true,
    message: "Reward retrieved.",
    data: rewardBpCheck,
};

// ─────────────────────────────────────────────────────────
// 3. Redemptions: List and Single with QR
// ─────────────────────────────────────────────────────────

const redemptionPending: Redemption = {
    uuid: "c8d9e0f1-2345-4a6b-8cde-bc1234567890",
    reward: rewardCoffeeVoucher,
    points_spent: 150,
    qr_code: "redemption:yangon-general:RDM-00088",
    qr_expires_at: "2025-01-17T23:59:59+06:30",
    status: "pending",
    validated_at: null,
    validated_at_location: null,
    notes: null,
    created_at: "2025-01-17T10:00:00+06:30",
};

const redemptionFulfilled: Redemption = {
    uuid: "a1b2c3d4-5678-4e9f-a0bc-de1234567890",
    reward: rewardBpCheck,
    points_spent: 300,
    qr_code: null,
    qr_expires_at: null,
    status: "fulfilled",
    validated_at: "2025-01-10T14:45:00+06:30",
    validated_at_location: "Yangon General - Main Branch",
    notes: null,
    created_at: "2025-01-10T14:30:00+06:30",
};

const redemptionExpired: Redemption = {
    uuid: "f0e1d2c3-b4a5-4968-87f6-e5d4c3b2a110",
    reward: rewardDiscount10,
    points_spent: 500,
    qr_code: null,
    qr_expires_at: null,
    status: "expired",
    validated_at: null,
    validated_at_location: null,
    notes: null,
    created_at: "2025-01-03T09:00:00+06:30",
};

export const mockRedemptionsList: PaginatedResponse<Redemption> = {
    success: true,
    data: [redemptionPending, redemptionFulfilled, redemptionExpired],
    meta: {
        current_page: 1,
        per_page: 20,
        total: 3,
        last_page: 1,
        from: 1,
        to: 3,
    },
};

export const mockRedemptionWithQr: ApiResponse<Redemption> = {
    success: true,
    message: "Redemption retrieved.",
    data: redemptionPending,
};

// ─────────────────────────────────────────────────────────
// 4. Points: Transaction History
// ─────────────────────────────────────────────────────────

export const mockPointsHistory: PaginatedResponse<PointTransaction> = {
    success: true,
    data: [
        {
            uuid: "a7c3e8f0-1234-4b5a-9cde-abcdef012345",
            type: "earned",
            points: 150,
            balance_after: 1250,
            description_en: "Points earned for outpatient visit",
            description_my: "ပြင်ပလူနာကြည့်ခြင်းအတွက် အမှတ်ရရှိသည်",
            location_id: 1,
            reference_type: "POS",
            reference_id: "INV-20250110-001",
            expires_at: "2026-01-10T14:30:00+06:30",
            expired_at: null,
            adjustment_reason: null,
            created_by_name: "Dr. Win Myat",
            created_at: "2025-01-10T14:30:00+06:30",
        },
        {
            uuid: "b8d4f9a1-2345-4c6b-0def-bcdef0123456",
            type: "redeemed",
            points: -300,
            balance_after: 1100,
            description_en: "Reward redeemed: Free Blood Pressure Check",
            description_my: "ဆု ရယူခဲ့သည်: သွေးပေါင်ချိန် အခမဲ့စစ်ဆေးခြင်း",
            location_id: 1,
            reference_type: "Mobile App",
            reference_id: "RDM-00072",
            expires_at: null,
            expired_at: null,
            adjustment_reason: null,
            created_by_name: null,
            created_at: "2025-01-08T11:00:00+06:30",
        },
        {
            uuid: "c9e5a0b2-3456-4d7c-1ef0-cdef01234567",
            type: "earned",
            points: 200,
            balance_after: 1400,
            description_en: "Points earned for specialist consultation",
            description_my: "အထူးကုဆရာဝန် ပြသမှုအတွက် အမှတ်ရရှိသည်",
            location_id: 2,
            reference_type: "POS",
            reference_id: "INV-20250105-044",
            expires_at: "2026-01-05T09:00:00+06:30",
            expired_at: null,
            adjustment_reason: null,
            created_by_name: "Nurse Ma Thida",
            created_at: "2025-01-05T09:00:00+06:30",
        },
        {
            uuid: "d0f6b1c3-4567-4e8d-2f01-def012345678",
            type: "adjusted",
            points: 50,
            balance_after: 1200,
            description_en: "Manual adjustment - goodwill",
            description_my: "လက်ဖြင့် ချိန်ညှိမှု - ကျေးဇူးတင်ဆုကြေး",
            location_id: null,
            reference_type: "Admin Portal",
            reference_id: null,
            expires_at: null,
            expired_at: null,
            adjustment_reason: "Compensation for delayed appointment",
            created_by_name: "Admin Ko Zaw",
            created_at: "2025-01-03T16:00:00+06:30",
        },
        {
            uuid: "e1a7c2d4-5678-4f9e-3012-ef0123456789",
            type: "earned",
            points: 1150,
            balance_after: 1150,
            description_en: "Welcome bonus on registration",
            description_my: "မှတ်ပုံတင်မှုအတွက် ကြိုဆိုဆုငွေ",
            location_id: null,
            reference_type: "System",
            reference_id: null,
            expires_at: "2025-06-01T09:00:00+06:30",
            expired_at: null,
            adjustment_reason: null,
            created_by_name: null,
            created_at: "2024-06-01T09:00:00+06:30",
        },
    ],
    meta: {
        current_page: 1,
        per_page: 20,
        total: 5,
        last_page: 1,
        from: 1,
        to: 5,
    },
};

// ─────────────────────────────────────────────────────────
// 5. Tiers: Full List
// ─────────────────────────────────────────────────────────

export const mockTiersList: ApiResponse<Tier[]> = {
    success: true,
    message: "Tiers retrieved.",
    data: [tierBronze, tierSilver, tierGold, tierPlatinum],
};

// ─────────────────────────────────────────────────────────
// 6. Auth: OTP Verify Success
// ─────────────────────────────────────────────────────────

export const mockOtpVerifyResponse: ApiResponse<OtpVerifyData> = {
    success: true,
    message: "Login successful.",
    data: {
        access_token: "1|abc123def456ghi789jkl012mno345pqr678stu",
        token_type: "Bearer",
        customer: profileBase,
    },
};

// ─────────────────────────────────────────────────────────
// 7. Family — Phase 3: Not Yet Available
// ─────────────────────────────────────────────────────────

const secondaryProfile: CustomerProfile = {
    uuid: "7a2cfd83-1a4b-4fce-8bcd-3c0d9e8f7a56",
    member_code: "HYG-000124",
    name: "Thiri Wai Yan",
    phone: "+959987654321",
    email: null,
    phone_verified: true,
    date_of_birth: "1993-11-20",
    gender: "female",
    preferred_language: "my",
    is_active: true,
    points_balance: 2500,
    lifetime_points: 5200,
    tier: tierGold,
    last_visit_at: "2025-01-12T10:00:00+06:30",
    registered_at: "2024-07-15T11:00:00+06:30",
};

// Phase 3 - not yet available
export const mockFamilyData: ApiResponse<FamilyData> = {
    success: true,
    message: "Family members retrieved.",
    data: {
        is_primary: true,
        primary_account: null,
        members: [
            {
                id: 10,
                uuid: "9b1d7c1e-4f7a-4b8e-9c2d-1a2b3c4d5e6f",
                linked_customer: secondaryProfile,
                customer_relation_type: { id: 1, name: "spouse" },
                can_earn_points: true,
                can_redeem_points: true,
                approved: true,
                approved_at: "2025-01-05T10:00:00+06:30",
                approved_by_type: "customer",
                linked_at: "2025-01-05T10:00:00+06:30",
            },
        ],
        combined_points: 3750,
    },
};

// ─────────────────────────────────────────────────────────
// 8. Devices & Notifications
// ─────────────────────────────────────────────────────────

export const mockDeviceRegisteredResponse: ApiResponse<null> = {
    success: true,
    message: "Device registered.",
    data: null,
};

export const mockNotificationsList: PaginatedResponse<NotificationLog> = {
    success: true,
    data: [
        {
            uuid: "d9e0f1a2-3456-4b7c-8def-ghijkl012345",
            channel: "push",
            type: "points_earned",
            event_code: "points_earned",
            subject: "Points Earned",
            content: "You earned 150 points for your visit today.",
            status: "sent",
            metadata: {
                points: 150,
                amount: 150,
                // point_history is a list endpoint: fetch route+params, then
                // locate the point_transaction whose id matches resource_id.
                redirect: {
                    type: "point_history",
                    source: "point_transaction",
                    resource_id: 123,
                    method: "GET",
                    route: "/api/v1/customer/points/history",
                    params: { type: "earn" },
                },
            },
            is_read: false,
            read_at: null,
            sent_at: "2025-01-10T14:35:00+06:30",
            created_at: "2025-01-10T14:35:00+06:30",
        },
        {
            uuid: "e0f1a2b3-4567-4c8d-9ef0-hijklm012345",
            channel: "push",
            type: "tier_upgrade",
            event_code: "tier_upgrade",
            subject: "Congratulations! You reached Silver tier",
            content:
                "You have been upgraded to Silver tier. Enjoy 1.5x points on all services.",
            status: "sent",
            metadata: {
                tier: "Silver",
                tier_slug: "silver",
                redirect: {
                    type: "tier_progress",
                    source: null,
                    resource_id: null,
                    method: "GET",
                    route: "/api/v1/customer/tier/progress",
                    params: null,
                },
            },
            is_read: true,
            read_at: "2025-01-02T10:00:00+06:30",
            sent_at: "2025-01-01T09:00:00+06:30",
            created_at: "2025-01-01T09:00:00+06:30",
        },
        {
            uuid: "f1a2b3c4-5678-4d9e-0f01-ijklmn012345",
            channel: "in_app",
            type: "points_expiring",
            event_code: "points_expiry_reminder",
            subject: "Points Expiring Soon",
            content:
                "200 points will expire on 28 Feb 2025. Redeem them before they expire.",
            status: "sent",
            metadata: {
                points: 200,
                days: 30,
                redirect: {
                    type: "points_expiring",
                    source: null,
                    resource_id: null,
                    method: "GET",
                    route: "/api/v1/customer/points/expiring",
                    params: { days: 30 },
                },
            },
            is_read: false,
            read_at: null,
            sent_at: "2025-01-15T08:00:00+06:30",
            created_at: "2025-01-15T08:00:00+06:30",
        },
    ],
    meta: {
        current_page: 1,
        per_page: 20,
        total: 3,
        last_page: 1,
        from: 1,
        to: 3,
    },
};

// ─────────────────────────────────────────────────────────
// Additional: Member QR and Expiring Points
// ─────────────────────────────────────────────────────────

export const mockMemberQr: ApiResponse<MemberQr> = {
    success: true,
    message: "QR code retrieved.",
    data: {
        qr_content: "member:yangon-general:HYG-000123",
        member_code: "HYG-000123",
    },
};

export const mockExpiringPoints: ApiResponse<ExpiringPointsEntry[]> = {
    success: true,
    message: "Expiring points retrieved.",
    data: [
        {
            expiry_date: "2025-02-28",
            points: 200,
            days_remaining: 44,
        },
        {
            expiry_date: "2025-03-31",
            points: 350,
            days_remaining: 75,
        },
    ],
};
