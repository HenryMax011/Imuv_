<section id="contato" class="section section--cta-final section--contato" style="--bg-contact-highlight: <?= htmlspecialchars(BG_CONTACT_SECTION, ENT_QUOTES, 'UTF-8') ?>">
    <div class="container cta-final-grid">
        <div class="cta-final-copy">
            <span class="badge badge--orange">Última chance de agir hoje</span>
            <h2 class="section-title">Regularize agora — antes da multa ou da interdição</h2>
            <p class="section-subtitle cta-final-text">
                Mais de 2.000 empresas já confiaram na Imuv. Preencha o formulário ao lado ou fale pelo WhatsApp — orientação gratuita no horário comercial.
            </p>
            <ul class="cta-final-list">
                <li>Orçamento 100% gratuito — sem compromisso</li>
                <li>Atendimento humano no WhatsApp</li>
                <li>Alvará, Vigilância e Bombeiros em um só lugar</li>
            </ul>
            <?php if (defined('CTA_URGENCY')): ?>
                <p class="cta-final-urgency"><?= htmlspecialchars(CTA_URGENCY, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
        </div>
        <div class="cta-final-form">
            <?php
            $form_id = 'lead-form-final';
            $form_compact = false;
            $lead_redirect = 'thankyou';
            $form_title = 'Garanta seu orçamento agora';
            $form_subtitle = 'Vagas limitadas para análise gratuita esta semana';
            require __DIR__ . '/../includes/lead-form.php';
            ?>
        </div>
    </div>
</section>
