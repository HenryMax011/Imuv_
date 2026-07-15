<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

imuv_api_send_cors_headers();

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'OPTIONS') {
    http_response_code(204);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    imuv_api_json(405, ['success' => false, 'message' => 'Método não permitido. Use POST.']);
}

try {
    $body = imuv_api_read_json_body();
    $lead = imuv_api_build_lead($body);

    if (strlen($lead['name']) < 3) {
        imuv_api_json(400, [
            'success' => false,
            'message' => 'Nome obrigatório com no mínimo 3 caracteres.',
        ]);
    }

    if ($lead['phone'] === '') {
        imuv_api_json(400, [
            'success' => false,
            'message' => 'Telefone é obrigatório.',
        ]);
    }

    if (!imuv_api_has_delivery_channel()) {
        imuv_api_json(503, [
            'success' => false,
            'message' =>
                'Não foi possível registrar sua solicitação no momento (integração indisponível). '
                . 'Tente novamente em instantes ou fale pelo WhatsApp.',
        ]);
    }

    ignore_user_abort(true);
    imuv_api_accept_lead($lead);
} catch (Throwable $e) {
    error_log('[imuv-api-php] Erro interno: ' . $e->getMessage());
    imuv_api_json(500, [
        'success' => false,
        'message' => 'Erro interno no servidor.',
    ]);
}
