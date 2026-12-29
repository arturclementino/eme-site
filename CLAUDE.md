# CLAUDE.md — eme-site (Escola de Música Esperança)

Tema filho WordPress do site **https://escolaeme.com/** da Escola de Música Esperança (EME),
projeto do Núcleo de Arte e Música Esperança (NAME) / Igreja Esperança.
Responsável: Artur. Responda sempre em português do Brasil.

## Stack
- Tema filho `Hello Elementor Child EME` (pai: `hello-elementor`). PHP + CSS3 puro + JS vanilla/jQuery.
- **Sem build**: não existe `package.json`, bundler nem TypeScript. Não adicione dependências sem pedir.
- Hospedagem: Hostinger, com LiteSpeed Cache. Repositório: `arturclementino/eme-site` (**público**), branch `main`.
- `.stubs/wordpress.php` existe só para análise estática na IDE: nunca vai para o servidor.

## REGRA CRÍTICA: tema ativo fixo
- O diretório do tema em produção é **`wp-content/themes/eme-child-theme-old-6abacacb3cc53`**.
- **NUNCA** troque, renomeie ou ative outro tema, nem mude `Theme Name`/`Template` no cabeçalho de `style.css`.
  Isso desvincula `theme_mods`, menus e o Elementor Kit do site ao vivo.

## Publicação (o Git NÃO faz deploy automático)
Uma alteração só está concluída depois de: Git + envio à Hostinger + limpeza de cache + validação ao vivo.
**Peça confirmação do Artur antes do `git push` e antes do deploy**: ambos afetam o site público.

1. `git status` e `git diff` para revisar. Adicione arquivos **pelo nome** (nunca `git add .` às cegas).
   `git commit -m "tipo(escopo): descrição"` (ex.: `fix(contato): ...`, `feat(eventos): ...`) → `git push origin main`.
2. Deploy: `node scripts/deploy.js --dry-run` (lista o que será enviado) e depois `node scripts/deploy.js`.
   - Credenciais vêm de `.env` (`HOSTINGER_API_KEY`, `HOSTINGER_FTP_USER`) ou das variáveis
     `TUS_URL`, `TUS_AUTH_KEY`, `TUS_REST_AUTH_KEY` (geradas pelo MCP da Hostinger, se configurado).
   - O script só envia arquivos do tema (lista permitida dentro do script).
3. Limpar o LiteSpeed Cache: MCP da Hostinger (`litespeed-cache-flush`), se disponível; senão pedir ao Artur
   para limpar no hPanel ou no wp-admin (LiteSpeed Cache → Purge All).
4. Validar ao vivo: `curl -s -o /dev/null -w "%{http_code}" "https://escolaeme.com/<pagina>/?nocache=$(date +%s)"`
   e conferir que o conteúdo novo aparece no HTML.

## Arquitetura
- `functions.php`: dados institucionais em constantes (`EME_WHATSAPP_NUMERO`, `EME_EMAIL_*`, `EME_INSTAGRAM_URL`,
  `EME_SYMPLA_URL`, `EME_EMUSYS_FORM_URL`) e `eme_wa_link('mensagem')`: use-os, não escreva o número ou os links à mão.
  Enfileira CSS/JS com versão por `filemtime()`; nas páginas do tema remove o CSS/JS do Elementor e o CSS de blocos;
  carrega os shortcodes da lista `$eme_shortcodes`; meta description/OpenGraph por página + JSON-LD; títulos curtos;
  cabeçalhos de segurança e bloqueio de `/author/`.
- `page.php` renderiza o shortcode pelo slug (mapa `$eme_page_shortcodes`) e ignora o conteúdo do Elementor;
  `front-page.php` é a Home. Página nova = entrada no mapa + em `eme_seo_pages()`.
- `header.php` (menu fixo no código, dropdown Projetos) e `footer.php` (3 colunas, botão WhatsApp, back-to-top).
- `assets/css/style.css`: design system (tokens em `:root`) e `@font-face`. `assets/fonts/`: Montserrat e Source Sans 3
  em `.woff2` (sem Google Fonts). `assets/js/main.js`: menu, filtros, FAQ, reveal, ampliação de fotos, eventos de clique no GA.
- Fotos: `eme_sized_image_url()` + `eme_img_srcset()` (srcset limitado a 768 px).

| Página | Slug | Shortcode | Arquivo |
|---|---|---|---|
| Início | `/` | `[eme_home]` | `shortcodes/home.php` |
| Quem Somos | `/quem-somos` | `[eme_quemsomos]` | `shortcodes/quemsomos.php` |
| Aulas | `/aulas` | `[eme_cursos]` | `shortcodes/cursos.php` |
| Professores (25) | `/professores` | `[eme_professores]` | `shortcodes/professores.php` |
| Eventos | `/eventos` | `[eme_eventos]` | `shortcodes/eventos.php` |
| Projetos | `/projetos` | `[eme_projetos]` | `shortcodes/projetos.php` |
| Amigos da EME | `/amigos-da-eme` | `[eme_amigos]` | `shortcodes/amigos.php` |
| Estúdio | `/estudio` | `[eme_estudio]` | `shortcodes/estudio.php` |
| Galeria | `/galeria` | `[eme_galeria]` | `shortcodes/galeria.php` |
| FAQ | `/faq` | `[eme_faq]` | `shortcodes/faq.php` |
| Contato | `/contato` | `[eme_contato]` (iframe Emusys) | `shortcodes/contato.php` |

Shortcodes novos precisam entrar na lista `$eme_shortcodes` do `functions.php`.
Legado removido do repositório em dez/2026, mas ainda no servidor (o deploy não apaga arquivos): `shortcodes/aulas.php`,
`shortcodes/blog.php`, `assets/images/logo-eme.png` e os antigos `page-<slug>.php`. Apagar pelo Gerenciador de Arquivos.

## Design system (manter)
- Cores: verde-escuro `#0F2E23`, verde `#1B4332`, verde-claro `#2D6A4F`, terracota `#C17B4A`,
  âmbar `#D97706`, âmbar-ouro `#E5A93C`, off-white `#FDFBF7`, grafite `#22252A`. Use as variáveis CSS, não hex soltos.
- Tipografia **100% sans-serif**: `Montserrat` (títulos) e `Source Sans 3` (corpo), servidas de `assets/fonts/`. **Não** reintroduzir `Cinzel` nem Google Fonts.
- **Sem emojis**: ícones SVG inline (helper `eme_get_instrument_svg()` em `functions.php`). Corpo de texto sem excesso de negrito.
- Mobile-first. Não exibir contadores fixos de modalidades ("27 modalidades" foi removido de propósito).

## Dados institucionais
- Endereço: Rua Bonaparte, 86 — Padre Eustáquio, Belo Horizonte/MG — CEP 30720-070. Seg. a sex., 8h às 22h.
- Pilares: Arte • Fé • Excelência.
- WhatsApp: https://wa.me/5531984201358 · Instagram: @eme.esperanca · Sympla: https://www.sympla.com.br/produtor/escolaeme
- E-mails: contato@ (geral/LGPD), coordenacao@ (professores/currículos), financeiro@ (mensalidades) — todos `@escolaeme.com`.
- Leads/matrícula: iframe Emusys `https://web.emusys.com.br/eme/Zm9ybV9sZWFkcy8x`.

## Segurança
- O repositório é **público**: nunca versione `.env`, senhas, tokens, scripts `.ps1`/`.bat` de upload ou dados de alunos.
- Não leia nem exiba o conteúdo de `.env` ou de scripts de upload locais.
- Links `target="_blank"` sempre com `rel="noopener noreferrer"`. Escape a saída com `esc_html`/`esc_url`/`esc_attr`.

## Backlog conhecido
Resolvido em dez/2026: form da Home migrado para o iframe Emusys (handler `eme_submit_contact` removido),
`emeToast` com `textContent`, colisão `eme_projetos`, shortcodes carregados por lista explícita em `functions.php`,
`politicas` no `page.php`, OpenGraph/Twitter por página (`eme_seo_pages()`), JSON-LD da escola + FAQPage.
Também em dez/2026: fontes locais, fotos reais em Home/Eventos/Galeria/Quem Somos/Estúdio, filtro por instrumento em
Professores, ampliação de fotos na Galeria, modal LGPD removido (a política é a página `/politicas`).
Pendente:
1. Fora do tema (wp-admin): desativar os snippets de CSS e o botão de WhatsApp duplicado no WPCode; aviso de cookies
   antes do Analytics; regenerar miniaturas (tamanho `eme-thumb`, 480 px); apagar `readme.html` e os arquivos legados.
2. Conteúdo a confirmar com a coordenação: idade da musicalização (3 ou 4 anos), aulas aos sábados, lista de modalidades
   do FAQ x página Aulas, percentual de bolsas, depoimentos da Home, texto jurídico da política de privacidade.
3. Imagem de compartilhamento 1200×630 (`EME_SHARE_IMAGE`) e foto no hero da Home.
4. Agenda de Eventos e demais dados (professores, galeria) ainda fixos nos shortcodes.
5. Reduzir o uso de `!important` (depende do item 1) e o CSS sem uso (formulários antigos, modal, toast).

`AGENTS.md` e `.agents/rules/` são as regras usadas pela ferramenta anterior (Antigravity). Este arquivo prevalece.
