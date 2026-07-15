<?php /** @var array $stats */ ?>
<section id="stats" class="section section--stats<?= landing_section_has_bg('stats') ? ' section--photo-bg' : '' ?>">
    <?php $section_photo_id = 'stats'; require __DIR__ . '/../includes/section-photo-bg.php'; ?>
    <div class="container section--photo-bg__inner">
        <div class="section-header">
            <h2 class="section-title">Por Que Escolher a Imuv Consultoria e Inovação?</h2>
            <p class="section-subtitle">Somos referência em regularização de obras e projetos de engenharia em São Paulo. Nossa equipe técnica altamente qualificada garante soluções eficientes e conformidade total com as normas vigentes.</p>
            <p class="section-subtitle">Com processos otimizados e atendimento personalizado, transformamos a complexidade burocrática em resultados concretos para nossos clientes.</p>
        </div>
        <div class="stats-panel" data-stats>
            <div class="stats-grid">
                <?php foreach ($stats as $stat): ?>
                    <div class="stat-item">
                        <div class="stat-number" data-target="<?= (int) $stat['number'] ?>">+0</div>
                        <div class="stat-label"><?= htmlspecialchars($stat['label'], ENT_QUOTES, 'UTF-8') ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php
        $cta_title = 'Quer o Mesmo Resultado para o Seu Negócio?';
        $cta_text = 'Preencha o formulário e receba orientação gratuita sobre regularização em São Paulo.';
        $cta_button = 'Quero Orçamento Grátis';
        $cta_section = 'orcamento';
        $cta_urgency = true;
        require __DIR__ . '/../includes/whatsapp-cta.php';
        ?>
    </div>
</section>
