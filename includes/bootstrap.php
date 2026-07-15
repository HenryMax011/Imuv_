<?php

declare(strict_types=1);

/**
 * Renderiza a landing completa para uma variante (slug).
 */
function render_landing_page(string $landing_slug): void
{
    $GLOBALS['landing_slug'] = $landing_slug;

    require dirname(__DIR__) . '/config.php';

    require __DIR__ . '/head.php';
    require __DIR__ . '/header.php';

    $sections = [
        'hero',
        'hero-risks',
        'hero-features',
        'avaliacoes',
        'clientes',
        'stats',
        'servicos',
        'importancia',
        'beneficios',
        'quem-somos',
        'como-trabalhamos',
        'alvaras',
        'faq',
        'cta-final',
    ];

    $site_bg_attr = (defined('BG_SITE') && BG_SITE !== '')
        ? ' style="--site-bg-image: url(\'' . htmlspecialchars(asset_url(BG_SITE), ENT_QUOTES, 'UTF-8') . '\')"'
        : '';

    echo '<main class="page-main" id="main-content"' . $site_bg_attr . ' data-landing="' . htmlspecialchars($landing_slug, ENT_QUOTES, 'UTF-8') . '">';

    foreach ($sections as $section) {
        $path = dirname(__DIR__) . '/sections/' . $section . '.php';
        if (is_file($path)) {
            require $path;
        }
        if ($section === 'hero-features') {
            require __DIR__ . '/conversion-trust-strip.php';
        }
    }

    echo '</main>';

    require __DIR__ . '/footer.php';
}
