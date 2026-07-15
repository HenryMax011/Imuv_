<?php

declare(strict_types=1);

/**
 * API de leads Imuv (PHP) — webhook Pluga/RD Station + SMTP opcional.
 */

/** Webhook Pluga → RD Station (pode sobrescrever em api/.env). */
const IMUV_DEFAULT_RD_WEBHOOK =
    'https://hooks.pluga.co/v2/webhooks/MTcxMDc0MjUxNjc2NTA2NDc1MDBUMTc3Nzg5OTA0Mw';

function imuv_api_webhook_url(): string
{
    $url = imuv_api_env('RD_WEBHOOK_URL');

    return $url !== '' ? $url : IMUV_DEFAULT_RD_WEBHOOK;
}

function imuv_api_load_env(): void
{
    static $loaded = false;
    if ($loaded) {
        return;
    }
    $loaded = true;

    $candidates = [
        __DIR__ . '/.env',
    ];

    foreach ($candidates as $path) {
        if (!is_readable($path)) {
            continue;
        }
        foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#')) {
                continue;
            }
            if (!str_contains($line, '=')) {
                continue;
            }
            [$key, $value] = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value);
            if (
                (str_starts_with($value, '"') && str_ends_with($value, '"'))
                || (str_starts_with($value, "'") && str_ends_with($value, "'"))
            ) {
                $value = substr($value, 1, -1);
            }
            if ($key !== '' && getenv($key) === false) {
                putenv($key . '=' . $value);
                $_ENV[$key] = $value;
            }
        }
        break;
    }
}

function imuv_api_env(string $key, string $default = ''): string
{
    $value = getenv($key);
    if ($value === false || $value === '') {
        return $default;
    }

    return trim((string) $value);
}

function imuv_api_lead_brand(): string
{
    $brand = imuv_api_env('LEAD_BRAND_NAME', 'IMUV');

    return $brand !== '' ? $brand : 'IMUV';
}

function imuv_api_json(int $status, array $payload): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

/** Responde 200 ao cliente e entrega o lead em background (FastCGI). */
function imuv_api_accept_lead(array $lead): void
{
    http_response_code(200);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(
        ['success' => true, 'message' => 'Lead recebido com sucesso.'],
        JSON_UNESCAPED_UNICODE
    );

    if (function_exists('fastcgi_finish_request')) {
        fastcgi_finish_request();
        imuv_api_deliver_lead($lead);
        exit;
    }

    imuv_api_deliver_lead($lead);
    exit;
}

function imuv_api_is_local_origin(string $origin): bool
{
    return (bool) preg_match('#^https?://(localhost|127\.0\.0\.1)(:\d+)?$#i', trim($origin));
}

function imuv_api_send_cors_headers(): void
{
    $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
    $allowedList = imuv_api_env('ALLOWED_ORIGIN');

    if ($allowedList === '') {
        if ($origin !== '') {
            header('Access-Control-Allow-Origin: ' . $origin);
            header('Vary: Origin');
        } else {
            header('Access-Control-Allow-Origin: *');
        }
    } elseif ($origin !== '' && (imuv_api_is_local_origin($origin) || in_array($origin, array_map('trim', explode(',', $allowedList)), true))) {
        header('Access-Control-Allow-Origin: ' . $origin);
        header('Vary: Origin');
    }

    header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Accept');
    header('Access-Control-Max-Age: 86400');
}

function imuv_api_normalize_phone(string $value): string
{
    return preg_replace('/\D+/', '', $value) ?? '';
}

function imuv_api_client_ip(): string
{
    $forwarded = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? '';
    if (is_string($forwarded) && $forwarded !== '') {
        return trim(explode(',', $forwarded)[0]);
    }

    return $_SERVER['REMOTE_ADDR'] ?? '';
}

function imuv_api_is_valid_email(string $email): bool
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function imuv_api_resolve_email(string $emailRaw, string $phoneDigits): string
{
    $email = strtolower(trim($emailRaw));
    if ($email !== '' && imuv_api_is_valid_email($email)) {
        return $email;
    }
    if ($phoneDigits !== '') {
        return 'lead.' . $phoneDigits . '@imuvengenharia.com.br';
    }

    return 'lead@imuvengenharia.com.br';
}

function imuv_api_summarize_channels(): array
{
    $smtpReady = imuv_api_env('SMTP_HOST') !== ''
        && imuv_api_env('SMTP_PORT') !== ''
        && imuv_api_env('SMTP_USER') !== ''
        && imuv_api_env('SMTP_PASS') !== ''
        && imuv_api_env('ALERT_EMAIL_TO') !== '';
    $webhookReady = imuv_api_webhook_url() !== '';
    $rdTokenReady = imuv_api_env('RD_TOKEN') !== '';

    return [
        'smtpReady' => $smtpReady,
        'webhookReady' => $webhookReady,
        'rdTokenReady' => $rdTokenReady,
    ];
}

function imuv_api_has_delivery_channel(): bool
{
    $channels = imuv_api_summarize_channels();

    return $channels['smtpReady'] || $channels['webhookReady'] || $channels['rdTokenReady'];
}

function imuv_api_read_json_body(): array
{
    $raw = file_get_contents('php://input');
    if (!is_string($raw) || $raw === '') {
        return [];
    }
    $decoded = json_decode($raw, true);

    return is_array($decoded) ? $decoded : [];
}

function imuv_api_build_lead(array $body): array
{
    $name = trim((string) ($body['name'] ?? ''));
    $phone = imuv_api_normalize_phone((string) ($body['phone'] ?? ''));
    $email = imuv_api_resolve_email((string) ($body['email'] ?? ''), $phone);
    $services = [];
    if (isset($body['services']) && is_array($body['services'])) {
        foreach ($body['services'] as $item) {
            $label = trim((string) $item);
            if ($label !== '') {
                $services[] = $label;
            }
        }
    }
    if ($services === []) {
        $services[] = 'Consulta geral';
    }

    $brand = imuv_api_lead_brand();
    $companyRaw = trim(substr((string) ($body['company'] ?? ''), 0, 200));

    return [
        'company' => $companyRaw !== '' ? $companyRaw : $brand,
        'name' => $name,
        'nome' => $name,
        'phone' => $phone,
        'telefone' => $phone,
        'email' => $email,
        'services' => $services,
        'servicos' => implode(', ', $services),
        'source' => $brand,
        'lpSource' => trim(substr((string) ($body['lpSource'] ?? ''), 0, 120)),
        'pageUrl' => trim((string) ($body['pageUrl'] ?? '')),
        'utm_source' => trim((string) ($body['utm_source'] ?? '')),
        'utm_medium' => trim((string) ($body['utm_medium'] ?? '')),
        'utm_campaign' => trim((string) ($body['utm_campaign'] ?? '')),
        'ip' => imuv_api_client_ip(),
        'conversionDate' => gmdate('c'),
    ];
}

function imuv_api_http_post_json(string $url, array $payload, int $timeoutSeconds = 45): array
{
    if (!function_exists('curl_init')) {
        throw new RuntimeException('Extensão cURL não disponível no servidor.');
    }

    $ch = curl_init($url);
    if ($ch === false) {
        throw new RuntimeException('Não foi possível iniciar cURL.');
    }

    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'Accept: application/json'],
        CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_UNICODE),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => $timeoutSeconds,
        CURLOPT_CONNECTTIMEOUT => 15,
    ]);

    $body = curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);

    if ($body === false) {
        throw new RuntimeException($error !== '' ? $error : 'Falha na requisição HTTP.');
    }

    return ['status' => $status, 'body' => (string) $body];
}

function imuv_api_notify_webhook(array $lead): void
{
    $url = imuv_api_webhook_url();
    $result = imuv_api_http_post_json($url, $lead);
    if ($result['status'] < 200 || $result['status'] >= 300) {
        $snippet = trim(substr($result['body'], 0, 280));
        throw new RuntimeException(
            'Webhook RD/Pluga falhou com status ' . $result['status']
            . ($snippet !== '' ? ': ' . $snippet : '')
        );
    }
}

function imuv_api_notify_rd_events(array $lead): void
{
    $token = imuv_api_env('RD_TOKEN');
    if ($token === '') {
        return;
    }

    $eventsUrl = imuv_api_env(
        'RD_STATION_EVENTS_URL',
        'https://api.rd.services/platform/events'
    );

    $conversionId = $lead['lpSource'] !== ''
        ? ($lead['source'] . '|' . $lead['lpSource'])
        : $lead['source'];

    $payload = [
        'event_type' => 'CONVERSION',
        'event_family' => 'CDP',
        'payload' => [
            'conversion_identifier' => $conversionId,
            'email' => $lead['email'],
            'name' => $lead['name'],
            'personal_phone' => $lead['phone'],
            'cf_services' => implode(', ', $lead['services']),
            'cf_page_url' => $lead['pageUrl'],
            'cf_lp_source' => $lead['lpSource'],
            'traffic_source' => $lead['utm_source'],
            'traffic_medium' => $lead['utm_medium'],
            'traffic_campaign' => $lead['utm_campaign'],
        ],
    ];

    if (!function_exists('curl_init')) {
        throw new RuntimeException('Extensão cURL não disponível no servidor.');
    }

    $ch = curl_init($eventsUrl);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'Accept: application/json',
            'Authorization: Bearer ' . $token,
        ],
        CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_UNICODE),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 45,
    ]);

    $body = curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($status < 200 || $status >= 300) {
        $snippet = is_string($body) ? trim(substr($body, 0, 280)) : '';
        throw new RuntimeException(
            'RD events falhou com status ' . $status . ($snippet !== '' ? ': ' . $snippet : '')
        );
    }
}

function imuv_api_escape_html(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function imuv_api_build_email_html(array $lead): string
{
    $row = static function (string $label, string $value): string {
        return '<tr><td style="padding:10px;border:1px solid #ddd;font-weight:700;background:#f8f8f8;width:240px;">'
            . imuv_api_escape_html($label)
            . '</td><td style="padding:10px;border:1px solid #ddd;">'
            . imuv_api_escape_html($value)
            . '</td></tr>';
    };

    $lpRow = $lead['lpSource'] !== ''
        ? $row('Landing / campanha (lpSource)', $lead['lpSource'])
        : '';

    return '<div style="font-family:Arial,Helvetica,sans-serif;color:#222;">'
        . '<h2 style="margin-bottom:12px;">Novo lead recebido</h2>'
        . '<table style="border-collapse:collapse;width:100%;max-width:900px;">'
        . $row('Empresa / marca', $lead['company'])
        . $row('Nome', $lead['name'])
        . $row('Telefone', $lead['phone'])
        . $row('E-mail', $lead['email'])
        . $row('Serviços', implode(', ', $lead['services']))
        . $row('Origem', $lead['source'])
        . $lpRow
        . $row('URL', $lead['pageUrl'])
        . $row('IP', $lead['ip'])
        . $row('Data de conversão', $lead['conversionDate'])
        . $row('UTM source', $lead['utm_source'])
        . $row('UTM medium', $lead['utm_medium'])
        . $row('UTM campaign', $lead['utm_campaign'])
        . '</table></div>';
}

function imuv_api_parse_mailbox(string $from): array
{
    $from = trim($from);
    if (preg_match('/^(.+?)<([^>]+)>$/', $from, $matches) === 1) {
        return [
            'name' => trim($matches[1], " \t\"'"),
            'email' => trim($matches[2]),
        ];
    }

    return ['name' => '', 'email' => $from];
}

function imuv_api_smtp_read($socket): string
{
    $response = '';
    while (($line = fgets($socket, 515)) !== false) {
        $response .= $line;
        if (isset($line[3]) && $line[3] === ' ') {
            break;
        }
    }

    return $response;
}

function imuv_api_smtp_expect($socket, array $codes): bool
{
    $response = imuv_api_smtp_read($socket);
    if ($response === '') {
        return false;
    }
    $code = (int) substr($response, 0, 3);

    return in_array($code, $codes, true);
}

function imuv_api_smtp_command($socket, string $command, array $okCodes): bool
{
    fwrite($socket, $command . "\r\n");

    return imuv_api_smtp_expect($socket, $okCodes);
}

function imuv_api_smtp_send(string $to, string $subject, string $html, string $fromHeader): bool
{
    $host = imuv_api_env('SMTP_HOST');
    $port = (int) imuv_api_env('SMTP_PORT', '465');
    $user = imuv_api_env('SMTP_USER');
    $pass = imuv_api_env('SMTP_PASS');
    $secure = strtolower(imuv_api_env('SMTP_SECURE', 'true')) === 'true';

    if ($host === '' || $port <= 0 || $user === '' || $pass === '') {
        return false;
    }

    $from = imuv_api_parse_mailbox($fromHeader !== '' ? $fromHeader : $user);
    if ($from['email'] === '') {
        $from['email'] = $user;
    }

    $remote = ($secure ? 'ssl://' : '') . $host . ':' . $port;
    $errno = 0;
    $errstr = '';
    $socket = @stream_socket_client(
        $remote,
        $errno,
        $errstr,
        30,
        STREAM_CLIENT_CONNECT,
        stream_context_create(['ssl' => ['verify_peer' => true, 'verify_peer_name' => true]])
    );

    if ($socket === false) {
        error_log('[imuv-api-php][SMTP] Conexão falhou: ' . $errstr . ' (' . $errno . ')');

        return false;
    }

    stream_set_timeout($socket, 30);

    try {
        if (!imuv_api_smtp_expect($socket, [220])) {
            throw new RuntimeException('Resposta inicial inválida.');
        }
        if (!imuv_api_smtp_command($socket, 'EHLO imuv.local', [250])) {
            throw new RuntimeException('EHLO rejeitado.');
        }
        if (!imuv_api_smtp_command($socket, 'AUTH LOGIN', [334])) {
            throw new RuntimeException('AUTH LOGIN rejeitado.');
        }
        if (!imuv_api_smtp_command($socket, base64_encode($user), [334])) {
            throw new RuntimeException('Usuário SMTP rejeitado.');
        }
        if (!imuv_api_smtp_command($socket, base64_encode($pass), [235])) {
            throw new RuntimeException('Senha SMTP rejeitada.');
        }
        if (!imuv_api_smtp_command($socket, 'MAIL FROM:<' . $from['email'] . '>', [250])) {
            throw new RuntimeException('MAIL FROM rejeitado.');
        }
        if (!imuv_api_smtp_command($socket, 'RCPT TO:<' . $to . '>', [250, 251])) {
            throw new RuntimeException('RCPT TO rejeitado.');
        }
        if (!imuv_api_smtp_command($socket, 'DATA', [354])) {
            throw new RuntimeException('DATA rejeitado.');
        }

        $encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';
        $fromLine = $from['name'] !== ''
            ? '=?UTF-8?B?' . base64_encode($from['name']) . '?= <' . $from['email'] . '>'
            : $from['email'];

        $message = ''
            . 'Date: ' . gmdate('D, d M Y H:i:s') . ' +0000' . "\r\n"
            . 'From: ' . $fromLine . "\r\n"
            . 'To: <' . $to . '>' . "\r\n"
            . 'Subject: ' . $encodedSubject . "\r\n"
            . 'MIME-Version: 1.0' . "\r\n"
            . 'Content-Type: text/html; charset=UTF-8' . "\r\n"
            . 'Content-Transfer-Encoding: 8bit' . "\r\n"
            . "\r\n"
            . $html . "\r\n"
            . '.';

        fwrite($socket, $message . "\r\n");
        if (!imuv_api_smtp_expect($socket, [250])) {
            throw new RuntimeException('Envio da mensagem rejeitado.');
        }

        imuv_api_smtp_command($socket, 'QUIT', [221]);

        return true;
    } catch (Throwable $e) {
        error_log('[imuv-api-php][SMTP] ' . $e->getMessage());

        return false;
    } finally {
        fclose($socket);
    }
}

function imuv_api_try_send_email(array $lead): bool
{
    $to = imuv_api_env('ALERT_EMAIL_TO');
    if ($to === '') {
        error_log('[imuv-api-php][SMTP] ALERT_EMAIL_TO não definido.');

        return false;
    }

    if (
        imuv_api_env('SMTP_HOST') === ''
        || imuv_api_env('SMTP_PORT') === ''
        || imuv_api_env('SMTP_USER') === ''
        || imuv_api_env('SMTP_PASS') === ''
    ) {
        error_log('[imuv-api-php][SMTP] Configuração SMTP incompleta.');

        return false;
    }

    $from = imuv_api_env('SMTP_FROM', imuv_api_env('SMTP_USER'));
    $subject = '[CONTATO FORM] ' . imuv_api_lead_brand();

    return imuv_api_smtp_send($to, $subject, imuv_api_build_email_html($lead), $from);
}

function imuv_api_deliver_lead(array $lead): void
{
    $emailOk = imuv_api_try_send_email($lead);
    if ($emailOk) {
        error_log('[imuv-api-php] E-mail enviado para ' . imuv_api_env('ALERT_EMAIL_TO') . ' — lead: ' . $lead['email']);
    }
    $rdOk = false;

    try {
        imuv_api_notify_webhook($lead);
        $rdOk = true;
    } catch (Throwable $e) {
        error_log('[imuv-api-php] Webhook: ' . $e->getMessage());
    }

    if (!$rdOk && imuv_api_env('RD_TOKEN') !== '') {
        try {
            imuv_api_notify_rd_events($lead);
            $rdOk = true;
        } catch (Throwable $e) {
            error_log('[imuv-api-php] RD events: ' . $e->getMessage());
        }
    }

    if (!$emailOk && !$rdOk) {
        error_log('[imuv-api-php] Nenhum canal entregou o lead: ' . $lead['email']);
    }
}

imuv_api_load_env();
