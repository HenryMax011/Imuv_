<?php /** @var array<int, array{id: string, description: string, image: string}> $client_logos */ ?>
<section id="clientes" class="section section--clients">
    <div class="container section-header">
        <h2 class="section-title section-title--accent">Nossos Clientes</h2>
        <div class="section-divider" aria-hidden="true"></div>
        <p class="section-subtitle">Empresas que confiam em nosso trabalho</p>
    </div>

    <div class="clientes-belt" aria-label="Logos de clientes">
        <div class="clientes-belt__viewport" data-clientes-carousel>
            <div class="clientes-belt__track">
                <?php foreach ($client_logos as $logo):
                    $logo_class = 'clientes-belt__logo';
                    if (!empty($logo['blend_multiply'])) {
                        $logo_class .= ' clientes-belt__logo--blend';
                    }
                ?>
                    <div class="clientes-belt__slide">
                        <img
                            src="<?= asset_url($logo['image']) ?>"
                            alt="<?= htmlspecialchars($logo['description'], ENT_QUOTES, 'UTF-8') ?>"
                            class="<?= htmlspecialchars($logo_class, ENT_QUOTES, 'UTF-8') ?>"
                            width="140"
                            height="72"
                            loading="lazy"
                            decoding="async"
                        >
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="clientes-belt__fade clientes-belt__fade--left" aria-hidden="true"></div>
        <div class="clientes-belt__fade clientes-belt__fade--right" aria-hidden="true"></div>
    </div>
</section>
