<?php

declare(strict_types=1);

/**
 * Página de obrigado por landing (mesmo conteúdo, URL distinta para tracking).
 */
function render_pagina_obrigado(string $landing_slug): void
{
    $GLOBALS['landing_slug'] = $landing_slug;

    require dirname(__DIR__) . '/config.php';

    $page_title = 'Obrigado — ' . SITE_NAME;
    $page_description = 'Solicitação recebida com sucesso.';
    $body_class = 'theme-light page-thankyou'
        . ($landing_slug !== 'default'
            ? ' landing--' . preg_replace('/[^a-z0-9-]/', '', $landing_slug)
            : '');

    $home_url = landing_page_url($landing_slug);
    $wa = whatsapp_url(landing_whatsapp_orcamento());
    $enviado = isset($_GET['enviado']);

    /** GTM noscript no final da página (não no início do body) */
    $imuv_pagina_obrigado = true;

    require __DIR__ . '/head.php';
    require __DIR__ . '/header.php';
    ?>
    <main class="page-main">
        <section class="section section--thankyou">
            <div class="container thankyou-box">
                <div class="thankyou-icon" aria-hidden="true"><?= $enviado ? '✓' : '💬' ?></div>
                <?php if ($enviado): ?>
                    <h1 class="section-title">Solicitação enviada com sucesso!</h1>
                    <p class="section-subtitle">Recebemos seus dados. Em breve nossa equipe entrará em contato pelo WhatsApp.</p>
                <?php else: ?>
                    <h1 class="section-title">Fale com a Imuv pelo WhatsApp</h1>
                    <p class="section-subtitle">Nosso atendimento é pelo WhatsApp para você tirar dúvidas e receber orçamento gratuito com resposta ágil.</p>
                <?php endif; ?>
                <div class="thankyou-actions<?= ($enviado && OBRIGADO_AUTO_REDIRECT_WHATSAPP) ? ' thankyou-actions--solo' : '' ?>">
                    <?php if (!$enviado || !OBRIGADO_AUTO_REDIRECT_WHATSAPP): ?>
                        <a href="<?= htmlspecialchars($wa, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-whatsapp btn-whatsapp--block" target="_blank" rel="noopener noreferrer" data-wa-topic="obrigado">
                            <?php require __DIR__ . '/whatsapp-icon.php'; ?>
                            Abrir WhatsApp Agora
                        </a>
                    <?php endif; ?>
                    <a href="<?= htmlspecialchars($home_url, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-outline">Voltar ao site</a>
                </div>
            </div>
        </section>
    </main>
    <?php if ($enviado && OBRIGADO_AUTO_REDIRECT_WHATSAPP): ?>
    <script>
    window.__IMUV_OBRIGADO__ = {
        waUrl: <?= json_encode($wa, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
        redirectDelayMs: <?= (int) OBRIGADO_REDIRECT_DELAY_MS ?>
    };
    </script>
    <script src="<?= asset_v('js/obrigado.js') ?>" defer></script>
    <?php endif; ?>
    <?php require __DIR__ . '/gtm-body.php'; ?>
    <?php require __DIR__ . '/footer.php'; ?>
    <?php
}
