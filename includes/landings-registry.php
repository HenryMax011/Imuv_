<?php

declare(strict_types=1);

/**
 * Registro central das URLs de landing (site completo em cada path).
 */
function imuv_landings_config(): array
{
    static $config = null;
    if ($config === null) {
        $config = require dirname(__DIR__) . '/config/landings.php';
    }

    return $config;
}

/** Paths web das landings (sem default), ex.: /alvara-de-funcionamento */
function imuv_landing_paths(): array
{
    $paths = [];
    foreach (imuv_landings_config() as $slug => $data) {
        if ($slug === 'default') {
            continue;
        }
        $path = trim((string) ($data['path'] ?? $slug), '/');
        if ($path !== '') {
            $paths[] = '/' . $path;
        }
    }

    return $paths;
}

function imuv_landing_path(string $slug): string
{
    if ($slug === 'default') {
        return '';
    }

    $data = imuv_landings_config()[$slug] ?? null;
    if ($data === null) {
        return '';
    }

    return trim((string) ($data['path'] ?? $slug), '/');
}

function imuv_landing_is_valid(string $slug): bool
{
    return isset(imuv_landings_config()[$slug]);
}

/**
 * URL pública da landing (path absoluto a partir da raiz do site).
 */
function landing_page_url(string $slug = 'default'): string
{
    $base = BASE_PATH === '' ? '' : rtrim(BASE_PATH, '/');
    if ($slug === 'default' || !imuv_landing_is_valid($slug)) {
        return $base === '' ? '/' : $base . '/';
    }

    $path = imuv_landing_path($slug);

    return ($base === '' ? '' : $base) . '/' . $path . '/';
}

/**
 * URL absoluta (quando o host está disponível).
 */
function landing_page_full_url(string $slug = 'default'): string
{
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['SERVER_PORT']) && (string) $_SERVER['SERVER_PORT'] === '443');
    $scheme = $https ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';

    return $scheme . '://' . $host . landing_page_url($slug);
}

/**
 * URL da página dedicada só com o formulário (?p=slug nas landings).
 */
function landing_form_page_url(?string $slug = null): string
{
    $slug = $slug ?? ($GLOBALS['landing_slug'] ?? 'default');
    $url = page_url('orcamento.php');

    if ($slug !== 'default' && imuv_landing_is_valid($slug)) {
        $url .= '?p=' . rawurlencode($slug);
    }

    return $url;
}

/**
 * Botões de orçamento / WhatsApp → página do formulário.
 */
function form_section_url(string $section = 'orcamento'): string
{
    return landing_form_page_url();
}

function landing_form_page_full_url(?string $slug = null): string
{
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['SERVER_PORT']) && (string) $_SERVER['SERVER_PORT'] === '443');
    $scheme = $https ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';

    return $scheme . '://' . $host . landing_form_page_url($slug);
}

function page_url(string $path = ''): string
{
    $base = BASE_PATH === '' ? '' : rtrim(BASE_PATH, '/');
    $path = ltrim($path, '/');

    if ($path === '') {
        return $base === '' ? '/' : $base . '/';
    }

    return ($base === '' ? '' : $base) . '/' . $path;
}
