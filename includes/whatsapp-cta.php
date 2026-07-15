<?php
/**
 * Faixa de CTA — leva ao formulário.
 * @var string $cta_title
 * @var string|null $cta_text
 * @var string|null $cta_button
 * @var string|null $cta_section orcamento|contato
 * @var bool|null $cta_urgency
 */
$cta_title = $cta_title ?? 'Pronto para dar o próximo passo?';
$cta_text = $cta_text ?? 'Preencha o formulário e receba um orçamento gratuito em poucos minutos.';
$cta_button = $cta_button ?? 'Solicitar orçamento grátis';
$cta_section = $cta_section ?? 'orcamento';
$cta_urgency = $cta_urgency ?? false;
$cta_url = form_section_url($cta_section);
?>
<div class="wa-cta-bar wa-cta-bar--convert">
    <div class="wa-cta-bar__copy">
        <h3 class="wa-cta-bar__title"><?= htmlspecialchars($cta_title, ENT_QUOTES, 'UTF-8') ?></h3>
        <p class="wa-cta-bar__text"><?= htmlspecialchars($cta_text, ENT_QUOTES, 'UTF-8') ?></p>
        <?php if ($cta_urgency && defined('CTA_URGENCY')): ?>
            <p class="wa-cta-bar__urgency"><?= htmlspecialchars(CTA_URGENCY, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
    </div>
    <a
        href="<?= htmlspecialchars($cta_url, ENT_QUOTES, 'UTF-8') ?>"
        class="btn btn-whatsapp wa-cta-bar__btn btn-whatsapp--pulse"
        data-cta-form="<?= htmlspecialchars($cta_section, ENT_QUOTES, 'UTF-8') ?>"
    >
        <?php require __DIR__ . '/whatsapp-icon.php'; ?>
        <?= htmlspecialchars($cta_button, ENT_QUOTES, 'UTF-8') ?>
    </a>
</div>
