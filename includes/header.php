<?php
/** @var array<int, array{name: string, hash: string}> $nav_items */
$form_url = form_section_url('orcamento');
?>
<header class="site-header site-header--navy" id="site-header">
    <div class="container header-inner">
        <a href="<?= htmlspecialchars(landing_page_url($landing_slug ?? 'default'), ENT_QUOTES, 'UTF-8') ?>#hero" class="brand" aria-label="Ir para o topo">
            <img
                src="<?= htmlspecialchars(site_logo_url(), ENT_QUOTES, 'UTF-8') ?>"
                alt="<?= htmlspecialchars(SITE_NAME, ENT_QUOTES, 'UTF-8') ?>"
                width="640"
                height="144"
                fetchpriority="high"
                decoding="async"
            >
        </a>

        <nav class="nav-desktop" aria-label="Navegação principal">
            <?php foreach ($nav_items as $item): ?>
                <a href="<?= htmlspecialchars(section_href((string) $item['hash']), ENT_QUOTES, 'UTF-8') ?>" class="nav-link"><?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?></a>
            <?php endforeach; ?>
        </nav>

        <div class="header-actions">
            <a href="<?= htmlspecialchars($form_url, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-header-cta btn-header-cta--wa header-cta" data-cta-form="orcamento">
                <?php require __DIR__ . '/whatsapp-icon.php'; ?>
                Orçamento Grátis
            </a>
            <button type="button" class="nav-toggle" id="nav-toggle" aria-expanded="false" aria-controls="mobile-nav" aria-label="Abrir menu de navegação">
                <span class="nav-toggle-bar"></span>
                <span class="nav-toggle-bar"></span>
                <span class="nav-toggle-bar"></span>
            </button>
        </div>
    </div>

    <div class="mobile-nav" id="mobile-nav" hidden>
        <nav aria-label="Menu mobile">
            <?php foreach ($nav_items as $item): ?>
                <a href="<?= htmlspecialchars(section_href((string) $item['hash']), ENT_QUOTES, 'UTF-8') ?>" class="mobile-nav-link"><?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?></a>
            <?php endforeach; ?>
            <a href="<?= htmlspecialchars($form_url, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-whatsapp btn-whatsapp--block mobile-nav-cta" data-cta-form="orcamento">
                <?php require __DIR__ . '/whatsapp-icon.php'; ?>
                Orçamento gratuito
            </a>
        </nav>
    </div>
</header>
