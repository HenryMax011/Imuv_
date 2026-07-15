<?php
$form_url = form_section_url('orcamento');
$social = array_filter([
    ['url' => FACEBOOK_URL, 'label' => 'Facebook'],
    ['url' => INSTAGRAM_URL, 'label' => 'Instagram'],
    ['url' => LINKEDIN_URL, 'label' => 'LinkedIn'],
], static fn ($s) => $s['url'] !== '');
?>
<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <strong class="footer-brand"><?= htmlspecialchars(SITE_NAME, ENT_QUOTES, 'UTF-8') ?></strong>
            <p class="footer-text">
                Soluções completas em engenharia civil e regularização de obras. Excelência e compromisso em cada projeto.
            </p>
            <?php if ($social !== []): ?>
                <nav class="social-links" aria-label="Redes sociais">
                    <?php foreach ($social as $item): ?>
                        <a href="<?= htmlspecialchars($item['url'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noreferrer" aria-label="<?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8') ?>">
                            <?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8') ?>
                        </a>
                    <?php endforeach; ?>
                </nav>
            <?php endif; ?>
        </div>

        <div>
            <strong class="footer-heading">Links rápidos</strong>
            <ul class="footer-links">
                <li><a href="#servicos">Serviços</a></li>
                <li><a href="#importancia">Importância dos Alvarás</a></li>
                <li><a href="#clientes">Clientes</a></li>
                <li><a href="#quem-somos">Quem Somos</a></li>
                <li><a href="#faq">Perguntas Frequentes</a></li>
                <li><a href="<?= htmlspecialchars($form_url, ENT_QUOTES, 'UTF-8') ?>">Formulário — Orçamento</a></li>
            </ul>
        </div>

        <div>
            <strong class="footer-heading">Serviços</strong>
            <ul class="footer-links footer-links--muted">
                <li>Regularização de Obras</li>
                <li>Projetos Estruturais</li>
                <li>Laudos Técnicos</li>
                <li>Consultoria</li>
            </ul>
        </div>

        <div>
            <strong class="footer-heading">Contato</strong>
            <ul class="footer-contact">
                <li>
                    <span class="footer-icon" aria-hidden="true">📞</span>
                    <a href="<?= htmlspecialchars($form_url, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars(CONTACT_PHONE_DISPLAY, ENT_QUOTES, 'UTF-8') ?></a>
                </li>
                <li>
                    <span class="footer-icon" aria-hidden="true">✉</span>
                    <a href="mailto:<?= htmlspecialchars(CONTACT_EMAIL, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars(CONTACT_EMAIL, ENT_QUOTES, 'UTF-8') ?></a>
                </li>
                <li>
                    <span class="footer-icon" aria-hidden="true">📍</span>
                    <?= htmlspecialchars(CONTACT_CITY, ENT_QUOTES, 'UTF-8') ?>
                </li>
            </ul>
        </div>
    </div>

    <div class="container footer-bottom">
        <p>© <?= date('Y') ?> <?= htmlspecialchars(SITE_NAME, ENT_QUOTES, 'UTF-8') ?>. Todos os direitos reservados.</p>
        <div class="footer-legal">
            <a href="<?= htmlspecialchars(PRIVACY_URL, ENT_QUOTES, 'UTF-8') ?>">Política de Privacidade</a>
            <a href="<?= htmlspecialchars(TERMS_URL, ENT_QUOTES, 'UTF-8') ?>">Termos de Serviço</a>
        </div>
    </div>
</footer>

<?php require __DIR__ . '/sticky-cta.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/embla-carousel@8.6.0/embla-carousel.umd.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/embla-carousel-auto-scroll@8.6.0/embla-carousel-auto-scroll.umd.js" defer></script>
<script src="<?= asset_v('js/clientes-carousel.js') ?>" defer></script>
<script src="<?= asset_v('js/leads.js') ?>" defer></script>
<script src="<?= asset_v('js/whatsapp.js') ?>" defer></script>
<script src="<?= asset_v('js/main.js') ?>" defer></script>
</body>
</html>
