<?php /** @var array $alvara_types */ ?>
<section class="section section--narrow">
    <div class="container section-header">
        <h2 class="section-title">Quais os <span class="text-accent">tipos de alvará</span> de funcionamento?</h2>
    </div>
    <div class="container accordion" data-accordion-group="alvaras">
        <?php foreach ($alvara_types as $i => $item): ?>
            <details class="accordion-item">
                <summary class="accordion-trigger"><?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') ?></summary>
                <div class="accordion-content">
                    <p><?= htmlspecialchars($item['description'], ENT_QUOTES, 'UTF-8') ?></p>
                </div>
            </details>
        <?php endforeach; ?>
    </div>
</section>
