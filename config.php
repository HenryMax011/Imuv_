<?php
/**
 * Configuração central da landing Imuv (PHP).
 * Ajuste URLs e contatos conforme o ambiente (Hostinger, local, etc.).
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/landings-registry.php';

define('SITE_NAME', 'Imuv Consultoria e Inovação');
define('SITE_TAGLINE', 'Regularização empresarial com segurança e agilidade');
define('SITE_LOGO', 'images/logos/logo.png');

/** Google Tag Manager — mesmo ID no script e no noscript */
define('GTM_ID', 'GTM-TQZKDLH3');

/** Google Ads — tag global (todas as páginas) e conversão (páginas obrigado) */
define('GOOGLE_ADS_ID', 'AW-18125571998');
define('GOOGLE_ADS_CONVERSION_OBRIGADO', 'AW-18125571998/Zc_sCLqmq7QcEJ6P-cJD');

/** Redirecionar automaticamente ao WhatsApp após enviar o formulário (página obrigado) */
define('OBRIGADO_AUTO_REDIRECT_WHATSAPP', true);
define('OBRIGADO_REDIRECT_DELAY_MS', 5000);

define('META_TITLE', 'Orçamento Grátis — Regularização Empresarial em SP | Imuv');
define('META_DESCRIPTION', 'Alvará, Vigilância Sanitária e Bombeiros em São Paulo. Orçamento gratuito pelo WhatsApp com especialista — resposta rápida, +2.000 clientes.');
define('THEME_COLOR', '#0d3a6e');

/**
 * API de leads. Vazio = mesmo host (/api/leads → api/leads.php via .htaccess).
 * Configure api/.env com RD_WEBHOOK_URL (Pluga → RD Station).
 */
define('LEADS_API_URL', '');
define('LEAD_BRAND', 'IMUV');

define('WHATSAPP_PHONE', '5511988707977');
define('WHATSAPP_MESSAGE', 'Olá! Estou no site da Imuv e gostaria de falar com um especialista.');
define('HERO_CLOSING', 'Atendimento humano — resposta rápida após o envio.');
define('WHATSAPP_MESSAGE_ORCAMENTO', 'Olá! Vim pelo site da Imuv e quero um *orçamento gratuito* para regularizar meu negócio em São Paulo. Podem me orientar sobre os próximos passos?');
define('CTA_URGENCY', 'Vagas limitadas para análise gratuita esta semana');
define('CONTACT_PHONE_DISPLAY', '(11) 98870-7977');
define('CONTACT_EMAIL', 'contato@imuvengenharia.com.br');
define('CONTACT_CITY', 'São Paulo, SP');

define('PRIVACY_URL', '#');
define('TERMS_URL', '#');
define('FACEBOOK_URL', '');
define('INSTAGRAM_URL', '');
define('LINKEDIN_URL', '');

define('BASE_PATH', imuv_base_path());
define('ASSETS_URL', (BASE_PATH === '' ? '' : BASE_PATH) . '/assets');

/**
 * Raiz web dos assets (suporta landing em subpastas).
 */
function imuv_base_path(): string
{
    $dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
    if ($dir === '/' || $dir === '') {
        return '';
    }

    foreach (imuv_landing_paths() as $folder) {
        if ($dir === $folder || str_starts_with($dir, $folder . '/')) {
            return '';
        }
    }

    if ($dir === '/pagina-de-obrigado' || str_contains($dir, '/pagina-de-obrigado/')) {
        return '';
    }

    return $dir;
}

/** Hero: fotos exclusivas do topo (header e hero não usam o fundo global) */
define('BG_HERO', 'images/hero/hero-poster.jpg');
define('BG_HERO_ACCENT', 'images/backgrounds/bg-hero-orange-blue.jpg');

/**
 * Fundo único de todas as demais seções.
 * Deixe vazio para usar apenas a cor --bg-page (#e8eef6).
 * Para imagem: ex. 'images/backgrounds/bg-section-servicos.jpg'
 */
define('BG_SITE', '');

/** Foto de fundo — seção Importância dos Alvarás */
define('BG_IMPORTANCIA', 'images/photos/photo-documentos.jpg');

/** Fundo em destaque — seção Contato (CTA final) */
define('BG_CONTACT_SECTION', '#c8daf0');

$hero = [
    'title_dark' => '',
    'title_orange' => 'Regularize sua empresa agora mesmo!',
    'paragraphs' => [
        [
            'text' => 'Evite multas, interdição e perda de contratos. A Imuv cuida de Alvará, Vigilância Sanitária, Bombeiros e documentação — você foca no seu negócio.',
            'highlights' => [
                'Evite multas, interdição',
                'Alvará, Vigilância Sanitária, Bombeiros',
            ],
        ],
    ],
    'bullets' => [
        'Orçamento gratuito e sem compromisso',
        'Atendimento especializado em São Paulo',
        'Agilidade nos processos com órgãos competentes',
    ],
];

/** Assuntos rápidos no WhatsApp (mensagem pré-preenchida por tópico) */
$wa_topics = [
    [
        'id' => 'alvara',
        'short' => 'Alvará',
        'icon' => '📋',
        'message' => 'Olá! Vim pelo site da Imuv e preciso de ajuda com *Alvará de Funcionamento*. Gostaria de um orçamento gratuito.',
    ],
    [
        'id' => 'vigilancia',
        'short' => 'Vigilância',
        'icon' => '🛡️',
        'message' => 'Olá! Vim pelo site da Imuv e preciso de orientação sobre *Vigilância Sanitária / Licença de Funcionamento*. Podem me atender?',
    ],
    [
        'id' => 'pacote',
        'short' => 'Pacote Completo',
        'icon' => '⭐',
        'featured' => true,
        'message' => 'Olá! Vim pelo site da Imuv e quero um *pacote personalizado* de regularização (Alvará, Vigilância, Bombeiros etc.). Orçamento gratuito, por favor.',
    ],
];

$hero_features = [
    ['title' => 'Segurança Jurídica', 'text' => 'Conformidade com órgãos e legislação vigente.'],
    ['title' => 'Agilidade', 'text' => 'Processos otimizados para aprovação mais rápida.'],
    ['title' => 'São Paulo', 'text' => 'Atuação na capital e região metropolitana.'],
    ['title' => 'Suporte Completo', 'text' => 'Acompanhamento do início até a licença.'],
];

/**
 * Logos — carrossel “Nossos Clientes” (assets/clientes/{slug}.png).
 * Ordem fixa; só entram slugs listados (evita fotos soltas na pasta).
 */
$client_logo_labels = [
    'bom-prato' => 'Bom Prato',
    'burger-king' => 'Burger King',
    'casa-do-pao-de-queijo' => 'Casa do Pão de Queijo',
    'extra' => 'Extra',
    'flash-power' => 'Flash Power',
    'fototica' => 'Fotótica',
    'frans-cafe' => "Fran's Café",
    'itau' => 'Itaú',
    'kopenhagen' => 'Kopenhagen',
    'lopes' => 'Lopes',
    'shell-select' => 'Shell Select',
    'viena' => 'Viena',
];

/** Arquivos ignorados (ex.: foto de fachada, não logo) */
$client_logo_skip = ['lombroso'];

$client_logos = [];
$clientes_assets_dir = __DIR__ . '/assets/clientes';
if (is_dir($clientes_assets_dir)) {
    foreach (array_keys($client_logo_labels) as $slug) {
        if (in_array($slug, $client_logo_skip, true)) {
            continue;
        }
        $found = null;
        foreach (['png', 'webp', 'jpg', 'jpeg', 'svg'] as $ext) {
            $file = $clientes_assets_dir . '/' . $slug . '.' . $ext;
            if (is_file($file)) {
                $found = $file;
                break;
            }
        }
        if ($found === null) {
            continue;
        }
        $client_logos[] = [
            'id' => $slug,
            'description' => $client_logo_labels[$slug],
            'image' => 'clientes/' . basename($found),
            'blend_multiply' => $slug === 'flash-power',
        ];
    }
}

$nav_items = [
    ['name' => 'Orçamento', 'hash' => 'orcamento'],
    ['name' => 'Serviços', 'hash' => 'servicos'],
    ['name' => 'Importância', 'hash' => 'importancia'],
    ['name' => 'Clientes', 'hash' => 'clientes'],
    ['name' => 'Quem Somos', 'hash' => 'quem-somos'],
    ['name' => 'Contato', 'hash' => 'contato'],
    ['name' => 'FAQ', 'hash' => 'faq'],
];

$services = [
    [
        'icon' => 'shield',
        'title' => 'Vigilância Sanitária',
        'description' => 'Protocolos e Planos Estratégicos com o objetivo de colocar o seu negócio em pleno funcionamento. Obtenha a Licença de Funcionamento em Vigilância Sanitária.',
    ],
    [
        'icon' => 'file-check',
        'title' => 'Alvará de Funcionamento',
        'description' => 'Necessário para todos os estabelecimentos que trabalham com prestação de serviços. A exigência se estende a bares, empresas, lojas e outros.',
    ],
    [
        'icon' => 'alert',
        'title' => 'Corpo de Bombeiros',
        'description' => 'Alvará de Prevenção e Proteção contra Incêndios (APPCI) — expedido pelo Corpo de Bombeiros.',
    ],
    [
        'icon' => 'leaf',
        'title' => 'CETESB — Companhia Ambiental do Estado de SP',
        'description' => 'Todas as indústrias localizadas dentro do estado de São Paulo necessitam das Licenças de Instalação e de Operação expedidas pela CETESB ou da Secretaria do Verde e Meio Ambiente.',
    ],
    [
        'icon' => 'briefcase',
        'title' => 'PPRA (NR-9)',
        'description' => 'Programa de Prevenção de Riscos Ambientais conforme normas de segurança do trabalho aplicáveis ao seu estabelecimento.',
    ],
    [
        'icon' => 'clipboard',
        'title' => 'Procedimento Operacional Padrão (P.O.P.)',
        'description' => 'O P.O.P tem o objetivo de padronizar e minimizar a ocorrência de desvios na execução de tarefas fundamentais para o funcionamento correto do processo.',
    ],
    [
        'icon' => 'bug',
        'title' => 'Dedetização',
        'description' => 'Serviços de dedetização para controle eficaz de pragas como baratas, ratos e outros insetos, com desinsetização e desratização.',
    ],
    [
        'icon' => 'trash',
        'title' => 'Plano de Gerenciamento de Resíduos de Saúde (PGRSS)',
        'description' => 'Documento que aponta e descreve as ações relativas ao manejo de RSS (Resíduos de Serviços de Saúde).',
    ],
];

$importancia_positivos = [
    'Regularização e conformidade legal',
    'Segurança para o empreendimento',
    'Facilitação de créditos, parcerias e contratos',
    'Acesso a benefícios e incentivos por parte do governo',
];

$importancia_negativos = [
    'Riscos de multas e interdição',
    'Danos à reputação e comprometimento da imagem da empresa',
    'Dificuldades em conseguir crédito e financiamentos',
    'Perda de oportunidades',
];

$stats = [
    ['number' => 800, 'label' => 'Obras regularizadas'],
    ['number' => 2000, 'label' => 'Clientes atendidos'],
    ['number' => 5300, 'label' => 'Projetos aprovados'],
    ['number' => 1200, 'label' => 'Laudos emitidos'],
];

$mission_cards = [
    ['id' => '01', 'title' => 'Nossa Missão Real', 'description' => 'Simplificar processos complexos e garantir que sua obra esteja em total conformidade com a legislação vigente, proporcionando segurança jurídica.'],
    ['id' => '02', 'title' => 'Planejamento de Elite', 'description' => 'Desenvolvemos estratégias precisas para cada projeto, antecipando desafios e otimizando recursos para entregar resultados excepcionais.'],
    ['id' => '03', 'title' => 'Gestão Ativa e Otimização', 'description' => 'Acompanhamento rigoroso de todas as etapas, garantindo eficiência, cumprimento de prazos e máxima qualidade na execução.'],
    ['id' => '04', 'title' => 'Transparência Radical', 'description' => 'Comunicação clara e constante. Você tem visibilidade total sobre o andamento do seu projeto, sem surpresas ou custos ocultos.'],
];

$benefits = [
    'Equipe técnica altamente qualificada e experiente',
    'Atendimento personalizado e consultoria especializada',
    'Agilidade na aprovação de projetos e documentação',
    'Conformidade total com normas técnicas e legislação',
    'Suporte completo em todas as etapas do processo',
    'Preços competitivos e prazos cumpridos',
];

$info_points = [
    ['title' => 'Regularização Completa', 'description' => 'Cuidamos de toda a documentação necessária para regularizar sua obra, desde o projeto inicial até a obtenção do habite-se.'],
    ['title' => 'Expertise Comprovada', 'description' => 'Nossa equipe possui vasta experiência em projetos de diferentes portes e complexidades, garantindo soluções eficientes.'],
    ['title' => 'Acompanhamento Total', 'description' => 'Mantemos você informado em cada etapa do processo, com transparência e comunicação constante.'],
    ['title' => 'Conformidade Garantida', 'description' => 'Todos os nossos projetos seguem rigorosamente as normas técnicas da ABNT e a legislação municipal vigente.'],
];

$alvara_types = [
    ['title' => 'Auto de Licença de Funcionamento (ALF)', 'description' => 'Documento que autoriza o funcionamento regular do estabelecimento, emitido após a análise das exigências legais e urbanísticas aplicáveis ao imóvel e à atividade.'],
    ['title' => 'Auto de Licença de Funcionamento Condicionado (ALF-C)', 'description' => 'Permite o funcionamento mediante condições específicas e prazos de adequação definidos pelo órgão competente, até a regularização completa.'],
    ['title' => 'Alvará de Autorização para Eventos Públicos e Temporários', 'description' => 'Autorização para realização de eventos com período determinado, considerando capacidade de público, segurança, acessibilidade e regras municipais.'],
    ['title' => 'Alvará para Atividades Especiais', 'description' => 'Licença voltada para atividades com requisitos técnicos adicionais, como operações com maior risco, impacto ambiental ou normas sanitárias específicas.'],
];

$faqs = [
    ['question' => 'Quanto tempo leva para regularizar uma obra?', 'answer' => 'O prazo varia conforme a complexidade do projeto e o município, mas em média leva de 3 a 6 meses. Nossa equipe trabalha para agilizar ao máximo o processo, mantendo você informado em cada etapa.'],
    ['question' => 'Quais documentos são necessários para iniciar a regularização?', 'answer' => 'Geralmente são necessários: matrícula do imóvel, documentos pessoais do proprietário, plantas da construção (se houver), e fotos atuais da obra. Nossa equipe faz uma análise inicial e orienta sobre toda a documentação específica para seu caso.'],
    ['question' => 'Vocês atendem em quais regiões?', 'answer' => 'Atendemos em toda a região metropolitana de São Paulo e interior do estado. Para outras localidades, consulte nossa equipe para verificar disponibilidade.'],
    ['question' => 'É possível regularizar uma obra antiga?', 'answer' => 'Sim! Regularizamos obras de qualquer época. Fazemos uma análise técnica completa e desenvolvemos a estratégia mais adequada para cada situação, considerando as normas vigentes na época da construção.'],
    ['question' => 'Qual o custo médio de uma regularização?', 'answer' => 'O investimento varia conforme o tamanho da obra, complexidade do projeto e município. Oferecemos orçamento gratuito após análise inicial. Entre em contato para uma avaliação personalizada.'],
    ['question' => 'Vocês oferecem garantia dos serviços?', 'answer' => 'Sim, todos os nossos projetos e laudos possuem garantia técnica. Além disso, acompanhamos o processo até a aprovação final junto aos órgãos competentes.'],
    ['question' => 'Como funciona o processo de aprovação na prefeitura?', 'answer' => 'Após elaborar o projeto, protocolamos junto à prefeitura e acompanhamos toda a análise. Respondemos eventuais exigências técnicas e garantimos que tudo esteja conforme as normas municipais até a aprovação final.'],
    ['question' => 'Posso vender meu imóvel sem regularização?', 'answer' => 'Tecnicamente sim, mas a falta de regularização pode desvalorizar significativamente o imóvel e gerar problemas jurídicos futuros. A regularização valoriza o patrimônio e garante segurança jurídica na transação.'],
];

/**
 * @return string URL wa.me com mensagem opcional
 */
function whatsapp_url(?string $message = null): string
{
    $phone = preg_replace('/\D/', '', WHATSAPP_PHONE) ?? '';
    $text = rawurlencode(trim($message ?? landing_whatsapp_message()));
    $base = 'https://wa.me/' . $phone;
    return $text !== '' ? $base . '?text=' . $text : $base;
}

/**
 * Link wa.me com mensagem do assunto escolhido no painel.
 */
function whatsapp_url_topic(string $topicId): string
{
    global $wa_topics;
    foreach ($wa_topics as $topic) {
        if (($topic['id'] ?? '') === $topicId && !empty($topic['message'])) {
            return whatsapp_url((string) $topic['message']);
        }
    }
    return whatsapp_url(landing_whatsapp_orcamento());
}

function whatsapp_url_service(string $serviceTitle): string
{
    $msg = 'Olá! Vim pelo site da Imuv e quero um *orçamento gratuito* para: ' . $serviceTitle . '. Podem me ajudar?';
    return whatsapp_url($msg);
}

function whatsapp_url_risk(string $riskTitle): string
{
    $msg = 'Olá! Vim pelo site da Imuv e tenho dúvida sobre *' . $riskTitle . '*. Podem me orientar?';
    return whatsapp_url($msg);
}

/** Cards de risco no hero (mobile: margem nas laterais) */
$hero_risks = [
    [
        'title' => 'Atrasos e multas',
        'desc' => 'Falta de alvará pode gerar atrasos e multas frequentes.',
        'icon' => 'calendar',
    ],
    [
        'title' => 'Interdição',
        'desc' => 'Exigências rigorosas podem levar à interdição do seu negócio.',
        'icon' => 'alert',
    ],
    [
        'title' => 'Bloqueios e problemas',
        'desc' => 'Problemas com órgãos fiscais podem bloquear suas atividades.',
        'icon' => 'lock',
    ],
];

/** Itens da faixa de confiança abaixo do hero */
$conversion_trust = [
    'Orçamento 100% gratuito',
    '+2.000 clientes em São Paulo',
    'Resposta no horário comercial',
    'Especialistas em licenças e alvarás',
];

/**
 * Parágrafo do hero com trechos em destaque (negrito + azul).
 *
 * @param array{text: string, highlights?: array<int, string>}|string $paragraph
 */
/** Trechos em destaque no parágrafo do hero (azul + negrito) */
$hero_default_highlights = [
    'Evite multas, interdição',
    'Alvará, Vigilância Sanitária, Bombeiros',
];

function format_hero_paragraph(array|string $paragraph): string
{
    global $hero_default_highlights;

    if (is_string($paragraph)) {
        $paragraph = [
            'text' => $paragraph,
            'highlights' => $hero_default_highlights,
        ];
    }

    $text = (string) ($paragraph['text'] ?? '');
    $html = htmlspecialchars($text, ENT_QUOTES, 'UTF-8');

    $phrases = $paragraph['highlights'] ?? $hero_default_highlights;
    usort($phrases, static fn (string $a, string $b): int => strlen($b) <=> strlen($a));

    foreach ($phrases as $phrase) {
        $escaped = htmlspecialchars($phrase, ENT_QUOTES, 'UTF-8');
        if ($escaped !== '' && str_contains($html, $escaped)) {
            $html = str_replace(
                $escaped,
                '<strong class="hero-em">' . $escaped . '</strong>',
                $html
            );
        }
    }

    return $html;
}

/** Identificador da landing para CRM (lpSource) */
function landing_lead_lp_source(): string
{
    $slug = $GLOBALS['landing_slug'] ?? 'default';
    return 'LP-PHP-' . preg_replace('/[^a-z0-9\-]/i', '', (string) $slug);
}

/** Caminho da página de obrigado por landing (para tracking). */
function thankyou_page_path(?string $slug = null): string
{
    $slug = $slug ?? ($GLOBALS['landing_slug'] ?? 'default');

    if ($slug === 'default' || !imuv_landing_is_valid($slug)) {
        return '/pagina-de-obrigado/';
    }

    return '/' . imuv_landing_path($slug) . '/pagina-de-obrigado/';
}

/** URL completa da página de obrigado (?enviado=1 após formulário). */
function thankyou_page_url(?string $slug = null): string
{
    $base = BASE_PATH === '' ? '' : rtrim(BASE_PATH, '/');
    $path = thankyou_page_path($slug);

    return $base . $path . '?enviado=1';
}

/** Serviço enviado à API conforme a LP (formulário só pede nome e telefone). */
function landing_lead_service_label(?string $slug = null): string
{
    $slug = $slug ?? ($GLOBALS['landing_slug'] ?? 'default');

    return match ($slug) {
        'vigilancia-sanitaria' => 'Vigilância Sanitária',
        'alvara-de-funcionamento' => 'Alvará de Funcionamento',
        default => 'Consulta geral',
    };
}

/**
 * Link âncora para seção na landing atual (atualiza a URL: /#servicos, /alvara/#faq, etc.)
 *
 * @param string $hash ID da seção (sem #)
 */
function section_href(string $hash): string
{
    $hash = ltrim($hash, '#');
    $slug = $GLOBALS['landing_slug'] ?? 'default';
    $page = landing_page_url($slug);

    return ($page === '/' ? '/' : rtrim($page, '/')) . '#' . $hash;
}

function asset_url(string $path): string
{
    return ASSETS_URL . '/' . ltrim($path, '/');
}

/** Versão dos CSS/JS (cache-bust) — muda quando você edita assets */
function assets_version(): string
{
    static $version = null;
    if ($version !== null) {
        return $version;
    }

    $mtime = 0;
    foreach (['css', 'js'] as $dir) {
        $ext = $dir === 'css' ? 'css' : 'js';
        $patterns = [
            __DIR__ . '/assets/' . $dir . '/*.' . $ext,
            __DIR__ . '/assets/' . $dir . '/*/*.' . $ext,
        ];
        foreach ($patterns as $pattern) {
            foreach (glob($pattern) ?: [] as $file) {
                if (is_file($file)) {
                    $mtime = max($mtime, (int) filemtime($file));
                }
            }
        }
    }

    $version = (string) ($mtime > 0 ? $mtime : time());
    return $version;
}

/** URL de CSS/JS com parâmetro ?v= para o navegador carregar a versão nova */
function asset_v(string $path): string
{
    return asset_url($path) . '?v=' . assets_version();
}

/** Logo do site com cache-bust quando o arquivo é atualizado */
function site_logo_url(): string
{
    $url = asset_url(SITE_LOGO);
    $file = __DIR__ . '/assets/' . ltrim(SITE_LOGO, '/');
    if (is_file($file)) {
        $url .= '?v=' . (string) filemtime($file);
    }
    return $url;
}

/** @var string $landing_slug */
/** @var array<string, mixed> $landing */
$landing_slug = $GLOBALS['landing_slug'] ?? 'default';
$landings_config = imuv_landings_config();
$landing = $landings_config[$landing_slug] ?? $landings_config['default'];

$page_title = (string) ($landing['meta_title'] ?? META_TITLE);
$page_description = (string) ($landing['meta_description'] ?? META_DESCRIPTION);
$body_class = 'theme-light' . ($landing_slug !== 'default'
    ? ' landing--' . preg_replace('/[^a-z0-9-]/', '', $landing_slug)
    : '');

$hero = array_replace_recursive($hero, (array) ($landing['hero'] ?? []));

if (!empty($landing['whatsapp_message'])) {
    define('WHATSAPP_MESSAGE_LANDING', (string) $landing['whatsapp_message']);
}
if (!empty($landing['whatsapp_orcamento'])) {
    define('WHATSAPP_MESSAGE_ORCAMENTO_LANDING', (string) $landing['whatsapp_orcamento']);
}

function landing_bg_hero(): string
{
    global $landing;
    return (string) ($landing['bg_hero'] ?? BG_HERO);
}

function landing_bg_hero_accent(): string
{
    global $landing;
    return (string) ($landing['bg_hero_accent'] ?? BG_HERO_ACCENT);
}

function landing_section_has_bg(string $section_id): bool
{
    global $landing;
    return ($landing['bg_section_id'] ?? '') === $section_id
        && ($landing['bg_section'] ?? '') !== '';
}

function landing_section_bg_url(): string
{
    global $landing;
    return asset_url((string) ($landing['bg_section'] ?? ''));
}

function landing_whatsapp_message(): string
{
    return defined('WHATSAPP_MESSAGE_LANDING')
        ? WHATSAPP_MESSAGE_LANDING
        : WHATSAPP_MESSAGE;
}

function landing_whatsapp_orcamento(): string
{
    return defined('WHATSAPP_MESSAGE_ORCAMENTO_LANDING')
        ? WHATSAPP_MESSAGE_ORCAMENTO_LANDING
        : WHATSAPP_MESSAGE_ORCAMENTO;
}
