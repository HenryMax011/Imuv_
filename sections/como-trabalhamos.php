<?php /** @var array $info_points */ ?>
<section class="section">
    <div class="container section-header">
        <h2 class="section-title section-title--accent">Como Trabalhamos</h2>
        <p class="section-subtitle">Processo transparente e eficiente do início ao fim</p>
    </div>
    <div class="container process-grid">
        <?php foreach ($info_points as $i => $point): ?>
            <article class="process-card">
                <div class="process-number"><?= $i + 1 ?></div>
                <div>
                    <h3><?= htmlspecialchars($point['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                    <p><?= htmlspecialchars($point['description'], ENT_QUOTES, 'UTF-8') ?></p>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>
