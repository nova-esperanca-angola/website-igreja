# Deploy Hostinger e SEO de Produção (WDLC Fase 7)

**Issue:** [#7](https://github.com/nova-esperanca-angola/website-igreja/issues/7)  
**Domínio de produção:** `https://imne.ao`  
**Servidor:** Hostinger shared (`Host Hostinger` em `~/.ssh/config` — `u451023057@185.211.7.156:65002`)

## Contexto / problema

O portal institucional da IMNE está pronto em PHP 8.2+, mas `imne.ao` ainda serve a página padrão da Hostinger. É preciso publicar o site sob HTTPS, automatizar o deploy a cada push em `main`, e completar metadados de partilha (Open Graph) e descoberta (`sitemap.xml` / `robots.txt`).

## Objetivo

- Site público em `https://imne.ao` sem alertas de certificado.
- Deploy automatizado via GitHub Actions → SSH → `git pull` no servidor (mesmo padrão de `social.imne.ao`).
- Partilha rica no WhatsApp/Facebook e indexação com sitemap/robots.

## Escopo

- Layout no servidor: clone em `domains/imne.ao/website-igreja` + symlink `public_html` → `website-igreja/public`.
- Script `/home/u451023057/scripts/deploy_website_igreja.sh`.
- Workflow `.github/workflows/ci-deploy.yml` (PHPUnit + deploy em push `main`).
- HTTPS forçado e compressão Gzip/Deflate em `public/.htaccess`.
- Meta tags Open Graph no layout base; `site_url` canónico em `src/Config/app.php`.
- `public/robots.txt`, `public/sitemap.xml`, imagem OG em `public/assets/img/og-default.jpg`.

## Fora de escopo

- Migração de DNS ou compra de domínio.
- CDN externa além do hCDN da Hostinger.
- Formulários, CMS ou e-mail (contacto continua só por WhatsApp).
- Build de Node no servidor (CSS já versionado em `public/assets/css/app.css`).

## Critérios de aceite

- [ ] `https://imne.ao/` devolve HTML do portal (não a página padrão Hostinger).
- [ ] `http://imne.ao/` redireciona para HTTPS (CDN e/ou `.htaccess`).
- [ ] Cabeçalhos de resposta incluem compressão (`Content-Encoding: gzip` ou equivalente) para HTML/CSS quando o cliente aceita.
- [ ] HTML inclui `og:title`, `og:description`, `og:image`, `og:url` com URLs absolutas `https://imne.ao/...`.
- [ ] `https://imne.ao/robots.txt` e `https://imne.ao/sitemap.xml` acessíveis.
- [ ] Push em `main` dispara o workflow; job de deploy chama o script SSH na Hostinger.
- [ ] `composer test` passa localmente (inclui asserts de Fase 7).

## Contratos

| Item | Valor |
| --- | --- |
| URL canónica | `https://imne.ao` |
| DocumentRoot efectivo | symlink `public_html` → `website-igreja/public` |
| Secret GitHub | `HOSTINGER_SSH_KEY` (chave privada com acesso SSH ao hosting) |
| Defaults SSH | host `185.211.7.156`, user `u451023057`, port `65002` |
| Imagem OG | `https://imne.ao/assets/img/og-default.jpg` (JPG ≤ 300 KB, 1200×630 aprox.) |

## Riscos / premissas

- O certificado SSL Let's Encrypt já está activo no hPanel para `imne.ao` (HTTP→HTTPS 301 observado).
- O repositório é público; `git pull` via HTTPS no servidor não exige credenciais GitHub.
- O PHP embutido local (`composer serve`) ignora `.htaccess`; forçar HTTPS no `.htaccess` não quebra o desenvolvimento local.
- Sem o secret `HOSTINGER_SSH_KEY`, o job de deploy termina com aviso e exit 0 (igual ao portal da escola).
