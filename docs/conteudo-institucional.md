# Conteúdo Institucional e Imagens Optimizadas — IMNE

> **WDLC Fase 4** · Issue [#4](https://github.com/nova-esperanca-angola/website-igreja/issues/4) · Português de Angola · WebP ≤ 80 KB

Fonte canónica de todos os textos: [`docs/dados-institucionais.json`](dados-institucionais.json). As páginas lêem este ficheiro através do `PageController` (variável `$dados`).

---

## 1. Estado de aprovação

| Conteúdo | Chave no JSON | Estado |
| :--- | :--- | :--- |
| Mensagem pastoral | `mensagem_pastoral` | ⚠️ **Rascunho**: aguarda revisão e aprovação do Pr. Salvador Adão (`"estado": "rascunho_pendente_aprovacao"`) |
| Declaração de fé | `declaracao_fe` | ⚠️ **Rascunho**: redacção consolidada a partir de `requisitos-institucionais.md` §2; aguarda aprovação pastoral |
| Projecto Missão Integral Angola | `projeto_missao_integral` | Visão e missão parafraseadas da [página do projecto na JAMI](https://jami.com.br/projeto/projeto-missao-integral-angola/) |
| Missão, visão, valores, ministérios | `instituicao`, `ministerios` | Revistos (ortografia e localização) |

Quando o pastor aprovar, alterar `mensagem_pastoral.estado` para `"aprovado"` e registar a data no histórico do commit.

### Âmbito do conteúdo da JAMI
O nome da esposa do pastor, **Juliana**, usado na legenda e no `alt` da foto de família, vem da página da JAMI ("Salvador e Juliana"); a liderança pastoral formal continua a ser exclusivamente o Pr. Salvador Adão.

Por decisão do projecto, da página da JAMI só se usam a **Visão** e a **Missão do Projecto**, em texto próprio (paráfrase) e com ligação para a fonte. O nome da igreja, a liderança (exclusivamente o Pr. Salvador Adão) e a Escola Cristã Nova Esperança mantêm-se conforme os dados canónicos. Nenhuma imagem da JAMI foi copiada.

---

## 2. Norma ortográfica

Angola não ratificou o Acordo Ortográfico de 1990; a norma em vigor é a de **1945** (português europeu). Regras aplicadas aos textos visíveis no site:

| Antes (Brasil / AO90) | Depois (Angola) |
| :--- | :--- |
| ação, atividade, ativo | acção, actividade, activo |
| projeto, trajeto, direto | projecto, trajecto, directo |
| contato | contacto |
| batismo, batistas (adjectivo) | baptismo, baptistas |
| interativo | interactivo |
| equipe | equipa |
| cestas de alimentos | cabazes de alimentos |
| mutirões | campanhas comunitárias |
| acesse (imperativo) | aceda |
| compartilhar | partilhar |

Excepções intencionais:
- **Nomes próprios** brasileiros mantêm a grafia original: *Convenção Batista Nacional (CBN - Brasil)*, *JAMI*, *Diagnóstico Educacional de Luanda* (nome de projecto).
- **URLs e identificadores** não mudam (`/contato`, chaves JSON como `atividades`, `projeto_missao_integral`) para não quebrar rotas nem integrações.
- Referências a **Luanda** como sede da igreja foram corrigidas para **Bairro Kifangondo / Ícolo e Bengo**.

---

## 3. Fotografias

### 3.1 Selecção (5 de 9 recebidas)

| Slug | Original | Uso | Tratamento |
| :--- | :--- | :--- | :--- |
| `templo-sede-fachada` | `WhatsApp Image 2026-12-14 at 16.34.54.jpeg` | Destaque de **Sobre** | Recorte 4:3 que exclui a criança na rua |
| `culto-celebracao-louvor` | `WhatsApp Image 2026-12-14 at 16.42.53.jpeg` | Destaque de **Cultos** | Recorte 3:2 que exclui as meninas de vestido azul (rosto visível) à esquerda e a data gravada; dançarinos desfocados pelo movimento |
| `coral-infantil-celebracao` | `WhatsApp Image 2026-12-14 at 16.34.50 (1).jpeg` | **Início**, bloco "As crianças no centro" | Recorte 3:2 sem a data gravada; crianças de perfil à esquerda desfocadas |
| `coral-das-mamas` | `WhatsApp Image 2026-12-14 at 16.42.51.jpeg` | **Início**, bloco "Uma família para pertencer" | Recorte 8:5 sem a data gravada e sem o excesso de chão; apenas adultos |
| `pastor-salvador-adao-familia` | `WhatsApp Image 2026-12-14 at 16.42.50.jpeg` | **Sobre**, junto à mensagem pastoral | Recorte 4:5 sem parte do tecto; foto de família publicada **com autorização dos pais** para as filhas menores |

Excluídas por mostrarem rostos de menores em primeiro plano: `16.34.50.jpeg`, `16.34.49.jpeg` (mesma cena da `16.42.53`, menos nítida) e `16.34.53.jpeg`. A `16.33.10.jpeg` foi substituída pela `16.42.53.jpeg`, de melhor qualidade.

**Política de imagem:** não publicar rostos reconhecíveis de crianças e adolescentes, salvo autorização expressa dos pais ou responsáveis, registada no campo `autorizacao` do manifesto (caso da família pastoral). Recomenda-se ainda recolher a autorização de uso de imagem dos adultos fotografados.

### 3.2 Pipeline

```bash
composer images -- "D:/Edição de Video/Angola"
# equivalente: php bin/otimizar-imagens.php "<pasta-dos-originais>"
```

- Configuração em [`resources/imagens/manifesto.json`](../resources/imagens/manifesto.json): ficheiro de origem, recorte, zonas a desfocar, `alt` e legenda.
- Saída: `public/assets/img/fotos/{slug}-480.webp` e `{slug}-960.webp`. A qualidade começa em 80 e desce em passos de 5 até o ficheiro ficar ≤ 80 KB (falha abaixo de 40).
- Os originais **não** são versionados.
- Depois de alterar o manifesto, copiar `alt` e `legenda` para `galeria` em `dados-institucionais.json` (o teste `ImagensOtimizadasTest` garante que ambos estão sincronizados).

### 3.3 Pesos obtidos

| Ficheiro | Dimensões | Peso |
| :--- | :---: | ---: |
| `templo-sede-fachada-480.webp` | 480×360 | 9,9 KB |
| `templo-sede-fachada-960.webp` | 960×720 | 30,1 KB |
| `culto-celebracao-louvor-480.webp` | 480×320 | 19,5 KB |
| `culto-celebracao-louvor-960.webp` | 960×640 | 46,5 KB |
| `coral-infantil-celebracao-480.webp` | 480×320 | 20,7 KB |
| `coral-infantil-celebracao-960.webp` | 960×640 | 52,3 KB |
| `coral-das-mamas-480.webp` | 480×300 | 26,8 KB |
| `coral-das-mamas-960.webp` | 960×600 | 72,8 KB |
| `pastor-salvador-adao-familia-480.webp` | 480×600 | 29,6 KB |
| `pastor-salvador-adao-familia-960.webp` | 960×1200 | 66,8 KB |

### 3.4 Carregamento

- `srcset` 480w/960w com `sizes`: um telemóvel descarrega a versão de 480 px.
- `width`/`height` explícitos: sem saltos de layout.
- A página inicial não tem galeria: cada foto acompanha um bloco de texto com ligação (imagem e texto alternados).
- Só a foto principal de **Sobre** (fachada) e de **Cultos** (celebração) carregam de imediato (a foto da família pastoral fica mais abaixo e usa `loading="lazy"`) (`fetchpriority="high"`, ≤ 30 KB); todas as outras usam `loading="lazy"`.
- Carregamento inicial de imagens: **0 KB** em Início, **≤ 30 KB** em Sobre e **≤ 47 KB** em Cultos (limite exigido: 200 KB), verificado em `FrontControllerTest`.

### 3.5 Textos alternativos

Todos os `<img>` têm `alt`: o emblema no cabeçalho é decorativo (`alt=""`, porque o nome da igreja está no texto do link) e as fotografias têm descrições da cena com 15 ou mais caracteres, sem "imagem de".
