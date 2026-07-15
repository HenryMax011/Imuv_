<?php /** @var array $benefits */ ?>
<section class="section">
    <div class="container section-header">
        <h2 class="section-title">Chega de Transtorno com Sua Obra!</h2>
        <p class="section-subtitle">Deixe a burocracia com quem entende. Cuidamos de todo o processo de regularização para você ter tranquilidade e segurança jurídica.</p>
    </div>
    <div class="container benefits-grid">
        <?php foreach ($benefits as $benefit): ?>
            <div class="benefit-card">
                <span class="benefit-check" aria-hidden="true">✓</span>
                <span><?= htmlspecialchars($benefit, ENT_QUOTES, 'UTF-8') ?></span>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="container">
        <?php
        $cta_title = 'Pronto para Regularizar sem Dor de Cabeça?';
        $cta_text = 'Preencha o formulário e receba um plano claro para licenças e alvarás — orçamento gratuito.';
        $cta_button = 'Quero Regularizar Agora';
        $cta_section = 'orcamento';
        require __DIR__ . '/../includes/whatsapp-cta.php';
        ?>
    </div>
</section>
