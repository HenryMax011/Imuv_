<?php

declare(strict_types=1);

/**
 * URL legada — redireciona para a página de obrigado da LP principal.
 */
require __DIR__ . '/config.php';

$target = thankyou_page_url('default');
if (!empty($_SERVER['QUERY_STRING'])) {
    $target .= (str_contains($target, '?') ? '&' : '?') . $_SERVER['QUERY_STRING'];
}

header('Location: ' . $target, true, 301);
exit;
