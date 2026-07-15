<?php
$home_url = landing_page_url($landing_slug ?? 'default');
?>
<header class="site-header site-header--navy site-header--form-page" id="site-header">
    <div class="container header-inner">
        <a href="<?= htmlspecialchars($home_url, ENT_QUOTES, 'UTF-8') ?>" class="brand" aria-label="Voltar para a página inicial">
            <img
                src="<?= htmlspecialchars(site_logo_url(), ENT_QUOTES, 'UTF-8') ?>"
                alt="<?= htmlspecialchars(SITE_NAME, ENT_QUOTES, 'UTF-8') ?>"
                width="640"
                height="144"
                fetchpriority="high"
                decoding="async"
            >
        </a>
        <a href="<?= htmlspecialchars($home_url, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-outline header-form-back">Voltar ao site</a>
    </div>
</header>
