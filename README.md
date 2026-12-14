# Portal Institucional — Igreja Missionária Nova Esperança (IMNE)

Site institucional oficial da **Igreja Missionária Nova Esperança** sediada no Bairro Kifangondo, Província de Ícolo e Bengo, Angola. Desenvolvido em PHP 8.2+ para hospedagem no ambiente LiteSpeed/Apache da Hostinger, priorizando carregamento ultrarrápido, compatibilidade mobile-first e baixo consumo de dados móveis em redes 3G angolanas.

---

## 📌 Ciclo de Desenvolvimento (WDLC - Web Development Life Cycle)

| Fase | Issue | Descrição | Status |
| :---: | :---: | :--- | :---: |
| **1** | [#1](https://github.com/nova-esperanca-angola/website-igreja/issues/1) | Levantamento de Requisitos e Identidade Institucional em Luanda | ✅ Concluído |
| **2** | [#2](https://github.com/nova-esperanca-angola/website-igreja/issues/2) | Arquitetura da Informação e Estrutura de Rotas PHP (.htaccess) | ✅ Concluído |
| **3** | [#3](https://github.com/nova-esperanca-angola/website-igreja/issues/3) | Guia de Estilo Visual e Layout Mobile-First com Tailwind CSS | ✅ Concluído |
| **4** | [#4](https://github.com/nova-esperanca-angola/website-igreja/issues/4) | Produção de Textos Institucionais e Otimização de Imagens (WebP) | ✅ Concluído |
| **5** | [#5](https://github.com/nova-esperanca-angola/website-igreja/issues/5) | Implementação dos Templates Modulares em PHP 8.2+ | ✅ Concluído |
| **6** | [#6](https://github.com/nova-esperanca-angola/website-igreja/issues/6) | Testes de Performance em Rede Móvel 3G e Validação PHP 8.x | ⏳ A Iniciar |
| **7** | [#7](https://github.com/nova-esperanca-angola/website-igreja/issues/7) | Setup de Deploy Automatizado no hPanel da Hostinger e SSL | ✅ Concluído |

---

## 📖 Documentação do Projeto

### Fase 1 — Levantamento de Requisitos
- [Especificação de Requisitos e Identidade Institucional](docs/requisitos-institucionais.md)
- [Base Canônica de Dados Institucionais (JSON)](docs/dados-institucionais.json)

### Fase 2 — Arquitetura da Informação e Rotas PHP
- [Arquitetura da Informação, Sitemap e Estrutura de Rotas PHP (.htaccess)](docs/arquitetura-informacao.md)
- [Catálogo Canônico de Rotas](src/Config/routes.php)

### Fase 3 — Design & UI
- [Guia de Estilo Visual, Paleta, Tipografia e Wireframes](docs/guia-de-estilo.md)
- [Wireframes de Alta Fidelidade (página viva)](docs/design/guia-de-estilo.html)
- [Tokens Tailwind CSS v4](resources/css/app.css)

### Fase 4 — Conteúdo e Imagens
- [Textos Institucionais, Norma Ortográfica e Fotografias WebP](docs/conteudo-institucional.md)
- [Manifesto das Fotografias](resources/imagens/manifesto.json)

### Fase 5 — Templates Modulares PHP
- [Partials: cabeçalho, navegação, rodapé e componentes](src/Views/partials/)
- [Contacto por WhatsApp sem formulário](src/Support/WhatsApp.php) (a igreja não tem e-mail)

### Fase 7 — Deploy Hostinger e SEO
- [Deploy automatizado, SSL, Open Graph, sitemap/robots](docs/deploy-hostinger.md)
- Produção: [https://imne.ao](https://imne.ao/)
- Workflow: [`.github/workflows/ci-deploy.yml`](.github/workflows/ci-deploy.yml)

---

## 🚀 Execução Local e Testes (PHP 8.2+)

```bash
# Instalar dependências de desenvolvimento (PHPUnit)
composer install

# Executar suíte de testes automatizados
composer test

# Iniciar servidor local de desenvolvimento (http://127.0.0.1:8080)
composer serve
```

### Build do CSS (Tailwind CSS v4 — apenas em desenvolvimento)

```bash
npm install
npm run build:css   # gera public/assets/css/app.css (versionado no Git)
npm run watch:css   # recompila automaticamente durante o desenvolvimento
```

### Fotografias (WebP ≤ 80 KB)

```bash
composer images -- "<pasta-dos-originais>"   # gera public/assets/img/fotos/*.webp
```

---

## 🤝 Ecossistema Nova Esperança Angola

Este repositório integra a tríade de soluções digitais da organização em Angola:
1. **website-igreja** (Este repositório): Portal institucional da denominação mantenedora.
2. [projeto-social-escola](https://github.com/nova-esperanca-angola/projeto-social-escola): Portal da Escola Cristã Nova Esperança (publicado em [social.imne.ao](https://social.imne.ao/)).
3. [diagnostico-educacional-luanda](https://github.com/nova-esperanca-angola/diagnostico-educacional-luanda): Observatório e pipeline de dados educacionais (Banco Mundial / UNESCO).
