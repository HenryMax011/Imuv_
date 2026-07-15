<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

imuv_api_send_cors_headers();

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'OPTIONS') {
    http_response_code(204);
    exit;
}

$channels = imuv_api_summarize_channels();

imuv_api_json(200, [
    'ok' => true,
    'runtime' => 'php',
    'leadEndpoint' => 'POST /api/leads',
    'requiresCompanyField' => false,
    'leadBrandName' => imuv_api_lead_brand(),
    'channels' => $channels,
]);
