# Arquitetura da Informação, Sitemap e Estrutura de Rotas PHP
## Igreja Missionária Nova Esperança (IMNE) — Kifangondo, Ícolo e Bengo, Angola

---

**Documento:** Arquitetura da Informação e Roteamento Amigável (WDLC Fase 2)  
**Projeto:** Portal Institucional da Igreja Missionária Nova Esperança  
**Repositório:** `nova-esperanca-angola/website-igreja`  
**Referência GitHub Issue:** [#2 - [WDLC 2] Arquitetura da Informação e Estrutura de Rotas PHP (.htaccess)](https://github.com/nova-esperanca-angola/website-igreja/issues/2)  
**Base Canônica (Fase 1):** `docs/requisitos-institucionais.md` e `docs/dados-institucionais.json`  
**Versão:** 1.0.0  
**Data:** Dezembro de 2026  
**Status:** Validado / Implementado

---

## 1. Princípios de Arquitetura da Informação

A organização do portal institucional da **IMNE** foi projetada para atender dois públicos distintos com restrições técnicas assimétricas:

1. **Navegação rasa (máximo de 1 clique a partir da Home):** Todas as 7 páginas institucionais estão no primeiro nível hierárquico, reduzindo viagens HTTP em redes móveis 3G em Kifangondo / Grande Luanda.
2. **Prioridade às tarefas críticas:** Horários de cultos (`/cultos`), localização/WhatsApp (`/contato`) e projeto socioeducacional (`/escola-infantil`) têm acesso imediato tanto na barra de navegação quanto em chamadas diretas na página inicial.
3. **URLs limpas e semânticas em português:** Nenhuma extensão `.php` é exposta ao usuário final; rotas seguem o padrão minúsculo com hífen (*kebab-case*) e redirecionamento canônico `301`.
4. **Separação estrita entre código público e privado:** Apenas o diretório `public/` é exposto ao servidor web da Hostinger (Apache/LiteSpeed).

---

## 2. Sitemap Institucional

```mermaid
flowchart TD
    Home["/ — Página Inicial (Boas-vindas)"]
    Sobre["/sobre — História, Declaração de Fé e Liderança"]
    Cultos["/cultos — Horários e Endereço"]
    Ministerios["/ministerios — Departamentos e Atividades"]
    Escola["/escola-infantil — Escola Cristã Nova Esperança"]
    Contribuir["/contribuir — Dízimos, Ofertas e Apoio Missionário"]
    Contato["/contato — WhatsApp e Localização"]

    PortalEscola["Portal Externo: social.imne.ao"]
    PortalDiag["Portal Externo: diagnostico.novaesperanca.ao"]
    WhatsApp["WhatsApp Oficial: +244 930 561 688"]
    Mapas["Google Maps / OpenStreetMap (Kifangondo)"]

    Home --> Sobre
    Home --> Cultos
    Home --> Ministerios
    Home --> Escola
    Home --> Contribuir
    Home --> Contato

    Escola --> PortalEscola
    Home -.-> PortalDiag
    Cultos --> Mapas
    Contato --> Mapas
    Contato --> WhatsApp
```

### 2.1 Tabela Canônica de Rotas

Fonte única da verdade em código: [`src/Config/routes.php`](../src/Config/routes.php).

| Rota (URI) | Métodos HTTP | Identificador | Título (`<title>`) | View (`src/Views/`) | Menu Principal | Público Prioritário |
| :--- | :---: | :--- | :--- | :--- | :---: | :--- |
| `/` | `GET`, `HEAD` | `home` | `Início \| IMNE` | `pages/home.php` | Sim | Primário + Secundário |
| `/sobre` | `GET`, `HEAD` | `sobre` | `Sobre a Igreja \| IMNE` | `pages/sobre.php` | Sim | Secundário + Primário |
| `/cultos` | `GET`, `HEAD` | `cultos` | `Cultos e Horários \| IMNE` | `pages/cultos.php` | Sim | Primário |
| `/ministerios` | `GET`, `HEAD` | `ministerios` | `Ministérios \| IMNE` | `pages/ministerios.php` | Sim | Primário |
| `/escola-infantil` | `GET`, `HEAD` | `escola_infantil` | `Escola Cristã Nova Esperança \| IMNE` | `pages/escola-infantil.php` | Sim *(Destaque)* | Secundário + Primário |
| `/contribuir` | `GET`, `HEAD` | `contribuir` | `Contribuir \| IMNE` | `pages/contribuir.php` | Sim | Primário + Secundário |
| `/contato` | `GET`, `HEAD` | `contato` | `Contacto e Localização \| IMNE` | `pages/contato.php` | Sim | Primário + Secundário |

> **Sem formulário (decisão da Fase 5, Issue #5):** a igreja não tem e-mail, por isso o portal não tem formulário de contacto, SMTP nem CSRF. Os pedidos de oração, visita e informações seguem pelo WhatsApp `+244 930 561 688` em botões com a mensagem já escrita (`src/Support/WhatsApp.php`); nada é enviado nem guardado no servidor. Qualquer método HTTP diferente de `GET`/`HEAD` retorna `405 Method Not Allowed` com o cabeçalho `Allow: GET, HEAD`.

---

## 3. Mapa de Conteúdo e Seções por Página

Esta estrutura serve de insumo direto para o Style Guide/Wireframes (Fase 3), Produção de Conteúdo (Fase 4) e Templates PHP (Fase 5):

| Rota | Blocos / Seções Planejados | Chamadas para Ação (CTAs) |
| :--- | :--- | :--- |
| **`/`** | Hero com lema institucional (Jr 29:11 / Hb 6:19); Próximos Cultos em destaque; Resumo dos Ministérios; Banner de destaque da Escola Cristã Nova Esperança; Acesso rápido à localização e WhatsApp. | `Ver Horários dos Cultos` (`/cultos`), `Conhecer a Escola Cristã` (`/escola-infantil`), `Apadrinhar uma criança` (`https://social.imne.ao/`). |
| **`/sobre`** | História da IMNE e associação à Convenção Batista Nacional (CBN - Brasil); Missão, Visão e Valores; Declaração de Fé (6 pilares doutrinários); Liderança Pastoral (Pr. Salvador Adão). | `Participar de um Culto` (`/cultos`), `Entrar em Contato` (`/contato`). |
| **`/cultos`** | Grade semanal (Domingo 09:00–13:00, Terça e Quinta 18:00–20:00, confirmada pelo pastor); Endereço em Kifangondo; Link leve para Google Maps (sem iframe pesado). | `Abrir no mapa`, `Pedir indicações` (WhatsApp). |
| **`/ministerios`** | Cards dos 6 ministérios activos (Acção Social, Ensino/EBD, Louvor e Adoração, Coral das Mamãs, Juventude Nova Esperança, Diaconia e Recepção) com propósito e actividades; Banner da Escola. | `Quero servir num ministério` (`/contato`), `Apadrinhar uma criança` (`https://social.imne.ao/`). |
| **`/escola-infantil`** | Apresentação da Escola Cristã Nova Esperança no Bairro Kifangondo (da iniciação à 4ª classe, merenda diária, gestão transparente); Relação institucional como mantenedora. | **CTA Principal Externo:** `Apadrinhar uma criança` (`https://social.imne.ao/`), `Contribuir pela igreja` (`/contribuir`), `Agendar uma visita` (WhatsApp). |
| **`/contribuir`** | Princípio bíblico de mordomia e transparência; Orientações para Dízimos e Ofertas locais; Canal dedicado para Parcerias Missionárias Internacionais e diáspora (WhatsApp `+244 930 561 688`). | `Falar com a Secretaria / Missões` (`/contato`), `Conhecer a Escola Cristã` (`/escola-infantil`). |
| **`/contato`** | Telefone/WhatsApp `+244 930 561 688` (a igreja não tem e-mail, sem formulário); Pedidos por WhatsApp com mensagem pré-escrita (oração, visita, informações); Morada, mapa e horários. | `Enviar pelo WhatsApp` (×3), `Abrir no mapa`, `Pedir indicações`. |

---

## 4. Fluxos de Navegação por Público-Alvo

### 4.1 Público Primário — Comunidade Local (Bairro Kifangondo / Ícolo e Bengo, 3G)
- **Fluxo 1 (Visitante procurando culto):** `/` → `/cultos` → Link nativo do Google Maps / OpenStreetMap.
- **Fluxo 2 (Pedido de oração ou atendimento pastoral):** `/` → `/contato` → Botão "Pedido de oração" (WhatsApp `+244 930 561 688` com texto pré-escrito).
- **Fluxo 3 (Engajamento de membro/jovem):** `/` → `/ministerios` → `/contato`.

### 4.2 Público Secundário — Parceiros Missionários e Diáspora (Desktop / Banda Larga)
- **Fluxo 4 (Validação institucional e doutrinária):** `/` → `/sobre` → `/escola-infantil` → `https://social.imne.ao/`.
- **Fluxo 5 (Apoio missionário):** `/` → `/contribuir` → `/contato` (WhatsApp `+244 930 561 688`).

---

## 5. Estrutura de Diretórios do Projeto PHP 8.2+

```text
website-igreja/
├── .htaccess                     # Proteção de diretórios privados + forwarding para public/ (Hostinger public_html)
├── .gitignore                    # Exclusão de vendor/, cache PHPUnit, .env e logs
├── bin/otimizar-imagens.php      # [Fase 4] Conversão das fotografias para WebP ≤ 80 KB
├── composer.json                 # Autoload PSR-4 (Imne\Website\ -> src/) e PHPUnit (require-dev)
├── package.json                  # [Fase 3] Tailwind CSS v4 CLI (apenas build de desenvolvimento)
├── phpunit.xml.dist              # Configuração da suíte de testes automatizados
├── docs/
│   ├── arquitetura-informacao.md # [Fase 2] Este documento
│   ├── guia-de-estilo.md         # [Fase 3] Paleta, tipografia, componentes e wireframes
│   ├── conteudo-institucional.md # [Fase 4] Textos, norma ortográfica e fotografias
│   ├── design/                   # [Fase 3] Wireframes de alta fidelidade e logotipo de referência
│   ├── dados-institucionais.json # [Fase 1] Base canônica de dados em JSON
│   └── requisitos-institucionais.md
├── public/                       # Document Root web (único diretório exposto via HTTP)
│   ├── .htaccess                 # Regras de URL limpa e Front Controller (Apache/LiteSpeed)
│   ├── index.php                 # Front Controller (bootstrap + dispatch + resposta HTTP)
│   └── assets/                   # Assets estáticos públicos
│       ├── css/app.css           # [Fase 3] CSS Tailwind compilado e minificado (versionado)
│       └── img/
│           ├── logo-imne.svg     # [Fase 3] Emblema web / favicon
│           └── fotos/            # [Fase 4] Fotografias WebP 480w/960w
├── resources/
│   ├── css/app.css               # [Fase 3] Fonte Tailwind: tokens de design e componentes base
│   └── imagens/manifesto.json    # [Fase 4] Recortes, desfoque, alt e legendas das fotografias
├── src/
│   ├── Config/
│   │   ├── app.php               # Metadados institucionais, timezone (Africa/Luanda) e caminhos
│   │   └── routes.php            # Catálogo canônico das 7 rotas institucionais
│   ├── Controllers/
│   │   └── PageController.php    # Renderização segura de views (200, 404, 405) com escape XSS
│   ├── Routing/
│   │   ├── Request.php           # Value Object imutável e normalização de URI / subdiretórios
│   │   ├── Response.php          # Value Object imutável de resposta HTTP
│   │   ├── Route.php             # Value Object imutável de contrato de rota
│   │   └── Router.php            # Despacho de rotas, redirecionamentos 301 e segurança de path
│   ├── Support/
│   │   └── WhatsApp.php          # [Fase 5] Ligações wa.me com mensagem pré-escrita (substitui o formulário)
│   └── Views/
│       ├── layouts/base.php      # Layout base: <head>, header, <main> e footer
│       ├── errors/               # Templates de erro HTTP (404.php, 405.php)
│       ├── partials/             # [Fase 5] Componentes reutilizáveis
│       │   ├── header.php        #   Cabeçalho fixo, logótipo e atalho "Saltar para o conteúdo"
│       │   ├── navbar.php        #   Navegação principal (progressive enhancement do menu)
│       │   ├── footer.php        #   Rodapé institucional
│       │   ├── cabecalho-pagina.php  # Sobretítulo, H1, descrição e foto de destaque
│       │   ├── cartao-culto.php  #   Cartão de horário semanal
│       │   ├── cartao-ministerio.php # Cartão de ministério
│       │   ├── banner-escola.php #   Destaque da Escola Cristã Nova Esperança
│       │   ├── botoes-whatsapp.php   # Pedidos por WhatsApp com texto pré-escrito
│       │   ├── local-encontro.php    # Morada, mapa e horários
│       │   └── foto.php          #   [Fase 4] Fotografia responsiva (srcset, lazy, alt)
│       └── pages/                # Views das 7 rotas institucionais
└── tests/
    ├── Unit/                     # Testes de rotas, Request e Router
    └── Integration/              # Testes do Front Controller e validação das regras .htaccess
```

---

## 6. Arquitetura de Roteamento e Regras `.htaccess` (Hostinger)

A aplicação utiliza o padrão **Front Controller** (`public/index.php`) combinado com `mod_rewrite`, totalmente compatível com **Apache 2.4** e **LiteSpeed Web Server** (utilizado na Hostinger):

### 6.1 Dois Níveis de Proteção `.htaccess`
1. **Raiz do repositório (`/.htaccess`):**
   - Pensado para o cenário comum de Git Deploy da Hostinger apontando diretamente para `public_html/`.
   - Desabilita `Indexes` e `MultiViews`.
   - Mantém `/.well-known/` acessível para renovação automática de SSL (Let's Encrypt — Fase 7).
   - Bloqueia com `403 Forbidden` qualquer acesso direto a `src/`, `docs/`, `tests/`, `vendor/`, `resources/`, `node_modules/`, `bin/`, arquivos ocultos (`.git`, `.env`) e metadados (`composer.json`, `composer.lock`, `package.json`, `package-lock.json`, `phpunit.xml.dist`, `README.md`).
   - Encaminha internamente todas as demais requisições para `public/$1`.
2. **Diretório público (`public/.htaccess`):**
   - Atua como conjunto principal de regras quando o DocumentRoot já aponta diretamente para `public/` (ou após o encaminhamento interno da raiz).
   - Remove extensão `.php` aparente com redirecionamento `301` baseado em `%{THE_REQUEST}` (evitando loops internos de reescrita).
   - Normaliza barras finais (*trailing slash*) com `301` para URLs que não sejam diretórios físicos.
   - Permite pass-through direto para arquivos estáticos reais (`-f`, `-d`) em `public/assets/`.
   - Roteia todas as demais URLs para `index.php` preservando query strings (`[QSA,L]`).
   - Força HTTPS (`RewriteCond %{HTTPS}`) e compressão Gzip/Deflate (WDLC Fase 7 — ver [docs/deploy-hostinger.md](deploy-hostinger.md)).

### 6.2 Política de Respostas HTTP no `Router` PHP
Além do `.htaccess`, o `Router` PHP aplica defesas em profundidade (especialmente úteis no servidor embutido `php -S` em desenvolvimento local):
- **`200 OK`:** Rota canônica com método permitido (`GET`, `HEAD`; para `HEAD`, corpo vazio).
- **`301 Moved Permanently`:** Acesso com extensão `.php` (`/sobre.php` → `/sobre`, `/index.php` → `/`), maiúsculas (`/Sobre` → `/sobre`) ou barra final redundante (`/cultos/` → `/cultos`), sempre preservando query strings.
- **`404 Not Found`:** Rotas desconhecidas, subrotas inexistentes ou tentativas de *path traversal* (`..`) / *null bytes* (`%00`).
- **`405 Method Not Allowed`:** Métodos HTTP não suportados em rota válida, acompanhados do cabeçalho `Allow: GET, HEAD`.
- **`500 Internal Server Error`:** Falhas inesperadas capturadas no Front Controller sem exposição de *stack trace* ao cliente.

---

## 7. Checklist de Conformidade da Issue #2

- [x] Sitemap institucional elaborado contemplando as 7 rotas obrigatórias (`/`, `/sobre`, `/cultos`, `/ministerios`, `/escola-infantil`, `/contribuir`, `/contato`).
- [x] Estrutura de diretórios PHP criada (`public/`, `src/Views/`, `src/Controllers/`, `src/Config/`, `src/Routing/`, `tests/`) com autoload PSR-4.
- [x] Regras de reescrita amigável configuradas em `public/.htaccess` e `.htaccess` raiz para Apache/LiteSpeed da Hostinger.
- [x] Rotas limpas validadas sem extensão `.php` aparente para o usuário final e cobertas por suíte TDD automatizada em PHPUnit.
