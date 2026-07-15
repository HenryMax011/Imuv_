<?php
/** @var array $importancia_positivos */
/** @var array $importancia_negativos */
$photo_docs = asset_url(BG_IMPORTANCIA);
?>
<section id="importancia" class="section section--importancia-bg" aria-label="Importância dos Alvarás de Funcionamento">
    <div class="importancia-bg" aria-hidden="true" style="--importancia-bg: url('<?= htmlspecialchars($photo_docs, ENT_QUOTES, 'UTF-8') ?>')"></div>
    <div class="container importancia-inner">
        <div class="importancia-intro">
            <h2 class="importancia-title">
                Você sabe qual a importância de ter
                <span class="text-accent">Alvarás de Funcionamento</span>
                para o seu negócio?
            </h2>
            <div class="importancia-text">
                <p class="importancia-lead">
                    A regularização do seu negócio é <strong>fundamental para atuar dentro da lei</strong> e proteger o seu patrimônio.
                    A Imuv está pronta para apoiar você na Licença de Funcionamento (Vigilância Sanitária) e no Alvará de Funcionamento — com segurança jurídica para o seu empreendimento.
                </p>
                <p>Sem esses documentos, há risco de <strong>multas e interdição</strong>, impacto à imagem da empresa e dificuldade para créditos e contratos. Com orientação especializada e agilidade, facilitamos esse caminho para você.</p>
                <p class="importancia-note">Não deixe a burocracia travar seu crescimento: entre em contato e tire suas dúvidas sobre Licença e Alvará em um fluxo objetivo com a nossa equipe.</p>
            </div>
        </div>

        <p class="importancia-tagline">Veja abaixo os prós e os contras de manter as licenças em dia para o seu negócio:</p>

        <div class="pros-cons pros-cons--desktop" role="region" aria-label="Prós e contras sobre licenciamento">
            <article class="pros-card">
                <h3>Pontos Positivos</h3>
                <ul>
                    <?php foreach ($importancia_positivos as $text): ?>
                        <li><span class="icon-plus" aria-hidden="true">✓</span><?= htmlspecialchars($text, ENT_QUOTES, 'UTF-8') ?></li>
                    <?php endforeach; ?>
                </ul>
            </article>
            <article class="cons-card">
                <h3>Pontos Negativos</h3>
                <ul>
                    <?php foreach ($importancia_negativos as $text): ?>
                        <li><span class="icon-minus" aria-hidden="true">✕</span><?= htmlspecialchars($text, ENT_QUOTES, 'UTF-8') ?></li>
                    <?php endforeach; ?>
                </ul>
            </article>
        </div>

        <div class="pros-cons pros-cons--mobile" data-pros-cons>
            <div class="pros-cons-panels">
                <article class="pros-card pros-cons-panel is-active" data-panel="0">
                    <h3>Pontos Positivos</h3>
                    <ul>
                        <?php foreach ($importancia_positivos as $text): ?>
                            <li><span class="icon-plus" aria-hidden="true">✓</span><?= htmlspecialchars($text, ENT_QUOTES, 'UTF-8') ?></li>
                        <?php endforeach; ?>
                    </ul>
                </article>
                <article class="cons-card pros-cons-panel" data-panel="1" hidden>
                    <h3>Pontos Negativos</h3>
                    <ul>
                        <?php foreach ($importancia_negativos as $text): ?>
                            <li><span class="icon-minus" aria-hidden="true">✕</span><?= htmlspecialchars($text, ENT_QUOTES, 'UTF-8') ?></li>
                        <?php endforeach; ?>
                    </ul>
                </article>
            </div>
            <div class="pros-cons-dots" role="tablist" aria-label="Escolha prós ou contras">
                <button type="button" class="is-active" role="tab" aria-selected="true" data-pros-tab="0" aria-label="Mostrar pontos positivos"></button>
                <button type="button" role="tab" aria-selected="false" data-pros-tab="1" aria-label="Mostrar pontos negativos"></button>
            </div>
        </div>

        <?php
        $cta_title = 'Evite Multas e Interdição — Regularize Agora';
        $cta_text = 'Preencha o formulário e receba diagnóstico inicial gratuito para Licença e Alvará.';
        $cta_button = 'Consultar Especialista';
        $cta_section = 'orcamento';
        require __DIR__ . '/../includes/whatsapp-cta.php';
        ?>
    </div>
</section>
