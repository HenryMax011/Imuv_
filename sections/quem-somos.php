<?php
/** @var array $mission_cards */
$form_url = form_section_url('orcamento');
$photo_equipe = asset_url('images/photos/photo-equipe.jpg');
?>
<section id="quem-somos" class="section section--with-visual">
    <div class="container quem-somos-grid">
        <div class="quem-somos-visual">
            <figure class="photo-frame photo-frame--tall">
                <img
                    src="<?= htmlspecialchars($photo_equipe, ENT_QUOTES, 'UTF-8') ?>"
                    alt="Equipe técnica da Imuv em reunião de consultoria"
                    width="800"
                    height="1000"
                    loading="lazy"
                    decoding="async"
                >
                <figcaption class="photo-caption">Mais de 10 anos de experiência no mercado paulista</figcaption>
            </figure>
        </div>
        <div class="quem-somos-copy">
            <span class="badge">Nossa História</span>
            <h2 class="section-title">Quem Somos</h2>
            <div class="prose">
                <p>A Imuv Consultoria e Inovação é uma empresa especializada em regularização de obras e projetos de engenharia civil, atuando há mais de 10 anos no mercado paulista.</p>
                <p>Nossa missão é simplificar processos complexos e garantir que sua obra esteja em total conformidade com a legislação vigente, proporcionando segurança jurídica e valorização do seu patrimônio.</p>
                <p>Com uma equipe técnica altamente qualificada e processos otimizados, oferecemos soluções personalizadas que atendem às necessidades específicas de cada cliente, sempre com foco na excelência e transparência.</p>
            </div>
            <div class="quem-somos-actions">
                <a href="<?= htmlspecialchars($form_url, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-whatsapp" data-cta-form="orcamento">
                    <?php require __DIR__ . '/../includes/whatsapp-icon.php'; ?>
                    Solicitar orçamento grátis
                </a>
                <a href="#servicos" class="btn btn-outline">Ver Todos os Serviços</a>
            </div>
        </div>
        <div class="mission-grid mission-grid--full">
            <?php foreach ($mission_cards as $card): ?>
                <article class="mission-card">
                    <div class="mission-card-id"><?= htmlspecialchars($card['id'], ENT_QUOTES, 'UTF-8') ?></div>
                    <div>
                        <h3><?= htmlspecialchars($card['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                        <p><?= htmlspecialchars($card['description'], ENT_QUOTES, 'UTF-8') ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
