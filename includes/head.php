<?php
/** @var string $page_title */
/** @var string|null $page_description */
$page_title = $page_title ?? META_TITLE;
$page_description = $page_description ?? META_DESCRIPTION;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <?php require __DIR__ . '/gtm-head.php'; ?>
    <?php require __DIR__ . '/google-ads-tag.php'; ?>
    <?php if (!empty($imuv_pagina_obrigado)): ?>
        <?php require __DIR__ . '/google-ads-conversion-obrigado.php'; ?>
    <?php endif; ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="<?= htmlspecialchars(THEME_COLOR, ENT_QUOTES, 'UTF-8') ?>">
    <meta name="description" content="<?= htmlspecialchars($page_description, ENT_QUOTES, 'UTF-8') ?>">
    <?php if (defined('LEADS_API_URL') && LEADS_API_URL !== ''): ?>
        <meta name="imuv-leads-api" content="<?= htmlspecialchars(LEADS_API_URL, ENT_QUOTES, 'UTF-8') ?>">
    <?php endif; ?>
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:description" content="<?= htmlspecialchars($page_description, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:locale" content="pt_BR">
    <meta name="twitter:card" content="summary_large_image">
    <?php
    $canonical = !empty($imuv_form_page)
        ? landing_form_page_full_url($landing_slug ?? 'default')
        : landing_page_full_url($landing_slug ?? 'default');
    ?>
    <link rel="canonical" href="<?= htmlspecialchars($canonical, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:url" content="<?= htmlspecialchars($canonical, ENT_QUOTES, 'UTF-8') ?>">
    <title><?= htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="dns-prefetch" href="https://wa.me">
    <link rel="preconnect" href="https://wa.me" crossorigin>
    <link rel="preconnect" href="https://elfsightcdn.com" crossorigin>
    <link rel="icon" href="<?= htmlspecialchars(site_logo_url(), ENT_QUOTES, 'UTF-8') ?>" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset_v('css/main.css') ?>">
    <link rel="stylesheet" href="<?= asset_v('css/theme-light.css') ?>">
    <link rel="stylesheet" href="<?= asset_v('css/responsive.css') ?>">
    <link rel="stylesheet" href="<?= asset_v('css/layout-responsive.css') ?>">
    <link rel="stylesheet" href="<?= asset_v('css/conversion.css') ?>">
    <link rel="stylesheet" href="<?= asset_v('css/clientes-carousel.css') ?>">
    <link rel="stylesheet" href="<?= asset_v('css/hero-risks.css') ?>">
    <link rel="stylesheet" href="<?= asset_v('css/hero-header-responsive.css') ?>">
    <?php if (!empty($imuv_form_page)): ?>
        <link rel="stylesheet" href="<?= asset_v('css/form-page.css') ?>">
    <?php else: ?>
        <link rel="preload" as="image" href="<?= asset_url(landing_bg_hero()) ?>" fetchpriority="high">
    <?php endif; ?>
</head>
<body class="<?= htmlspecialchars($body_class ?? 'theme-light', ENT_QUOTES, 'UTF-8') ?>" data-wa-phone="<?= htmlspecialchars(WHATSAPP_PHONE, ENT_QUOTES, 'UTF-8') ?>">
<?php if (empty($imuv_pagina_obrigado)): ?>
<?php require __DIR__ . '/gtm-body.php'; ?>
<?php endif; ?>
<script>
(function () {
    if (typeof window.__IMUV_LEADS_API_URL__ === 'string' && window.__IMUV_LEADS_API_URL__.trim()) return;
    var host = window.location.hostname;
    if (host === 'localhost' || host === '127.0.0.1') {
        window.__IMUV_LEADS_API_URL__ = '/api/leads';
        return;
    }
    var meta = document.querySelector('meta[name="imuv-leads-api"]');
    if (meta && meta.content.trim()) {
        window.__IMUV_LEADS_API_URL__ = meta.content.trim();
    }
})();
window.__IMUV_SITE__ = {
    thankyouUrl: <?= json_encode(thankyou_page_url(), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
    whatsappUrl: <?= json_encode(whatsapp_url(WHATSAPP_MESSAGE_ORCAMENTO), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
    lpSource: <?= json_encode(landing_lead_lp_source(), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
    leadServiceLabel: <?= json_encode(landing_lead_service_label(), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>
};
</script>
