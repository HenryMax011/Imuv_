<?php

declare(strict_types=1);

/**
 * Página dedicada — apenas formulário de orçamento.
 * ?p=alvara-de-funcionamento mantém textos/meta da landing.
 */
require_once __DIR__ . '/includes/landings-registry.php';

$imuv_form_page = true;

$slug = isset($_GET['p']) ? (string) $_GET['p'] : 'default';
$slug = preg_replace('/[^a-z0-9-]/', '', $slug) ?? '';
if ($slug === '' || ($slug !== 'default' && !imuv_landing_is_valid($slug))) {
    $slug = 'default';
}
$GLOBALS['landing_slug'] = $slug;

require __DIR__ . '/config.php';

$page_title = 'Solicitar orçamento gratuito — ' . SITE_NAME;
$page_description = 'Preencha o formulário e receba retorno da equipe Imuv sobre regularização em São Paulo.';
$body_class = 'theme-light page-form-only'
    . ($landing_slug !== 'default' ? ' landing--' . preg_replace('/[^a-z0-9-]/', '', $landing_slug) : '');

require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header-form.php';
?>
<main class="page-main page-main--form-only" id="main-content" data-landing="<?= htmlspecialchars($landing_slug, ENT_QUOTES, 'UTF-8') ?>">
    <section class="section section--form-only" aria-labelledby="form-page-title">
        <div class="container form-only-wrap">
            <?php
            $form_id = 'lead-form-page';
            $form_compact = false;
            $lead_redirect = 'thankyou';
            $form_title = 'Solicite seu orçamento gratuito';
            $form_subtitle = defined('CTA_URGENCY') && CTA_URGENCY !== ''
                ? CTA_URGENCY
                : 'Preencha em menos de 1 minuto. Resposta rápida da nossa equipe.';
            require __DIR__ . '/includes/lead-form.php';
            ?>
        </div>
    </section>
</main>
<?php require __DIR__ . '/includes/footer-form.php'; ?>
