<?php /** @var array $hero_features */ ?>
<section class="hero-features" aria-label="Diferenciais">
    <div class="container">
        <div class="hero-features__bar">
            <?php foreach ($hero_features as $i => $item): ?>
                <article class="hero-feature">
                    <div class="hero-feature__icon" aria-hidden="true"><?= $i + 1 ?></div>
                    <h3 class="hero-feature__title"><?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                    <p class="hero-feature__text"><?= htmlspecialchars($item['text'], ENT_QUOTES, 'UTF-8') ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
