<?php
/** @var array $hero */
$hero_bg = asset_url(landing_bg_hero());
$hero_bg_accent = asset_url(landing_bg_hero_accent());
?>
<section id="hero" class="hero hero--light">
    <div class="hero-skyline" aria-hidden="true" style="--hero-bg: url('<?= htmlspecialchars($hero_bg, ENT_QUOTES, 'UTF-8') ?>'); --hero-bg-accent: url('<?= htmlspecialchars($hero_bg_accent, ENT_QUOTES, 'UTF-8') ?>')">
        <span class="hero-skyline__accent" aria-hidden="true"></span>
    </div>
    <div class="container hero-layout">
        <div class="hero-aside">
            <div id="orcamento" class="hero-form-wrap">
                <?php
                $form_id = 'lead-form-hero';
                $form_compact = true;
                $lead_redirect = 'thankyou';
                $form_title = 'Solicite seu orçamento gratuito';
                $form_subtitle = '';
                require __DIR__ . '/../includes/lead-form.php';
                ?>
            </div>
        </div>
        <div class="hero-copy">
            <h1 class="hero-title">
                <?php if (!empty($hero['title_dark'])): ?>
                    <span class="hero-title__line"><?= htmlspecialchars($hero['title_dark'], ENT_QUOTES, 'UTF-8') ?></span>
                <?php endif; ?>
                <?php if (!empty($hero['title_orange'])): ?>
                    <span class="hero-title__line"><?= htmlspecialchars($hero['title_orange'], ENT_QUOTES, 'UTF-8') ?></span>
                <?php endif; ?>
            </h1>
            <?php foreach ($hero['paragraphs'] as $p): ?>
                <p class="hero-text"><?= format_hero_paragraph($p) ?></p>
            <?php endforeach; ?>
            <?php if (!empty($hero['bullets'])): ?>
                <ul class="hero-bullets">
                    <?php foreach ($hero['bullets'] as $bullet): ?>
                        <li>
                            <span class="hero-check" aria-hidden="true">✓</span>
                            <span><?= htmlspecialchars($bullet, ENT_QUOTES, 'UTF-8') ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
            <div class="hero-cta-block">
                <a href="<?= htmlspecialchars(form_section_url('orcamento'), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-whatsapp btn-whatsapp--hero btn-whatsapp--pulse" data-cta-form="orcamento">
                    <?php require __DIR__ . '/../includes/whatsapp-icon.php'; ?>
                    Quero Orçamento Grátis
                </a>
                <?php if (defined('HERO_CLOSING') && HERO_CLOSING !== ''): ?>
                    <p class="hero-closing"><?= htmlspecialchars(HERO_CLOSING, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>
                <a href="#orcamento" class="hero-cta-alt">
                    <span class="hero-cta-alt__desktop">Ou preencha o formulário à esquerda ←</span>
                    <span class="hero-cta-alt__mobile">Ou preencha o formulário acima ↑</span>
                </a>
            </div>
        </div>
    </div>
</section>
