# Guia de Estilo Visual e Layout Mobile-First — IMNE

> **WDLC Fase 3** · Issue [#3](https://github.com/nova-esperanca-angola/website-igreja/issues/3) · Tailwind CSS v4 · WCAG 2.1 AA

Este documento define a identidade visual digital do portal da **Igreja Missionária Nova Esperança**: paleta, tipografia, espaçamentos, componentes base e os wireframes (baixa e alta fidelidade) das seções principais.

| Artefacto | Localização |
| :--- | :--- |
| Tokens e componentes (fonte única de verdade) | [`resources/css/app.css`](../resources/css/app.css) |
| CSS compilado servido em produção | [`public/assets/css/app.css`](../public/assets/css/app.css) |
| Wireframes de alta fidelidade (página viva) | [`docs/design/guia-de-estilo.html`](design/guia-de-estilo.html) |
| Emblema web (SVG provisório) | [`public/assets/img/logo-imne.svg`](../public/assets/img/logo-imne.svg) |
| Logotipo de referência (fonte das cores) | [`docs/design/logo-referencia.png`](design/logo-referencia.png) |

---

## 1. Princípios

1. **Leveza primeiro (3G angolano):** nenhuma fonte web, nenhum framework JavaScript, CSS único minificado (~25 KB, **~5 KB com gzip**).
2. **Mobile-first:** o layout base é desenhado para smartphones Android compactos (360–375 px); `sm` (640 px), `md` (768 px) e `lg` (1024 px) apenas acrescentam colunas.
3. **Contraste acessível:** todo texto de leitura e todo botão atinge **WCAG AA (≥ 4,5:1)**; o vermelho exato do logotipo é reservado a elementos decorativos.
4. **Fidelidade à marca:** cores extraídas do logotipo oficial — vermelho do globo e da chama, preto da tipografia e o mármore claro do fundo.
5. **Sobriedade e acolhimento:** fundos claros e quentes, cantos arredondados, vermelho usado com moderação para ação e destaque.

---

## 2. Paleta de Cores

Os valores foram obtidos pela mediana dos píxeis do logotipo de referência (`#E62E2B` no globo/chama e `#15100E` na tipografia) e ajustados para cumprir contraste.

| Token Tailwind | Hex | Papel | Uso permitido |
| :--- | :---: | :--- | :--- |
| `fogo-500` | `#E62E2B` | Vermelho exato do logotipo | Emblema, ícones, bordas decorativas. **Nunca** como fundo de texto pequeno (4,38:1 com branco). |
| `fogo-600` | `#C8201D` | **Cor primária de ação** | Botões primários, links, sobretítulos, `theme-color` |
| `fogo-700` | `#A3161A` | Hover / pressionado | Hover de botões e links, texto de selos |
| `fogo-900` | `#7F1416` | Reserva | Ênfase forte em fundos claros |
| `fogo-300` | `#F87171` | Vermelho claro | Links sobre fundo `tinta-900` (rodapé) |
| `fogo-100` | `#FAD4D3` | Tinta clara | Fundos de alerta suaves |
| `fogo-50` | `#FDECEC` | Rosado suave | Fundo de selos, item de menu ativo, blocos de horário |
| `tinta-900` | `#15100E` | Preto quente do logotipo | Texto principal, rodapé, botão WhatsApp |
| `tinta-800` | `#2A2421` | Preto secundário | Hover sobre fundo escuro, divisórias do rodapé |
| `tinta-600` | `#57514C` | Texto secundário | Lead, descrições, metadados |
| `tinta-500` | `#6B645E` | Texto atenuado | Legendas (apenas sobre `marmore-50`/`branco`) |
| `pedra-300` | `#D6D1CB` | Pedra | Texto corrido sobre `tinta-900` |
| `pedra-200` | `#E7E2DC` | Pedra clara | Bordas de cartões e divisórias |
| `marmore-100` | `#F2EDE6` | Mármore | Hover neutro |
| `marmore-50` | `#FAF7F2` | Mármore claro | **Fundo da página** |
| `branco` | `#FFFFFF` | Branco | Cabeçalho, cartões e superfícies |

As paletas padrão do Tailwind estão desativadas (`--color-*: initial`): só existem os tokens acima, o que impede o uso acidental de cores fora da marca.

### 2.1 Matriz de Contraste (WCAG 2.1)

Verificada automaticamente em [`tests/Unit/DesignTokensTest.php`](../tests/Unit/DesignTokensTest.php).

| Primeiro plano | Fundo | Razão | Nível | Aplicação |
| :--- | :--- | :---: | :---: | :--- |
| `tinta-900` | `branco` | 18,88:1 | AAA | Texto principal em cartões |
| `tinta-900` | `marmore-50` | 17,67:1 | AAA | Texto principal na página |
| `tinta-600` | `marmore-50` | 7,31:1 | AAA | Texto secundário |
| `tinta-500` | `marmore-50` | 5,44:1 | AA | Legendas |
| `branco` | `fogo-600` | 5,71:1 | AA | **Botão primário** |
| `branco` | `fogo-700` | 7,82:1 | AAA | Botão primário (hover) |
| `fogo-600` | `marmore-50` | 5,34:1 | AA | Links e sobretítulos |
| `fogo-700` | `fogo-50` | 6,84:1 | AA | Selos e menu ativo |
| `branco` | `tinta-900` | 18,88:1 | AAA | Títulos do rodapé, botão WhatsApp |
| `pedra-300` | `tinta-900` | 12,44:1 | AAA | Texto do rodapé |
| `fogo-300` | `tinta-900` | 6,83:1 | AA | Links do rodapé |
| `branco` | `fogo-500` | 4,38:1 | ⚠️ só texto grande / UI (≥ 3:1) | Não usar em texto < 24 px |

---

## 3. Tipografia

**Pilha de sistema** (zero bytes descarregados):

```css
-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif
```

Renderiza Roboto em Android, San Francisco em iOS/macOS e Segoe UI em Windows.

| Papel | Mobile | Desktop (`lg`) | Peso | Classe |
| :--- | :---: | :---: | :---: | :--- |
| H1 Hero | 30 px | 48 px | 700 | `text-3xl sm:text-4xl lg:text-5xl` |
| H1 página | 30 px | 36 px | 700 | `text-3xl sm:text-4xl` |
| H2 seção | 24 px | 30 px | 700 | `titulo-secao` |
| H3 cartão | 18 px | 18 px | 700 | `text-lg` |
| Lead | 18 px | 18 px | 400 | `text-lg text-tinta-600` |
| Corpo | 16 px / 1,625 | 16 px / 1,625 | 400 | (padrão do `body`) |
| Pequeno | 14 px | 14 px | 400 | `text-sm` |
| Sobretítulo | 14 px caixa alta | 14 px | 700 | `sobretitulo` |

Regras: comprimento de linha máximo de ~65 caracteres (`max-w-prose`); títulos com `text-wrap: balance`; números de horário com `tabular-nums`.

---

## 4. Espaçamento, Grelha e Forma

- **Escala de espaçamento:** base de 4 px do Tailwind (`1` = 4 px). Valores preferidos: `2` (8), `3` (12), `4` (16), `6` (24), `8` (32), `10` (40), `16` (64).
- **Contentor:** `container-site` = largura máx. 1152 px (`max-w-6xl`) com margens laterais de 16 px (mobile), 24 px (`sm`) e 32 px (`lg`).
- **Ritmo vertical de seções:** `py-10` (mobile) → `py-14`/`py-20` (desktop). Dentro de blocos de texto, `conteudo` aplica 16 px entre elementos.
- **Grelha:** 1 coluna (mobile) → 2 colunas (`sm`) → 3 colunas (`lg`) para cartões de cultos e ministérios.
- **Breakpoints:** `sm` 640 px · `md` 768 px · `lg` 1024 px · `xl` 1280 px.
- **Raios:** cartões `rounded-cartao` (12 px); botões e selos `rounded-full`.
- **Sombra:** `shadow-cartao` — dupla sombra suave em `tinta-900` a 6 %.
- **Área de toque:** mínimo de 44 × 44 px em botões e itens de menu (`min-h-11`).

---

## 5. Componentes Base

| Componente | Classe | Especificação |
| :--- | :--- | :--- |
| Botão primário | `btn-primario` | Fundo `fogo-600`, texto branco, hover `fogo-700`, altura ≥ 44 px, `rounded-full` |
| Botão secundário | `btn-secundario` | Contorno 2 px `tinta-900`, hover invertido |
| Botão claro | `btn-claro` | Para fundos escuros: fundo branco, texto `tinta-900` |
| Botão WhatsApp | `btn-whatsapp` | Fundo `tinta-900`, texto branco |
| Link de texto | `link` | `fogo-600`, sublinhado 2 px, hover `fogo-700` |
| Cartão | `cartao` | Fundo branco, borda `pedra-200`, raio 12 px, padding 20/24 px |
| Selo | `selo` | Fundo `fogo-50`, texto `fogo-700`, 14 px semibold |
| Sobretítulo | `sobretitulo` | 14 px, caixa alta, `fogo-600` |
| Foco de teclado | `:focus-visible` global | Contorno 3 px `fogo-600` com afastamento de 2 px |
| Saltar conteúdo | link `sr-only` no topo | Visível ao receber foco |

Movimento: transições curtas apenas em cores; desativadas com `prefers-reduced-motion`.

---

## 6. Wireframes de Baixa Fidelidade

### 6.1 Cabeçalho + Hero — Smartphone (360 px)

```text
┌──────────────────────────────────┐
│ [▲✝] IGREJA MISSIONÁRIA  [ Menu ]│  ← cabeçalho fixo (sticky), 64 px
│      NOVA ESPERANÇA              │
├──────────────────────────────────┤
│ BAIRRO KIFANGONDO · ÍCOLO E BENGO│  ← sobretítulo
│ Igreja Missionária               │
│ Nova Esperança                   │  ← H1 30 px
│ Uma igreja viva, proclamando…    │  ← lead
│ ┌──────────────────────────────┐ │
│ │   Ver horários dos cultos    │ │  ← primário (largura total)
│ └──────────────────────────────┘ │
│ ┌──────────────────────────────┐ │
│ │         Como chegar          │ │  ← secundário
│ └──────────────────────────────┘ │
│ ┏━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━┓ │
│ ┃ Todos os domingos            ┃ │  ← cartão de acesso rápido
│ ┃ Escola Bíblica Dominical 8:30┃ │
│ ┃ Culto de Celebração     10:00┃ │
│ ┗━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━┛ │
└──────────────────────────────────┘
Menu aberto: lista vertical de 7 links (44 px cada), item atual em fundo fogo-50.
Sem JavaScript: a lista aparece sempre aberta (progressive enhancement).
```

### 6.2 Cabeçalho + Hero — Desktop (≥ 1024 px)

```text
┌──────────────────────────────────────────────────────────────────────┐
│ [▲✝] IGREJA MISSIONÁRIA / NOVA ESPERANÇA                             │
│ Início  Sobre  Cultos  Ministérios  [Escola Infantil]  Contribuir  Contato │
├──────────────────────────────────────────────────────────────────────┤
│  BAIRRO KIFANGONDO · ÍCOLO E BENGO          ┏━━━━━━━━━━━━━━━━━━━━━━┓ │
│  Igreja Missionária                         ┃ Todos os domingos    ┃ │
│  Nova Esperança              (H1 48 px)     ┃ EBD            08:30 ┃ │
│  Uma igreja viva, proclamando…              ┃ Celebração     10:00 ┃ │
│  [ Ver horários dos cultos ] ( Como chegar )┗━━━━━━━━━━━━━━━━━━━━━━┛ │
│  └──────────── 3fr ──────────────┘          └──────── 2fr ─────────┘ │
└──────────────────────────────────────────────────────────────────────┘
```

### 6.3 Cultos

```text
Smartphone (1 coluna)               Desktop (3 colunas)
┌────────────────────────────┐      ┌──────────────┐ ┌──────────────┐ ┌──────────────┐
│┌──────┐ Escola Bíblica     │      │[DOM ] EBD    │ │[DOM ] Culto  │ │[QUA ] Oração │
││DOMING│ Dominical          │      │[08:30] …     │ │[10:00]★Visit.│ │[18:00] …     │
││08:30 │ 08:30–09:45 · Todas│      └──────────────┘ └──────────────┘ └──────────────┘
│└──────┘                    │      ┌──────────────┐ ┌──────────────┐ ┌──────────────┐
└────────────────────────────┘      │[SEX ] Estudo │ │[SÁB ] Juvent.│ │[VIG ] Vigília│
┌────────────────────────────┐      └──────────────┘ └──────────────┘ └──────────────┘
│▓▓▓▓▓▓ Culto de Celebração  │  ← destaque: bloco de horário em fogo-600 + selo
│▓10:00▓ [Ideal p/ visitantes]│     "Ideal para visitantes"
└────────────────────────────┘
```

### 6.4 Ministérios

```text
Smartphone (1 coluna)               Desktop (3 colunas, 2 linhas)
┌────────────────────────────┐      ┌──────────────┐ ┌──────────────┐ ┌──────────────┐
│ (Ação Social)  ← selo      │      │(Ação Social) │ │(Ensino)      │ │(Louvor)      │
│ Ação Social e Cuidado…  H3 │      │ Título       │ │ Título       │ │ Título       │
│ Propósito em 2–3 linhas    │      │ Propósito    │ │ Propósito    │ │ Propósito    │
│ Saber mais →   ← link      │      │ Saber mais → │ │ Saber mais → │ │ Saber mais → │
└────────────────────────────┘      └──────────────┘ └──────────────┘ └──────────────┘
```

### 6.5 Rodapé

```text
Smartphone (empilhado)              Desktop (3 colunas) — fundo tinta-900
┌────────────────────────────┐      ┌────────────────┬────────────────┬────────────────┐
│ IGREJA MISSIONÁRIA NOVA    │      │ IGREJA MISS.   │ Onde estamos   │ Fale connosco  │
│ ESPERANÇA · lema · CBN     │      │ NOVA ESPERANÇA │ Kifangondo,    │ +244 930 561…  │
│ Onde estamos               │      │ lema · CBN     │ Ícolo e Bengo  │ secretaria@…   │
│ Kifangondo · Ver no mapa   │      │                │ Ver no mapa    │ [WhatsApp]     │
│ Fale connosco              │      ├────────────────┴────────────────┴────────────────┤
│ +244 930 561 688           │      │ © 2026 Igreja Missionária Nova Esperança (IMNE)  │
│ [ Conversar no WhatsApp ]  │      └──────────────────────────────────────────────────┘
│ © 2026 IMNE                │
└────────────────────────────┘
```

---

## 7. Wireframes de Alta Fidelidade

A versão de alta fidelidade é uma página viva construída com o **mesmo CSS compilado de produção**: [`docs/design/guia-de-estilo.html`](design/guia-de-estilo.html). Ela apresenta paleta, tipografia, componentes e as seções Hero, Cultos, Ministérios e Rodapé com o conteúdo real de `docs/dados-institucionais.json`.

Para revisar localmente:

```bash
php -S 127.0.0.1:8090 -t .
# Abrir http://127.0.0.1:8090/docs/design/guia-de-estilo.html
# Usar o modo responsivo do navegador (360 px e 1280 px) para validar mobile e desktop.
```

O cabeçalho, o Hero da página inicial e o rodapé já estão aplicados ao layout real (`src/Views/layouts/base.php` e `src/Views/pages/home.php`). As seções Cultos e Ministérios serão ligadas aos dados dinâmicos na **Fase 5** (#5), seguindo exatamente estes componentes.

---

## 8. Pipeline de Build (Tailwind CSS v4)

```bash
npm install          # Instala o Tailwind CLI (apenas em desenvolvimento)
npm run build:css    # Gera public/assets/css/app.css minificado
npm run watch:css    # Recompila ao salvar views ou resources/css/app.css
```

- O CSS compilado **é versionado no Git**: a Hostinger não precisa de Node.js.
- O Tailwind lê as classes de `src/Views/**` e `docs/design/**` (`@source`) e só gera o que é usado.
- O layout adiciona `?v=<mtime>` ao link do CSS para invalidar o cache do navegador a cada build.
- Orçamento de peso testado automaticamente: CSS ≤ 40 KB sem compressão.

---

## 9. Logotipo

- O emblema web (`logo-imne.svg`, < 1 KB) é uma **simplificação provisória** do logotipo oficial (globo vermelho, cruz branca e chama) para uso no cabeçalho e como favicon.
- **Pendência:** obter da liderança o ficheiro vetorial original (SVG/AI/PDF) para substituir o emblema provisório sem perda de fidelidade. A otimização de imagens (WebP) segue na Fase 4 (#4).
- Área de proteção: manter em volta do emblema um espaço livre equivalente à largura da barra vertical da cruz.
- Não aplicar o emblema sobre fundos vermelhos; preferir `branco` ou `marmore-50`. Sobre `tinta-900`, usar a versão com cruz branca e contorno.
