<?php
/**
 * Formulário de leads — POST /api/leads (nome + telefone)
 *
 * @var string $form_id
 * @var bool $form_compact
 * @var string $form_title
 * @var string $form_subtitle
 * @var string $lead_redirect thankyou|whatsapp — destino após envio com sucesso
 */
$form_id = $form_id ?? 'lead-form';
$form_compact = !empty($form_compact);
$lead_redirect = $lead_redirect ?? 'thankyou';
if (!in_array($lead_redirect, ['thankyou', 'whatsapp'], true)) {
    $lead_redirect = 'thankyou';
}
$form_title = $form_title ?? 'Solicite seu orçamento gratuito';
$form_subtitle = $form_subtitle ?? 'Preencha em menos de 1 minuto. Resposta rápida da nossa equipe.';
$card_class = $form_compact ? 'lead-card lead-card--compact' : 'lead-card';
?>
<article class="<?= htmlspecialchars($card_class, ENT_QUOTES, 'UTF-8') ?>">
    <?php if (!$form_compact): ?>
        <span class="lead-card__badge">Orçamento grátis</span>
        <?php if ($form_title !== ''): ?>
            <h2 class="lead-card__title"><?= htmlspecialchars($form_title, ENT_QUOTES, 'UTF-8') ?></h2>
        <?php endif; ?>
        <?php if ($form_subtitle !== ''): ?>
            <p class="lead-card__subtitle"><?= htmlspecialchars($form_subtitle, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
    <?php endif; ?>

    <div class="lead-card__body">
        <form
            id="<?= htmlspecialchars($form_id, ENT_QUOTES, 'UTF-8') ?>"
            class="lead-form lead-form--minimal"
            data-lead-form
            data-lead-redirect="<?= htmlspecialchars($lead_redirect, ENT_QUOTES, 'UTF-8') ?>"
            novalidate
        >
            <div class="form-field">
                <label for="<?= htmlspecialchars($form_id, ENT_QUOTES, 'UTF-8') ?>-name">Nome completo <span class="req" aria-hidden="true">*</span></label>
                <input
                    type="text"
                    id="<?= htmlspecialchars($form_id, ENT_QUOTES, 'UTF-8') ?>-name"
                    name="name"
                    autocomplete="name"
                    required
                    minlength="3"
                    maxlength="120"
                    placeholder="Seu nome"
                >
            </div>

            <div class="form-field">
                <label for="<?= htmlspecialchars($form_id, ENT_QUOTES, 'UTF-8') ?>-phone">Telefone / WhatsApp <span class="req" aria-hidden="true">*</span></label>
                <input
                    type="tel"
                    id="<?= htmlspecialchars($form_id, ENT_QUOTES, 'UTF-8') ?>-phone"
                    name="phone"
                    autocomplete="tel"
                    inputmode="tel"
                    required
                    maxlength="19"
                    placeholder="+55 (11) 99999-9999"
                >
            </div>

            <p class="form-privacy">
                Ao enviar, você concorda em ser contatado pela Imuv sobre sua solicitação.
                <?php if (PRIVACY_URL !== '#'): ?>
                    <a href="<?= htmlspecialchars(PRIVACY_URL, ENT_QUOTES, 'UTF-8') ?>">Política de privacidade</a>.
                <?php endif; ?>
            </p>

            <button type="submit" class="btn-submit">ENVIAR</button>
            <p class="form-message" role="status" aria-live="polite" data-form-message></p>
        </form>
    </div>

    <?php if ($form_compact): ?>
        <div class="lead-card__footer">
            <p class="lead-card__social">+2.000 clientes atendidos em São Paulo</p>
            <div class="lead-card__footer-actions">
                <a href="#avaliacoes" class="btn btn-footer-light">Ver avaliações</a>
                <a href="<?= htmlspecialchars(landing_form_page_url(), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-footer-light" data-cta-form="orcamento">Formulário completo</a>
            </div>
        </div>
    <?php endif; ?>
</article>
