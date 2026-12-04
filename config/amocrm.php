<?php

return [
    'base_domain' => env('AMOCRM_BASE_DOMAIN', 'lestnicymt.amocrm.ru'),
    'redirect_uri' => env('AMOCRM_REDIRECT_URI', 'https://lestnici-pod-klyuch.ru/amo_install'),
    'token_file' => env('AMOCRM_TOKEN_FILE', storage_path('app/amocrm/token.json')),
    'client_id' => env('AMOCRM_CLIENT_ID', ''),
    'client_secret' => env('AMOCRM_CLIENT_SECRET', ''),
    'access_token' => env('AMOCRM_ACCESS_TOKEN', ''),
    'refresh_token' => env('AMOCRM_REFRESH_TOKEN', ''),
    'pipeline_id' => (int) env('AMOCRM_PIPELINE_ID', 3933049),
    'status_id' => (int) env('AMOCRM_STATUS_ID', 37747324),
    'phone_field_id' => (int) env('AMOCRM_PHONE_FIELD_ID', 1105717),
    'phone_enum_id' => (int) env('AMOCRM_PHONE_ENUM_ID', 0),
    'email_field_id' => (int) env('AMOCRM_EMAIL_FIELD_ID', 0),
    'email_enum_id' => (int) env('AMOCRM_EMAIL_ENUM_ID', 0),
    'site_field_id' => (int) env('AMOCRM_SITE_FIELD_ID', 1211625),
    'site_enum_id' => (int) env('AMOCRM_SITE_ENUM_ID', 0),
    'city_field_id' => (int) env('AMOCRM_CITY_FIELD_ID', 1236803),
    'site_name' => env('AMOCRM_SITE_NAME', 'lestnici-pod-klyuch.ru'),
    /*
     * Коды UTM из исходного AmoCRMClient. Живой API их не подтвердил.
     * Те же значения дублируются в комментарии сделки.
     */
    'utm_field_ids' => [
        'utm_source' => 1105731,
        'utm_medium' => 1105727,
        'utm_campaign' => 1105729,
        'utm_content' => 1105725,
        'utm_term' => 1105733,
    ],
];
