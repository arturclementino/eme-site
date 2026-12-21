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
- `functions.php`: enfileira CSS/JS com versão por `filemtime()`; remove fontes e header do Elementor;
  carrega **todos** os `shortcodes/*.php` via `glob()` (ordem alfabética); AJAX `eme_submit_contact`;
  OpenGraph + JSON-LD; títulos curtos das abas.
- `page-<slug>.php` renderiza o shortcode da página e ignora o conteúdo do Elementor. `page.php` é o fallback por slug.
- `header.php` (menu, dropdown Projetos) e `footer.php` (3 colunas, modal LGPD global, botão WhatsApp, back-to-top).
- `assets/css/style.css`: design system (tokens em `:root`). `assets/js/main.js`: menu, filtros, FAQ, reveal, LGPD, toast.

| Página | Slug | Shortcode | Arquivo |
|---|---|---|---|
| Início | `/` | `[eme_home]` | `shortcodes/home.php` |
| Quem Somos | `/quem-somos` | `[eme_quemsomos]` | `shortcodes/quemsomos.php` |
| Aulas | `/aulas` | `[eme_cursos]` | `shortcodes/cursos.php` |
| Professores (21) | `/professores` | `[eme_professores]` | `shortcodes/professores.php` |
| Eventos | `/eventos` | `[eme_eventos]` | `shortcodes/eventos.php` |
| Projetos | `/projetos` | `[eme_projetos]` | `shortcodes/projetos.php` |
| Amigos da EME | `/amigos-da-eme` | `[eme_amigos]` | `shortcodes/amigos.php` |
| Estúdio | `/estudio` | `[eme_estudio]` | `shortcodes/estudio.php` |
| Galeria | `/galeria` | `[eme_galeria]` | `shortcodes/galeria.php` |
| FAQ | `/faq` | `[eme_faq]` | `shortcodes/faq.php` |
| Contato | `/contato` | `[eme_contato]` (iframe Emusys) | `shortcodes/contato.php` |

**Colisões conhecidas** (por causa da ordem alfabética do `glob()`):
`[eme_aulas]` está em `aulas.php` e `cursos.php` (vence `cursos.php`); `[eme_projetos]` está em `amigos.php`
e `projetos.php` (vence `projetos.php`). Ao editar, mexa no arquivo que vence ou elimine a duplicata.
Legado: `shortcodes/blog.php` (página removida do menu), `assets/images/logo-eme.png` (não usado).

## Design system (manter)
- Cores: verde-escuro `#0F2E23`, verde `#1B4332`, verde-claro `#2D6A4F`, terracota `#C17B4A`,
  âmbar `#D97706`, âmbar-ouro `#E5A93C`, off-white `#FDFBF7`, grafite `#22252A`. Use as variáveis CSS, não hex soltos.
- Tipografia **100% sans-serif**: `Montserrat` (títulos) e `Source Sans 3` (corpo). **Não** reintroduzir `Cinzel`.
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

## Backlog conhecido (priorizar quando o Artur pedir melhorias)
1. `eme_submit_contact` (form da Home): sem nonce, sem honeypot/rate limit, usa `@wp_mail` e ignora o retorno.
   Avaliar migrar a Home para o iframe Emusys, igual ao `/contato`.
2. `window.emeToast` usa `innerHTML` → trocar por `textContent`.
3. Resolver as colisões de shortcode e completar `page.php` (faltam `politicas`).
4. OpenGraph estático (mesmo título e URL em todas as páginas) → dinamizar por página.
5. Reduzir estilos inline, `<script>` inline nos shortcodes e o uso de `!important`.

`AGENTS.md` e `.agents/rules/` são as regras usadas pela ferramenta anterior (Antigravity). Este arquivo prevalece.
