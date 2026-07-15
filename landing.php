<?php

declare(strict_types=1);

/**
 * Roteador único — site completo por slug (?p=alvara-de-funcionamento).
 */
require_once __DIR__ . '/includes/landings-registry.php';

$slug = isset($_GET['p']) ? (string) $_GET['p'] : '';
$slug = preg_replace('/[^a-z0-9-]/', '', $slug) ?? '';

if ($slug === '' || !imuv_landing_is_valid($slug) || $slug === 'default') {
    http_response_code(404);
    header('Content-Type: text/plain; charset=UTF-8');
    echo 'Landing não encontrada.';
    exit;
}

require __DIR__ . '/includes/bootstrap.php';

render_landing_page($slug);
