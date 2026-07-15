<?php
/** @var array<int, array{title: string, desc: string, icon: string}> $hero_risks */
if (empty($hero_risks)) {
    return;
}
?>
<section id="riscos" class="section section--hero-risks" aria-labelledby="riscos-title">
    <div class="container hero-risks-wrap">
        <header class="section-header section-header--compact reveal">
            <h2 id="riscos-title" class="section-title">O que acontece sem regularizar?</h2>
            <p class="section-subtitle">Evite multas, interdições e bloqueios no seu negócio em São Paulo.</p>
        </header>
        <div class="hero-risks" role="list">
        <?php foreach ($hero_risks as $risk): ?>
            <?php
            $icon = preg_replace('/[^a-z]/', '', (string) ($risk['icon'] ?? 'alert'));
            $form_url = form_section_url('orcamento');
            ?>
            <article class="hero-risk" role="listitem">
                <span class="hero-risk__icon hero-risk__icon--<?= htmlspecialchars($icon, ENT_QUOTES, 'UTF-8') ?>" aria-hidden="true"></span>
                <div class="hero-risk__body">
                    <strong class="hero-risk__title"><?= htmlspecialchars((string) $risk['title'], ENT_QUOTES, 'UTF-8') ?></strong>
                    <p class="hero-risk__desc"><?= htmlspecialchars((string) $risk['desc'], ENT_QUOTES, 'UTF-8') ?></p>
                    <a
                        href="<?= htmlspecialchars($form_url, ENT_QUOTES, 'UTF-8') ?>"
                        class="hero-risk__cta"
                        data-cta-form="orcamento"
                    >Solicitar orçamento grátis</a>
                </div>
            </article>
        <?php endforeach; ?>
        </div>
    </div>
</section>
