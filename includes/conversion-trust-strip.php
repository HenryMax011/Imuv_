<?php /** @var array<int, string> $conversion_trust */ ?>
<div class="conversion-trust" aria-label="Garantias Imuv">
    <div class="container conversion-trust__inner">
        <ul class="conversion-trust__list">
            <?php foreach ($conversion_trust as $item): ?>
                <li class="conversion-trust__item">
                    <span class="conversion-trust__check" aria-hidden="true">✓</span>
                    <?= htmlspecialchars($item, ENT_QUOTES, 'UTF-8') ?>
                </li>
            <?php endforeach; ?>
        </ul>
        <a
            href="<?= htmlspecialchars(form_section_url('orcamento'), ENT_QUOTES, 'UTF-8') ?>"
            class="conversion-trust__cta"
            data-cta-form="orcamento"
        >
            Pedir orçamento agora
        </a>
    </div>
</div>
