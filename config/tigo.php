<?php

return [
    'tsource' => '8520',
    // Keep the campaign in preview until its destination and privacy policy are ready.
    'enabled' => (bool) env('TIGO_CAMPAIGN_ENABLED', false),
    'database_id' => env('GOCONTACT_TIGO_DATABASE_ID'),
    'privacy_url' => env('TIGO_PRIVACY_URL'),
    'privacy_version' => env('TIGO_PRIVACY_VERSION', '1.0'),
];
