# thunay-moreira-de-soares-website-2026

Tema WordPress one-page do portfólio de Thunay Moreira de Soares, construído com **PHP + WordPress + ACF PRO + Tailwind CSS**.

O layout é um port fiel do protótipo navegável em React/Figma Make: hero com grade e glow, seção sobre, carrossel de projetos com mockups ilustrados, stack e contato. Todo o conteúdo é editável pela página inicial pelo ACF, incluindo os slides de projetos, o texto do rodapé e as redes sociais.

## Stack

| Camada | Tecnologia |
| --- | --- |
| CMS | WordPress 6.2+ |
| Backend | PHP 7.4+ |
| Campos | Advanced Custom Fields PRO 6.8.10 (incluso no repositório) |
| Estilos | Tailwind CSS 4 (CLI) |
| Interações | JavaScript vanilla (menu mobile e carrossel) |

## Estrutura

```
.
├── wp-content/
│   ├── plugins/
│   │   └── advanced-custom-fields-pro/       # ACF PRO (GPL), com traduções pt_BR
│   └── themes/
│       └── thunay-moreira-de-soares-2026/
│           ├── style.css                     # cabeçalho do tema
│           ├── functions.php                 # bootstrap
│           ├── front-page.php                # página inicial
│           ├── header.php / footer.php
│           ├── index.php                     # fallback para páginas internas
│           ├── inc/
│           │   ├── autoload.php              # mapa classe → arquivo
│           │   ├── interface-module.php      # contrato register()
│           │   ├── class-theme.php           # bootstrap, paths e versão
│           │   ├── class-setup.php           # supports, aviso do ACF
│           │   ├── class-assets.php          # fontes, CSS, JS, favicon
│           │   ├── class-content.php         # leitura dos campos + fallbacks
│           │   ├── class-defaults.php        # conteúdo padrão
│           │   ├── class-icons.php           # SVGs inline
│           │   └── class-acf-fields.php      # grupo de campos (versionado em código)
│           ├── template-parts/
│           │   ├── project-visual.php        # mockups dos projetos
│           │   └── sections/
│           │       ├── hero.php
│           │       ├── about.php
│           │       ├── projects.php
│           │       ├── stack.php
│           │       └── contact.php
│           └── assets/
│               ├── css/input.css             # fonte do Tailwind
│               ├── dist/theme.css            # build commitado
│               ├── js/theme.js
│               └── img/favicon.png
├── .editorconfig
├── .gitignore
└── README.md
```

## Arquitetura

O tema é organizado em classes com namespace `Thunay\Portfolio` e um autoloader próprio em `inc/autoload.php` (sem Composer):

| Classe | Papel |
| --- | --- |
| `Theme` | Boot da aplicação; expõe `dir()`, `uri()` e `version()`. |
| `Module` | Contrato com `register()` para os módulos que registram hooks. |
| `Setup` | `after_setup_theme` e aviso do ACF no admin. |
| `Assets` | `wp_enqueue_scripts`, `wp_resource_hints` e favicon. |
| `AcfFields` | Registro do grupo de campos no `acf/init`, com um método por aba. |
| `Content` | Leitura dos campos com fallback e normalização dos dados. |
| `Defaults` | Conteúdo padrão usado quando o ACF está vazio ou inativo. |
| `Icons` | SVGs inline. |

`functions.php` carrega apenas o autoloader e chama `Theme::boot()`; cada módulo registra seus próprios hooks no método `register()`.

## Instalação

1. Copie a pasta `wp-content` deste repositório para a raiz de uma instalação WordPress (ou clone o repositório dentro dela).
2. Ative o plugin **Advanced Custom Fields PRO** em *Plugins*.
3. Ative o tema **Thunay Portfolio** em *Aparência > Temas*.
4. Crie uma página chamada **Início** (pode ficar em branco).
5. Em *Configurações > Leitura*, defina "Página inicial" como **Uma página estática** e selecione **Início**.
6. Abra a página **Início** para editar todo o conteúdo no grupo **Conteúdo — Página Inicial**.

> O tema não depende do momento da ativação para exibir conteúdo: enquanto os campos estiverem vazios (ou se o ACF estiver inativo), ele usa o texto padrão do protótipo definido em `inc/class-defaults.php`.

## Onde editar cada coisa

Ao editar a página inicial, o ACF exibe as abas abaixo.

| Aba | Conteúdo |
| --- | --- |
| **Geral** | Nome no logo, e-mail de contato, rótulo do botão do cabeçalho e labels do menu |
| **Hero** | Selo de disponibilidade, título em 3 linhas, parágrafo, botão redondo, "role para explorar" e contador |
| **Sobre** | Rótulo, título com trecho destacado, dois parágrafos e repeater de números (ex.: `4+` / "Anos de experiência") |
| **Projetos** | Rótulo, título, descrição, rótulo do link e os **slides do carrossel** |
| **Stack** | Rótulo, título e repeater de itens (nome + descrição) |
| **Contato** | Rótulo, título, parágrafo e rótulo do botão |
| **Rodapé** | Texto do rodapé e repeater de redes sociais |

### Slides de projetos

Cada item do repeater **Slides de projetos** aceita:

- **Número** — exibido como `01 /`, `02 /`… (se vazio, é gerado pela ordem);
- **Título** e **Descrição**;
- **Mockup exibido** — `Dashboard verde (Finflow)`, `Loja clara (Mori)` ou `Analytics escuro (Pulse)`;
- **Imagem do projeto** — opcional; se preenchida, substitui o mockup ilustrado;
- **Tags** — repeater de etiquetas;
- **Link do projeto** — URL completa ou âncora (ex.: `#contato`);
- **Rótulo do link** — opcional; se vazio, usa o rótulo global "Ver detalhes".

A ordem dos itens no repeater é a ordem dos slides no site.

### Rodapé e ano dinâmico

O texto do rodapé aceita o token `{ano}` (ou `{year}`), substituído no PHP por `wp_date( 'Y' )`. Exemplo:

```
Desenvolvido com cuidado e código — {ano}
```

### Redes sociais

O repeater aceita as redes `GitHub`, `LinkedIn`, `Instagram`, `X (Twitter)`, `YouTube`, `Dribbble`, `WhatsApp`, `E-mail` e `Site`, com ícone SVG correspondente. Para `E-mail`, informe apenas o endereço: o tema monta o `mailto:` automaticamente.

## Desenvolvimento do CSS

O CSS compilado (`assets/dist/theme.css`) está commitado, então **o tema funciona sem Node**. Depois de alterar classes nos templates PHP ou no JS, recompile:

```bash
cd wp-content/themes/thunay-moreira-de-soares-2026
npm install
npm run dev    # watch
npm run build  # build minificado
```

A fonte do Tailwind fica em `assets/css/input.css`. Os `@source` apontam para os arquivos PHP e JS do tema.

## Deploy

O workflow `.github/workflows/main.yml` publica o site a cada push na `main`:

1. instala as dependências e rebuilda o Tailwind na pasta do tema;
2. sincroniza o tema com `wp-content/themes/thunay-moreira-de-soares-2026/`;
3. sincroniza o ACF PRO já presente no repositório com `wp-content/plugins/advanced-custom-fields-pro/`.

Os secrets usados (em *Settings > Secrets and variables > Actions*) são `FTP_SERVER`, `FTP_USERNAME` e `FTP_PASSWORD`.

O deploy não ativa o tema: na primeira publicação, ative **Thunay Portfolio** em *Aparência > Temas*.

## Alterar a estrutura dos campos

Os campos são registrados em PHP, em `inc/class-acf-fields.php` (classe `AcfFields`), e ficam versionados no Git — não é preciso exportar/importar JSON no admin. Cada aba tem seu próprio método (`general_fields()`, `hero_fields()` etc.); para adicionar um campo, use os helpers privados `AcfFields::field()` / `AcfFields::tab()` e leia o valor no template com `Content::text()` ou `Content::field()`, sempre passando um valor padrão.

## Notas técnicas

- Todos os templates checam `defined( 'ABSPATH' ) || exit;` e escapam saída (`esc_html`, `esc_attr`, `esc_url`, `nl2br` + `esc_html`).
- O carrossel renderiza **todos** os slides no HTML (bom para SEO) e alterna via `hidden` + classes de animação, com navegação por teclado (←/→), dots e contador.
- O plugin ACF PRO foi incluído com apenas as traduções `pt_BR` para reduzir o peso do repositório (o pacote original tem ~22 MB só de idiomas). O plugin continua funcionando normalmente em outros idiomas.
- O favicon do protótipo está em `assets/img/favicon.png` e é usado quando o site não tem um ícone definido em *Aparência > Personalizar > Identidade do site*.

## Licença

Tema distribuído sob GPL v2 ou posterior. O plugin Advanced Custom Fields PRO também é GPL e mantém sua licença original.
