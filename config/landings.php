<?php

declare(strict_types=1);

/**
 * Variantes da landing (URLs dedicadas) — cada uma serve o SITE COMPLETO
 * (todas as seções em includes/bootstrap.php), com hero/meta/WhatsApp próprios.
 *
 * path = segmento da URL (ex.: /alvara-de-funcionamento)
 * bg_section + bg_section_id = foto de fundo em outra seção (além do hero)
 *
 * Nova URL: copie um bloco, ajuste slug/path e rode: php tools/sync-landing-urls.php
 */
return [
    'default' => [
        'path' => '',
        'meta_title' => 'Orçamento Grátis — Regularização Empresarial em SP | Imuv',
        'meta_description' => 'Alvará, Vigilância Sanitária e Bombeiros em São Paulo. Orçamento gratuito pelo WhatsApp com especialista — resposta rápida, +2.000 clientes.',
        'bg_hero' => 'images/hero/hero-poster.jpg',
        'bg_hero_accent' => 'images/backgrounds/bg-hero-orange-blue.jpg',
        'bg_section' => '',
        'bg_section_id' => '',
        'hero' => [],
    ],
    'alvara-de-funcionamento' => [
        'path' => 'alvara-de-funcionamento',
        'meta_title' => 'Alvará de Funcionamento em São Paulo | Orçamento Grátis — Imuv',
        'meta_description' => 'Regularize o Alvará de Funcionamento da sua empresa em SP. Imuv: análise gratuita, agilidade na prefeitura e suporte pelo WhatsApp.',
        'bg_hero' => 'images/photos/photo-edificio.jpg',
        'bg_hero_accent' => 'images/backgrounds/bg-hero-orange-blue.jpg',
        'bg_section' => 'images/backgrounds/bg-section-servicos.jpg',
        'bg_section_id' => 'servicos',
        'hero' => [
            'title_dark' => 'Alvará de Funcionamento',
            'title_orange' => 'Regularizado em São Paulo',
            'paragraphs' => [
                [
                    'text' => 'Evite multas e interdição. A Imuv conduz todo o processo do Alvará junto à prefeitura — você foca no seu negócio.',
                    'highlights' => ['Evite multas e interdição', 'Alvará'],
                ],
            ],
            'bullets' => [
                'Orçamento gratuito e sem compromisso',
                'Atendimento especializado em São Paulo',
                'Agilidade junto à prefeitura',
            ],
        ],
        'whatsapp_message' => 'Olá! Vim pela página de *Alvará de Funcionamento* da Imuv e quero um orçamento gratuito. Podem me ajudar?',
        'whatsapp_orcamento' => 'Olá! Preciso regularizar o *Alvará de Funcionamento* do meu estabelecimento em São Paulo. Gostaria de um orçamento gratuito.',
    ],
    'vigilancia-sanitaria' => [
        'path' => 'vigilancia-sanitaria',
        'meta_title' => 'Vigilância Sanitária em São Paulo | Licença — Imuv',
        'meta_description' => 'Licença de Funcionamento e Vigilância Sanitária em SP. Protocolos, P.O.P. e aprovação com a Imuv. Orçamento gratuito no WhatsApp.',
        'bg_hero' => 'images/hero/hero-frame-2.jpg',
        'bg_hero_accent' => 'images/backgrounds/bg-hero-orange-blue.jpg',
        'bg_section' => 'images/backgrounds/bg-section-cta.jpg',
        'bg_section_id' => 'stats',
        'hero' => [
            'title_dark' => 'Vigilância Sanitária',
            'title_orange' => 'Licença em Dia em São Paulo',
            'paragraphs' => [
                [
                    'text' => 'Coloque seu negócio em conformidade com a Vigilância Sanitária. A Imuv cuida da documentação e do protocolo até a licença.',
                    'highlights' => ['Vigilância Sanitária', 'licença'],
                ],
            ],
            'bullets' => [
                'Orçamento gratuito e sem compromisso',
                'Protocolos e P.O.P. sob medida',
                'Acompanhamento até a licença',
            ],
        ],
        'whatsapp_message' => 'Olá! Vim pela página de *Vigilância Sanitária* da Imuv e quero falar com um especialista.',
        'whatsapp_orcamento' => 'Olá! Preciso de apoio com *Vigilância Sanitária / Licença de Funcionamento* em São Paulo. Quero um orçamento gratuito.',
    ],
];
