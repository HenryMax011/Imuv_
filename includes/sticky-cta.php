<?php $form_url = form_section_url('orcamento'); ?>
<aside class="sticky-cta" id="sticky-cta" aria-label="Ir para o formulário de orçamento">
    <a
        href="<?= htmlspecialchars($form_url, ENT_QUOTES, 'UTF-8') ?>"
        class="sticky-cta__wa sticky-cta__wa--pulse"
        data-cta-form="orcamento"
    >
        <?php require __DIR__ . '/whatsapp-icon.php'; ?>
        <span class="sticky-cta__label">Orçamento Grátis</span>
    </a>
</aside>
