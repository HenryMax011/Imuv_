<?php
/** @var array $services */
$icon_paths = [
    'shield' => 'M12 2 4 5v6c0 5.55 3.84 10.74 8 12 4.16-1.26 8-6.45 8-12V5l-8-3z',
    'file-check' => 'M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6zm-1 2 5 5h-5V4zM9 13l-2 2 1.4 1.4L9 15.8l3.6-3.6L14 13.4 11.4 16 9 13z',
    'alert' => 'M1 21h22L12 2 1 21zm12-3h-2v-2h2v2zm0-4h-2v-4h2v4z',
    'leaf' => 'M17 8C8 10 5.9 16.17 3.82 21.34L5.71 22l1-2.3A6.93 6.93 0 0 0 12 20c6 0 10-6 10-12 0-1.1-.9-2-2-2z',
    'briefcase' => 'M10 2h4a2 2 0 0 1 2 2h4v2H4V4h4a2 2 0 0 1 2-2zm8 6H6v12h12V8z',
    'clipboard' => 'M19 3h-4.18C14.4 1.84 13.3 1 12 1s-2.4.84-2.82 2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2zm-7 0c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zm7 16H5V5h2v2h10V5h2v14z',
    'bug' => 'M20 8h-2.81a5.985 5.985 0 0 0-1.82-1.96L17 4.41 15.59 3l-2.17 2.17C12.96 5.06 12.49 5 12 5s-.96.06-1.42.17L8.41 3 7 4.41l1.62 1.63A5.985 5.985 0 0 0 6.81 8H4v2h2.09c-.05.33-.09.66-.09 1v1H4v2h2v1c0 .34.04.67.09 1H4v2h2.81c1.04 2.79 3.7 4.86 6.61 4.96l.39 2.96 2 .04.39-2.96c2.91-.1 5.57-2.17 6.61-4.96H20v-2h-2.09c.05-.33.09-.66.09-1v-1h2v-2h-2v-1c0-.34-.04-.67-.09-1H20V8z',
    'trash' => 'M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z',
];
?>
<section id="servicos" class="section<?= landing_section_has_bg('servicos') ? ' section--photo-bg' : '' ?>">
    <?php $section_photo_id = 'servicos'; require __DIR__ . '/../includes/section-photo-bg.php'; ?>
    <div class="container section--photo-bg__inner">
        <div class="section-header">
            <h2 class="section-title">Serviços</h2>
            <p class="section-subtitle">Atuamos de forma estratégica para regularizar sua empresa nos mais diversos órgãos competentes, garantindo segurança e tranquilidade.</p>
        </div>
        <div class="services-grid">
        <?php foreach ($services as $service): ?>
            <?php $path = $icon_paths[$service['icon']] ?? $icon_paths['shield']; ?>
            <article class="service-card">
                <div class="service-card-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="28" height="28"><path fill="currentColor" d="<?= $path ?>"/></svg>
                </div>
                <h3 class="service-card-title"><?= htmlspecialchars($service['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                <p class="service-card-text"><?= htmlspecialchars($service['description'], ENT_QUOTES, 'UTF-8') ?></p>
                <a
                    href="<?= htmlspecialchars(form_section_url('orcamento'), ENT_QUOTES, 'UTF-8') ?>"
                    class="service-card-wa"
                    data-cta-form="orcamento"
                >Solicitar orçamento →</a>
            </article>
        <?php endforeach; ?>
        </div>
        <?php
        $cta_title = 'Não Sabe por Onde Começar?';
        $cta_text = 'Preencha o formulário e conte sua situação. Indicamos o caminho certo entre Alvará, Vigilância, Bombeiros e demais licenças.';
        $cta_button = 'Quero Orçamento Grátis';
        $cta_section = 'orcamento';
        $cta_urgency = true;
        require __DIR__ . '/../includes/whatsapp-cta.php';
        ?>
    </div>
</section>
