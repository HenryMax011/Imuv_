<?php

declare(strict_types=1);

/**
 * Gera arquivos de entrada e regras .htaccess para cada landing (site completo).
 * Uso: php tools/sync-landing-urls.php
 */
$root = dirname(__DIR__);
require $root . '/includes/landings-registry.php';

$landings = imuv_landings_config();
$rules = [];
$created = [];

foreach ($landings as $slug => $data) {
    if ($slug === 'default') {
        continue;
    }

    $path = imuv_landing_path($slug);
    if ($path === '') {
        continue;
    }

    $phpFile = $root . '/' . $path . '.php';
    $phpContent = <<<PHP
<?php

declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

render_landing_page('{$slug}');

PHP;

    if (!is_file($phpFile) || file_get_contents($phpFile) !== $phpContent) {
        file_put_contents($phpFile, $phpContent);
        $created[] = $path . '.php';
    }

    $dir = $root . '/' . $path;
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }

    $indexFile = $dir . '/index.php';
    $indexContent = <<<PHP
<?php

declare(strict_types=1);

require dirname(__DIR__) . '/includes/bootstrap.php';

render_landing_page('{$slug}');

PHP;

    if (!is_file($indexFile) || file_get_contents($indexFile) !== $indexContent) {
        file_put_contents($indexFile, $indexContent);
        $created[] = $path . '/index.php';
    }

    $thankyouDir = $dir . '/pagina-de-obrigado';
    if (!is_dir($thankyouDir)) {
        mkdir($thankyouDir, 0755, true);
    }

    $thankyouFile = $thankyouDir . '/index.php';
    $thankyouContent = <<<PHP
<?php

declare(strict_types=1);

require dirname(__DIR__, 2) . '/includes/render-pagina-obrigado.php';

render_pagina_obrigado('{$slug}');

PHP;

    if (!is_file($thankyouFile) || file_get_contents($thankyouFile) !== $thankyouContent) {
        file_put_contents($thankyouFile, $thankyouContent);
        $created[] = $path . '/pagina-de-obrigado/index.php';
    }

    $escaped = preg_quote($path, '#');
    $rules[] = "    RewriteRule ^{$escaped}/?\$ {$path}.php [L,QSA]";
    $rules[] = "    RewriteRule ^{$escaped}/index\\.php\$ {$path}.php [L,QSA]";
}

$htaccess = $root . '/.htaccess';
$content = file_get_contents($htaccess);
$block = "# BEGIN IMUV LANDINGS — site completo por URL\n"
    . implode("\n", $rules) . "\n"
    . "# END IMUV LANDINGS\n";

if (preg_match('/# BEGIN IMUV LANDINGS.*?# END IMUV LANDINGS\n/s', $content)) {
    $content = preg_replace(
        '/# BEGIN IMUV LANDINGS.*?# END IMUV LANDINGS\n/s',
        $block,
        $content
    ) ?? $content;
} else {
    $content = preg_replace(
        '/(RewriteCond %\{REQUEST_FILENAME\} !-d\s*\n\s*# Landings dedicadas.*?\n)/s',
        "$1\n" . $block,
        $content
    ) ?? $content . "\n" . $block;
}

file_put_contents($htaccess, $content);

echo "Landings sincronizadas: " . count($rules) / 2 . "\n";
if ($created !== []) {
    echo "Arquivos criados/atualizados:\n - " . implode("\n - ", $created) . "\n";
} else {
    echo "Arquivos de entrada já estavam corretos.\n";
}
echo ".htaccess atualizado (bloco IMUV LANDINGS).\n";
