# Imuv — Landing Page PHP (formulário + WhatsApp)

Landing em **PHP, CSS e JS** para captação de leads via **formulário** (API PHP) e **WhatsApp**, com visual moderno e paleta **laranja + azul navy**.

## Estrutura

```
Imuv/
├── index.php              # Página principal
├── obrigado.php           # Página de contato (link legado / campanhas)
├── config.php             # Textos, serviços, mensagens WhatsApp
├── api/                   # API PHP (POST /api/leads → e-mail + webhook Pluga/RD)
├── includes/              # head, header, footer, lead-form, sticky CTA
├── sections/              # Blocos da página
└── assets/css, js, images
```

## Formulário de leads + API

- **Hero** (`#orcamento`): formulário compacto — **apenas nome e telefone**
- **CTA final** (`#contato`): mesmo formulário (nome + telefone)
- Envio via `assets/js/leads.js` → `POST /api/leads` (e-mail e serviço são preenchidos automaticamente pela LP, sem campos no formulário)
- Após sucesso: redireciona para a **página de obrigado da LP** (URL distinta por landing, ver abaixo)

### API PHP (produção Hostinger)

1. Envie a pasta `api/` para o servidor.
2. Copie `api/.env.example` → `api/.env` (webhook Pluga já está no exemplo).
3. O `.htaccess` na raiz encaminha `/api/leads` → `api/leads.php`.
4. Em `config.php`, deixe `LEADS_API_URL` vazio para usar o mesmo domínio.

Webhook padrão (RD Station via Pluga):  
`https://hooks.pluga.co/v2/webhooks/MTcxMDc0MjUxNjc2NTA2NDc1MDBUMTc3ODU4OTE5Mg`

## Conversão (WhatsApp)

- **Painel abaixo do formulário no hero**: assuntos rápidos com mensagem pré-preenchida
- **Barra flutuante** fixa: “Orçamento grátis no WhatsApp” (some quando o painel do hero está visível)
- **Header e menu mobile**: botão direto para WhatsApp
- **Faixas de CTA** após Stats, Serviços, Importância e FAQ
- Prova social (stats, TrustIndex, +2.000 clientes)

### Mensagens

Ajuste em `config.php`:

- `WHATSAPP_PHONE` — número com DDI (ex.: `5511988707977`)
- `WHATSAPP_MESSAGE` — mensagem padrão
- `WHATSAPP_MESSAGE_ORCAMENTO` — orçamento gratuito (header, sticky, CTAs)
- `$wa_topics` — mensagens por assunto no painel do hero

## Visual

- Tema **claro**: fundo cinza-claro, navy no header/painel WA
- **Laranja** (#ff7a00): títulos e destaques
- **Azul navy** (#0d3a6e): textos de corpo
- **Verde WhatsApp** (#25d366): botões de conversão
- Tipografia: Outfit + Space Grotesk

## URLs da landing (site completo em cada uma)

Cada URL abaixo carrega **todas as seções** (hero, clientes, serviços, FAQ, CTA, etc.). Só mudam hero, meta SEO, mensagens do WhatsApp e fundos configuráveis.

| URL | Conteúdo |
|-----|----------|
| `/` ou `index.php` | Página principal |
| `/alvara-de-funcionamento/` | Site completo — hero Alvará + foto na seção Serviços |
| `/vigilancia-sanitaria/` | Site completo — hero Vigilância + foto na seção Stats |

Também funcionam: `alvara-de-funcionamento.php`, `vigilancia-sanitaria.php` e `landing.php?p=slug`.

### Páginas de obrigado (tracking por URL)

Mesmo conteúdo em todas; a URL muda conforme a LP para o GTM/Google Ads:

| LP | URL de obrigado (após enviar o formulário) |
|----|---------------------------------------------|
| Principal | `/pagina-de-obrigado/?enviado=1` |
| Vigilância Sanitária | `/vigilancia-sanitaria/pagina-de-obrigado/?enviado=1` |
| Alvará de Funcionamento | `/alvara-de-funcionamento/pagina-de-obrigado/?enviado=1` |

Arquivos: `pagina-de-obrigado/index.php`, `{slug}/pagina-de-obrigado/index.php` (gerados por `php tools/sync-landing-urls.php`).

Configuração em `config/landings.php` (`path`, `bg_hero`, `bg_section`, `bg_section_id`, `hero`).

### Nova URL dedicada

1. Adicione um bloco em `config/landings.php` (copie `alvara-de-funcionamento`).
2. Rode: `php tools/sync-landing-urls.php` (cria `{slug}.php`, `{slug}/index.php` e regras no `.htaccess`).
3. Envie **a pasta inteira do projeto** para o servidor (não só a subpasta da URL).

**Importante no deploy:** assets (`/assets/css`, `/assets/js`, imagens) ficam na **raiz** do site. As URLs novas são rotas PHP na mesma instalação, não sites separados.

## Desenvolvimento local

O site **precisa rodar com PHP** (`index.php`). Abrir só a pasta no navegador **não** aplica `config.php` nem os estilos novos.

```bash
cd c:\project2\Imuv
php -S localhost:8080
```

Acesse: `http://localhost:8080` (não `file://`).

Teste: `http://localhost:8080/alvara-de-funcionamento` e `http://localhost:8080/vigilancia-sanitaria`

### Alterações não aparecem?

1. Use **Ctrl+F5** (recarregar forçado).
2. CSS/JS usam `?v=` automático (cache-bust) ao salvar arquivos em `assets/`.
3. Confirme que enviou os arquivos atualizados para a Hostinger (ou servidor).
4. Abra sempre **`index.php`** ou a URL do servidor, não uma cópia antiga em HTML.

## Deploy (Hostinger)

1. Envie a pasta para `public_html`
2. Ajuste `config.php` (WhatsApp, redes sociais)
3. Imagens em `assets/images/hero/` e `assets/images/photos/`

## Fundo do site

- **Header e hero**: `BG_HERO` e `BG_HERO_ACCENT` em `config.php`
- **Demais seções**: cor única `#e8eef6` (`--bg-page`)
- **Importância**: foto `BG_IMPORTANCIA` (`photo-documentos.jpg`)
- **Contato** (CTA final): destaque `BG_CONTACT_SECTION` (padrão `#c8daf0`)
- **Imagem global (opcional)**: `BG_SITE` em `config.php`

## Mídia

| Arquivo | Uso |
|---------|-----|
| `assets/images/backgrounds/bg-hero-orange-blue.jpg` | Camada laranja/azul no hero |
| `assets/images/hero/hero-poster.jpg` | Foto principal do hero |
| `assets/images/photos/photo-documentos.jpg` | Fundo seção Importância |
| `assets/images/photos/photo-equipe.jpg` | Quem somos |

## Nossos Clientes (carrossel)

A seção `#clientes` usa **Embla Carousel** com auto-scroll (mesmo padrão do bloco Logos3 / shadcn):

- `sections/clientes.php` — markup
- `assets/js/clientes-carousel.js` — inicialização
- `assets/css/clientes-carousel.css` — estilos e fades nas bordas
- `config.php` → `$client_logos` — lista de logos

Coloque os logos em `assets/clientes/` (ex.: `burger-king.png`, `itau.png`). A lista em `config.php` é montada automaticamente a partir dessa pasta.
