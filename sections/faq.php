<?php /** @var array $faqs */ ?>
<section id="faq" class="section section--narrow">
    <div class="container section-header">
        <h2 class="section-title"><span class="text-accent">Perguntas Frequentes</span></h2>
        <p class="section-subtitle">Tire suas dúvidas sobre regularização de obras e nossos serviços</p>
    </div>
    <div class="container accordion" data-accordion-group="faq">
        <?php foreach ($faqs as $faq): ?>
            <details class="accordion-item">
                <summary class="accordion-trigger"><?= htmlspecialchars($faq['question'], ENT_QUOTES, 'UTF-8') ?></summary>
                <div class="accordion-content">
                    <p><?= htmlspecialchars($faq['answer'], ENT_QUOTES, 'UTF-8') ?></p>
                </div>
            </details>
        <?php endforeach; ?>
    </div>
    <div class="container">
        <?php
        $cta_title = 'Ainda com Dúvidas?';
        $cta_text = 'Preencha o formulário com sua dúvida. Respondemos com clareza e, se fizer sentido, já agendamos sua análise gratuita.';
        $cta_button = 'Falar com Especialista Agora';
        $cta_section = 'orcamento';
        $cta_urgency = true;
        require __DIR__ . '/../includes/whatsapp-cta.php';
        ?>
    </div>
</section>
