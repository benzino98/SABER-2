<?php

return [
    /*
    |--------------------------------------------------------------------------
    | State & Portal Identity (Confirmed at Inception)
    |--------------------------------------------------------------------------
    */
    'state_name' => env('PORTAL_STATE_NAME', 'Plateau State'),
    'portal_name' => env('PORTAL_NAME', 'Plateau State Ease of Doing Business Portal'),
    'programme_name' => env('PORTAL_PROGRAMME_NAME', 'State Action on Business Enabling Reforms (SABER)'),
    'secretariat_name' => env('PORTAL_SECRETARIAT_NAME', 'Plateau State Ease of Doing Business / SABER Secretariat'),
    'display_timezone' => env('APP_DISPLAY_TIMEZONE', 'Africa/Lagos'),

    /*
    |--------------------------------------------------------------------------
    | Demo Mode Guard
    |--------------------------------------------------------------------------
    | Local demo records are clearly labelled and must never be seeded in production.
    */
    'demo_banner_enabled' => env('PORTAL_DEMO_BANNER', env('APP_ENV', 'production') === 'local'),

    /*
    |--------------------------------------------------------------------------
    | Central GRM Configuration
    |--------------------------------------------------------------------------
    */
    'grm' => [
        'reference_prefix' => env('GRM_REFERENCE_PREFIX', 'GRM'),
        'max_attachment_kb' => (int) env('GRM_MAX_ATTACHMENT_KB', 5120),
        'allowed_mimes' => ['pdf', 'jpg', 'jpeg', 'png', 'doc', 'docx'],
        'sms_driver' => env('GRM_SMS_DRIVER', 'log'),
        'require_mfa_for_privileged' => env('PORTAL_REQUIRE_MFA', false),
        'tracking_otp_ttl_minutes' => (int) env('GRM_TRACKING_OTP_TTL', 15),
    ],

    /*
    |--------------------------------------------------------------------------
    | Policy Items Requiring State Confirmation Before Go-Live
    |--------------------------------------------------------------------------
    */
    'unresolved_policy_items' => [
        'official_mda_list' => 'Confirm participating MDAs, primary/backup GRM officers and escalation contacts.',
        'signed_slas' => 'Obtain formally signed MDA Service Level Agreements before displaying public turnaround promises.',
        'approved_fees' => 'Verify official fee schedules, units and payment channels with each responsible MDA.',
        'privacy_notice' => 'Approve NDPA 2023 compliant privacy notice, lawful basis and data-retention schedule.',
        'sensitive_cases_sop' => 'Confirm restricted routing and escalation authority for corruption, fraud or harassment complaints.',
        'sms_provider' => 'Procure and configure approved Nigerian SMS gateway credentials in environment secrets.',
    ],
];
