<?php
/**
 * EME Child Theme Functions — Otimizado para alta performance
 */

if (!defined('ABSPATH')) {
    exit;
}

// 0. Dados institucionais em um só lugar (usados por header, footer, shortcodes e JSON-LD).
define('EME_WHATSAPP_NUMERO', '5531984201358');
define('EME_WHATSAPP_EXIBICAO', '(31) 98420-1358');
define('EME_EMAIL_CONTATO', 'contato@escolaeme.com');
define('EME_EMAIL_COORDENACAO', 'coordenacao@escolaeme.com');
define('EME_EMAIL_FINANCEIRO', 'financeiro@escolaeme.com');
define('EME_INSTAGRAM_URL', 'https://www.instagram.com/eme.esperanca/');
define('EME_SYMPLA_URL', 'https://www.sympla.com.br/produtor/escolaeme');
define('EME_EMUSYS_FORM_URL', 'https://web.emusys.com.br/eme/Zm9ybV9sZWFkcy8x');

/**
 * Link do WhatsApp da secretaria com a mensagem já preenchida.
 *
 * @param string $mensagem Texto inicial da conversa (sem codificar).
 * @return string URL (passe por esc_url() ao imprimir).
 */
function eme_wa_link($mensagem = '') {
    $url = 'https://wa.me/' . EME_WHATSAPP_NUMERO;
    return $mensagem !== '' ? $url . '?text=' . rawurlencode($mensagem) : $url;
}

/**
 * Indica se a requisição atual é uma página montada pelos shortcodes do tema
 * (as que constam em eme_seo_pages()), onde o CSS de blocos e do Elementor não é usado.
 *
 * @return bool
 */
function eme_is_theme_page() {
    if (is_404()) {
        return true;
    }
    return function_exists('eme_seo_slug') && isset(eme_seo_pages()[eme_seo_slug()]);
}

// 1. Carregar estilos e scripts do tema com versionamento por modificação de arquivo (filemtime)
add_action('wp_enqueue_scripts', function() {
    $theme_dir = get_stylesheet_directory();
    $theme_uri = get_stylesheet_directory_uri();

    $style_ver  = file_exists($theme_dir . '/style.css') ? filemtime($theme_dir . '/style.css') : '1.1.0';
    $custom_ver = file_exists($theme_dir . '/assets/css/style.css') ? filemtime($theme_dir . '/assets/css/style.css') : '1.1.0';
    $js_ver     = file_exists($theme_dir . '/assets/js/main.js') ? filemtime($theme_dir . '/assets/js/main.js') : '1.1.0';

    // Parent Theme CSS
    wp_enqueue_style('hello-elementor-parent', get_template_directory_uri() . '/style.css', array(), '1.0.0');

    // Fontes: Montserrat e Source Sans 3 ficam no próprio tema (assets/fonts, @font-face em
    // assets/css/style.css). Nenhuma chamada ao Google Fonts.

    // EME Child Styles
    wp_enqueue_style('eme-root-style', $theme_uri . '/style.css', array('hello-elementor-parent'), $style_ver);
    wp_enqueue_style('eme-custom-style', $theme_uri . '/assets/css/style.css', array('eme-root-style'), $custom_ver);

    // EME Main JS (carregado no footer)
    wp_enqueue_script('eme-main-js', $theme_uri . '/assets/js/main.js', array('jquery'), $js_ver, true);

    // PERFORMANCE: Remover fontes Elementor não utilizadas no tema (~800ms de economia)
    wp_dequeue_style('elementor-gf-roboto');
    wp_deregister_style('elementor-gf-roboto');
    wp_dequeue_style('elementor-gf-robotoslab');
    wp_deregister_style('elementor-gf-robotoslab');
    wp_dequeue_style('elementor-gf-opensans');
    wp_deregister_style('elementor-gf-opensans');
    // Montserrat já é carregado pelo nosso eme-fonts, remover duplicata Elementor
    wp_dequeue_style('elementor-gf-montserrat');
    wp_deregister_style('elementor-gf-montserrat');

    // PERFORMANCE + ERRO JS: as páginas são montadas por shortcode, não pelo Elementor.
    // O JS do Elementor no front só gera peso e o erro "elementorFrontendConfig is not defined"
    // (o LiteSpeed combina o script antes da configuração inline). Fica ativo no editor/preview.
    if (!eme_is_elementor_editing()) {
        foreach (array('elementor-frontend', 'elementor-frontend-modules', 'elementor-webpack-runtime', 'elementor-waypoints', 'elementor-dialog') as $handle) {
            wp_dequeue_script($handle);
        }

        // Nas páginas do tema, o CSS de blocos do WordPress e o do Elementor (Kit com Roboto e
        // cores padrão, ~40 KB inline) não estilizam nada: o HTML vem dos shortcodes.
        if (eme_is_theme_page()) {
            foreach (array('wp-block-library', 'wp-block-library-theme', 'global-styles', 'classic-theme-styles') as $handle) {
                wp_dequeue_style($handle);
            }
            remove_action('wp_footer', 'wp_enqueue_global_styles', 1);
        }
    }
}, 9999);

// O Elementor volta a enfileirar o próprio CSS depois do wp_enqueue_scripts (e como dependência
// de outros estilos), então tirar da fila não basta: os handles saem na hora da impressão.
add_filter('print_styles_array', function($handles) {
    if (is_admin() || eme_is_elementor_editing() || !eme_is_theme_page()) {
        return $handles;
    }
    return array_values(array_filter((array) $handles, function($handle) {
        return strpos($handle, 'elementor-') !== 0;
    }));
});

// Pré-carrega as duas fontes usadas acima da dobra (títulos e corpo).
add_action('wp_head', function() {
    $fonts = get_stylesheet_directory_uri() . '/assets/fonts/';
    foreach (array('montserrat-latin-variable.woff2', 'source-sans-3-latin-variable.woff2') as $file) {
        echo '<link rel="preload" href="' . esc_url($fonts . $file) . '" as="font" type="font/woff2" crossorigin />' . "\n";
    }
}, 1);

// Limpeza do <head>: sem blog, os feeds não têm uso; versão do WordPress e atalhos de edição remota não devem aparecer.
add_action('after_setup_theme', function() {
    remove_action('wp_head', 'feed_links', 2);
    remove_action('wp_head', 'feed_links_extra', 3);
    remove_action('wp_head', 'rsd_link');
    remove_action('wp_head', 'wlwmanifest_link');
    remove_action('wp_head', 'wp_generator');
    remove_action('wp_head', 'wp_shortlink_wp_head', 10);
    remove_action('template_redirect', 'wp_shortlink_header', 11);
});

// Segurança: arquivos de autor revelam o login dos usuários (/?author=1 -> /author/<login>/).
add_action('template_redirect', function() {
    if (is_author()) {
        wp_safe_redirect(home_url('/'), 301);
        exit;
    }
}, 1);

// Segurança: cabeçalhos HTTP básicos em todas as respostas do front.
add_action('send_headers', function() {
    if (is_admin() || headers_sent()) {
        return;
    }
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('X-Frame-Options: SAMEORIGIN');
    if (is_ssl()) {
        header('Strict-Transport-Security: max-age=31536000');
    }
});

/**
 * Indica se a requisição atual é o editor/preview do Elementor (onde o JS dele é necessário).
 *
 * @return bool
 */
function eme_is_elementor_editing() {
    if (is_admin() || isset($_GET['elementor-preview']) || isset($_GET['elementor_library'])) {
        return true;
    }
    return is_user_logged_in() && isset($_GET['action']) && $_GET['action'] === 'elementor';
}

// Impede o Elementor de imprimir Google Fonts próprias (Roboto, Roboto Slab, Open Sans, Montserrat
// com todos os pesos). O tema já carrega Montserrat + Source Sans 3.
add_filter('elementor/frontend/print_google_fonts', '__return_false');

// 2. Preconnect para Google Fonts (declarado apenas no header.php — evitar duplicação)

// 3. Desativar o cabeçalho nativo do Hello Elementor para evitar duplicação de título/logo
add_action('after_setup_theme', function() {
    remove_action('hello_elementor_header_display', 'hello_elementor_header_display');
}, 100);

// 4. Carregar os shortcodes em uso (lista explícita: arquivos legados que ainda existam no
// servidor, como aulas.php e blog.php, não são carregados e não causam colisão de nomes).
$eme_shortcodes = array('amigos', 'contato', 'cursos', 'estudio', 'eventos', 'faq', 'galeria', 'home', 'politicas', 'professores', 'projetos', 'quemsomos');
foreach ($eme_shortcodes as $eme_shortcode) {
    $eme_file = get_stylesheet_directory() . '/shortcodes/' . $eme_shortcode . '.php';
    if (file_exists($eme_file)) {
        require_once $eme_file;
    }
}
unset($eme_shortcodes, $eme_shortcode, $eme_file);

// 5. Formulários de contato: Home e /contato usam o formulário do Emusys (iframe).
// O antigo handler AJAX eme_submit_contact foi removido.

// Forçar e-mail remetente oficial contato@escolaeme.com para todas as mensagens de sistema
add_filter('wp_mail_from', function($original_email) {
    return EME_EMAIL_CONTATO;
});
add_filter('wp_mail_from_name', function($original_name) {
    return 'Escola de Música Esperança — EME';
});

// 6. SEO: descrição, OpenGraph por página e dados estruturados (Schema.org)

/**
 * Dados de SEO por slug de página: título da aba (`tab`, curto: até ~22 caracteres para não ser cortado),
 * título completo para compartilhamento (`title`) e descrição para OpenGraph e fallback de meta description.
 *
 * @return array<string, array{tab: string, title: string, desc: string}>
 */
function eme_seo_pages() {
    return array(
        'home'          => array('tab' => 'Escola de Música em BH', 'title' => 'Escola de Música Esperança — EME', 'desc' => 'Aulas de música em Belo Horizonte (Padre Eustáquio): violão, piano, canto, bateria, cordas e musicalização infantil, para crianças, jovens e adultos.'),
        'quem-somos'    => array('tab' => 'Quem somos — EME', 'title' => 'Quem Somos — EME', 'desc' => 'Conheça a história, a missão e a proposta pedagógica da Escola de Música Esperança, em Belo Horizonte.'),
        'aulas'         => array('tab' => 'Aulas de música em BH', 'title' => 'Aulas de música em Belo Horizonte — EME', 'desc' => 'Violão, guitarra, piano, canto, bateria, violino, contrabaixo, sopros, musicalização infantil e prática de banda na EME.'),
        'professores'   => array('tab' => 'Professores — EME', 'title' => 'Professores de música — EME', 'desc' => 'Conheça os professores da EME: músicos com formação acadêmica e experiência em palco, orquestras e estúdio.'),
        'eventos'       => array('tab' => 'Eventos — EME', 'title' => 'Eventos e recitais — EME', 'desc' => 'Recitais, Casa Aberta e workshops da Escola de Música Esperança, em Belo Horizonte.'),
        'projetos'      => array('tab' => 'Projetos — EME', 'title' => 'Projetos — EME', 'desc' => 'Projetos da Escola de Música Esperança: Amigos da EME (bolsas de estudo) e Estúdio de ensaio e gravação.'),
        'amigos-da-eme' => array('tab' => 'Amigos da EME', 'title' => 'Amigos da EME — bolsas de música', 'desc' => 'Apoie o Amigos da EME e ajude a oferecer bolsas de estudo em música para crianças e jovens em Belo Horizonte.'),
        'estudio'       => array('tab' => 'Estúdio — EME', 'title' => 'Estúdio de ensaio e gravação — EME', 'desc' => 'Estúdio da EME para ensaios e gravações no bairro Padre Eustáquio, em Belo Horizonte.'),
        'galeria'       => array('tab' => 'Galeria — EME', 'title' => 'Galeria — EME', 'desc' => 'Fotos e vídeos das aulas, recitais, workshops e do espaço da Escola de Música Esperança.'),
        'faq'           => array('tab' => 'Dúvidas — EME', 'title' => 'Perguntas frequentes — EME', 'desc' => 'Tire suas dúvidas sobre aulas, modalidades, horários, matrícula, bolsas e mensalidades da EME.'),
        'contato'       => array('tab' => 'Contato — EME', 'title' => 'Contato — EME', 'desc' => 'Fale com a EME: Rua Bonaparte, 86, Padre Eustáquio, Belo Horizonte. WhatsApp (31) 98420-1358.'),
        'politicas'     => array('tab' => 'Privacidade — EME', 'title' => 'Política de privacidade — EME', 'desc' => 'Como a Escola de Música Esperança coleta, usa e protege seus dados pessoais, conforme a LGPD.'),
    );
}

/**
 * Retorna o slug da página atual em eme_seo_pages() ('home' na inicial, '' fora de páginas).
 *
 * @return string
 */
function eme_seo_slug() {
    if (is_front_page() || is_home()) {
        return 'home';
    }
    return is_page() ? (string) get_post_field('post_name', get_queried_object_id()) : '';
}

/**
 * Retorna título, descrição, URL e imagem de compartilhamento da página atual.
 *
 * @return array{title: string, desc: string, url: string, image: string}
 */
function eme_seo_current() {
    $pages = eme_seo_pages();
    $slug  = eme_seo_slug();
    $data  = isset($pages[$slug]) ? $pages[$slug] : array(
        'title' => wp_get_document_title(),
        'desc'  => $pages['home']['desc'],
    );

    $url = is_front_page() ? home_url('/') : (is_singular() ? get_permalink() : home_url(add_query_arg(array(), $GLOBALS['wp']->request ?? '')));

    $image = '';
    if (is_singular() && has_post_thumbnail()) {
        $image = get_the_post_thumbnail_url(null, 'large');
    }
    if (!$image) {
        $image = EME_SHARE_IMAGE;
    }

    return array('title' => $data['title'], 'desc' => $data['desc'], 'url' => $url, 'image' => $image);
}

// Imagem padrão de compartilhamento (trocar por uma foto real 1200x630 quando houver).
if (!defined('EME_SHARE_IMAGE')) {
    define('EME_SHARE_IMAGE', 'https://escolaeme.com/wp-content/uploads/2026/08/eme-horizontal-verde-renovo-scaled-e1787075643364.png');
}

// Captura o <head> para não duplicar a meta description: se um plugin de SEO já imprimiu uma,
// ela é mantida e reaproveitada no OpenGraph; senão, o tema imprime a sua.
add_action('wp_head', function() {
    if (!is_admin() && !is_feed()) {
        ob_start();
    }
}, 0);

add_action('wp_head', function() {
    if (is_admin() || is_feed()) {
        return;
    }
    $head = ob_get_clean();
    if ($head === false) {
        return;
    }
    $seo = eme_seo_current();

    // Plugins (Site Kit etc.) também imprimem <meta name="generator"> com a versão: remove.
    $head = preg_replace('/<meta\s+name=["\']generator["\'][^>]*>\s*/i', '', $head);

    $plugin_desc = '';
    if (preg_match('/<meta\s+name=["\']description["\']\s+content=["\']([^"\']*)["\']/i', $head, $m)) {
        $plugin_desc = html_entity_decode($m[1], ENT_QUOTES, 'UTF-8');
    }
    $desc = $plugin_desc !== '' ? $plugin_desc : $seo['desc'];

    echo $head; // phpcs:ignore WordPress.Security.EscapeOutput -- saída original do wp_head.

    if ($plugin_desc === '') {
        echo '<meta name="description" content="' . esc_attr($desc) . '" />' . "\n";
    }
    if (is_search() || is_404()) {
        return;
    }
    ?>
    <meta property="og:site_name" content="Escola de Música Esperança — EME" />
    <meta property="og:locale" content="pt_BR" />
    <meta property="og:type" content="website" />
    <meta property="og:title" content="<?php echo esc_attr($seo['title']); ?>" />
    <meta property="og:description" content="<?php echo esc_attr($desc); ?>" />
    <meta property="og:url" content="<?php echo esc_url($seo['url']); ?>" />
    <meta property="og:image" content="<?php echo esc_url($seo['image']); ?>" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="<?php echo esc_attr($seo['title']); ?>" />
    <meta name="twitter:description" content="<?php echo esc_attr($desc); ?>" />
    <meta name="twitter:image" content="<?php echo esc_url($seo['image']); ?>" />
    <?php
    eme_print_schema();
}, PHP_INT_MAX);

/**
 * Imprime o JSON-LD: site + escola (endereço, contato, horário) em todas as páginas e FAQPage no /faq.
 */
function eme_print_schema() {
    $logo = 'https://escolaeme.com/wp-content/uploads/2026/08/eme-horizontal-verde-renovo-scaled-e1787075643364.png';
    $graph = array(
        array(
            '@type'         => 'WebSite',
            '@id'           => home_url('/#website'),
            'name'          => 'Escola de Música Esperança',
            'alternateName' => array('EME', 'Escola EME'),
            'url'           => home_url('/'),
            'inLanguage'    => 'pt-BR',
            'publisher'     => array('@id' => home_url('/#escola')),
        ),
        array(
            '@type'     => array('EducationalOrganization', 'LocalBusiness'),
            '@id'       => home_url('/#escola'),
            'name'      => 'Escola de Música Esperança — EME',
            'url'       => home_url('/'),
            'logo'      => $logo,
            'image'     => $logo,
            'telephone' => '+' . EME_WHATSAPP_NUMERO,
            'email'     => EME_EMAIL_CONTATO,
            'address'   => array(
                '@type'           => 'PostalAddress',
                'streetAddress'   => 'Rua Bonaparte, 86',
                'addressLocality' => 'Belo Horizonte',
                'addressRegion'   => 'MG',
                'postalCode'      => '30720-070',
                'addressCountry'  => 'BR',
            ),
            'areaServed'                => 'Belo Horizonte',
            'openingHoursSpecification' => array(
                '@type'     => 'OpeningHoursSpecification',
                'dayOfWeek' => array('Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'),
                'opens'     => '08:00',
                'closes'    => '22:00',
            ),
            'sameAs'         => array(EME_INSTAGRAM_URL, EME_SYMPLA_URL),
            'parentOrganization' => array('@type' => 'Organization', 'name' => 'Igreja Esperança'),
        ),
    );

    if (is_page('faq') && function_exists('eme_get_faqs')) {
        $questions = array();
        foreach (eme_get_faqs() as $faq) {
            $questions[] = array(
                '@type'          => 'Question',
                'name'           => $faq['pergunta'],
                'acceptedAnswer' => array('@type' => 'Answer', 'text' => $faq['resposta']),
            );
        }
        $graph[] = array('@type' => 'FAQPage', 'mainEntity' => $questions);
    }

    echo '<script type="application/ld+json">' . wp_json_encode(array('@context' => 'https://schema.org', '@graph' => $graph), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
}

// Remove o login de usuários do sitemap público (/author/...).
add_filter('wp_sitemaps_add_provider', function($provider, $name) {
    return $name === 'users' ? false : $provider;
}, 10, 2);

// 7. Nome e descrição do site: configurados uma vez em Configurações > Geral
// ("Escola de Música Esperança — EME" / "Arte, Fé e Excelência no Ensino Musical em Belo Horizonte").

// 8. Título curto na aba do navegador (também usado pelo Google): vem de `tab` em eme_seo_pages();
// páginas fora da lista usam "Página — EME".
add_filter('document_title_parts', function($title) {
    $pages = eme_seo_pages();
    $slug  = eme_seo_slug();
    if (isset($pages[$slug])) {
        return array('title' => $pages[$slug]['tab']);
    }
    $page_title = isset($title['title']) ? trim($title['title']) : '';
    // Títulos de SEO que já terminam com a marca ("... | EME") não recebem "— EME" de novo.
    $page_title = preg_replace('/\s*[|\-–—]\s*EME$/u', '', $page_title);
    return array('title' => $page_title, 'site' => 'EME');
}, 99999);

// 9. Separador de título: usar "—" em vez do "|" padrão
add_filter('document_title_separator', function($sep) {
    return '—';
}, 99999);

/**
 * 10. Helper Global: Retorna ícone SVG autêntico para cada instrumento/categoria musical.
 *
 * @param string $key Identificador ou nome do instrumento/categoria
 * @param int $size Tamanho em pixels (padrão 36)
 * @return string Código SVG
 */
function eme_get_instrument_svg($key, $size = 36) {
    $s = intval($size);
    $k = strtolower(trim($key));

    // Teclas / Piano
    if (strpos($k, 'piano') !== false || strpos($k, 'tecla') !== false) {
        return '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2"></rect><line x1="6" y1="4" x2="6" y2="20"></line><line x1="10" y1="4" x2="10" y2="20"></line><line x1="14" y1="4" x2="14" y2="20"></line><line x1="18" y1="4" x2="18" y2="20"></line><polygon points="4.5,4 7.5,4 7.5,12 4.5,12" fill="currentColor"></polygon><polygon points="8.5,4 11.5,4 11.5,12 8.5,12" fill="currentColor"></polygon><polygon points="14.5,4 17.5,4 17.5,12 14.5,12" fill="currentColor"></polygon></svg>';
    }

    // Violino / Violoncelo
    if (strpos($k, 'violino') !== false || strpos($k, 'violoncelo') !== false || strpos($k, 'cello') !== false) {
        return '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 2h4"></path><line x1="11" y1="2" x2="11" y2="5.5"></line><line x1="13" y1="2" x2="13" y2="5.5"></line><path d="M9.5 5.5c-1.8 0-3 1.2-3 2.8 0 1.2.6 2 1.5 2.5-1.2.6-2 1.7-2 3.2 0 2.5 2.5 4.5 6 4.5s6-2 6-4.5c0-1.5-.8-2.6-2-3.2.9-.5 1.5-1.3 1.5-2.5 0-1.6-1.2-2.8-3-2.8"></path><path d="M10.2 11c-.4.8-.4 1.8.2 2.5"></path><path d="M13.8 11c.4.8.4 1.8-.2 2.5"></path><line x1="12" y1="5.5" x2="12" y2="18.5"></line><line x1="3" y1="21.5" x2="21" y2="2.5" stroke-width="1.2" stroke-dasharray="2 2"></line></svg>';
    }

    // Contrabaixo (Acústico e Elétrico) -> Clave de Fá clássica
    if (strpos($k, 'baixo') !== false || strpos($k, 'contrabaixo') !== false) {
        return '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="8.5" cy="7.5" r="2.5" fill="currentColor"></circle><path d="M8.5 10c0 0 2.5-.8 4.5-.8 3.5 0 6 2.5 6 6 0 4-3 6.8-6.5 6.8-3.2 0-5-1.8-5-3.8 0-1.5 1-2.5 2.5-2.5 1.2 0 2 .8 2 2 0 1-.8 1.8-1.8 1.8"></path><circle cx="19" cy="6.5" r="1.3" fill="currentColor"></circle><circle cx="19" cy="11.5" r="1.3" fill="currentColor"></circle></svg>';
    }

    // Bateria / Percussão / Ritmo -> Caixa de bateria com baquetas
    if (strpos($k, 'bateria') !== false || strpos($k, 'ritmo') !== false || strpos($k, 'percuss') !== false) {
        return '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><ellipse cx="12" cy="9.5" rx="8" ry="3.5"></ellipse><path d="M4 9.5v6c0 1.93 3.58 3.5 8 3.5s8-1.57 8-3.5v-6"></path><line x1="7" y1="12.5" x2="7" y2="17.8"></line><line x1="12" y1="13" x2="12" y2="19"></line><line x1="17" y1="12.5" x2="17" y2="17.8"></line><line x1="3" y1="4" x2="8.5" y2="8.5"></line><line x1="21" y1="4" x2="15.5" y2="8.5"></line></svg>';
    }

    // Canto / Voz / Coral -> Microfone de estúdio
    if (strpos($k, 'canto') !== false || strpos($k, 'voz') !== false || strpos($k, 'coral') !== false) {
        return '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="9" y="2" width="6" height="11" rx="3"></rect><path d="M5 10a7 7 0 0 0 14 0"></path><line x1="12" y1="17" x2="12" y2="22"></line><line x1="8" y1="22" x2="16" y2="22"></line></svg>';
    }

    // Sopros / Flauta / Saxofone
    if (strpos($k, 'sopro') !== false || strpos($k, 'flauta') !== false || strpos($k, 'sax') !== false) {
        return '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 3v8a5 5 0 0 0 5 5h1a4 4 0 0 0 4-4v-3l4-2v6a5 5 0 0 1-5 5h-2a7 7 0 0 1-7-7V3h4z"></path><circle cx="9.5" cy="7.5" r="0.9" fill="currentColor"></circle><circle cx="9.5" cy="10.5" r="0.9" fill="currentColor"></circle><circle cx="9.5" cy="13.5" r="0.9" fill="currentColor"></circle></svg>';
    }

    // Musicalização Infantil -> Xilofone com baqueta
    if (strpos($k, 'infantil') !== false || strpos($k, 'musicaliz') !== false) {
        return '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="14" width="3.5" height="7" rx="1"></rect><rect x="8" y="11" width="3.5" height="10" rx="1"></rect><rect x="13" y="8" width="3.5" height="13" rx="1"></rect><rect x="18" y="5" width="3.5" height="16" rx="1"></rect><line x1="2" y1="6" x2="19" y2="2"></line><circle cx="19" cy="2" r="1.8" fill="currentColor"></circle></svg>';
    }

    // Prática de Banda / Coletiva / Conjunto
    if (strpos($k, 'banda') !== false || strpos($k, 'coletiva') !== false || strpos($k, 'conjunto') !== false) {
        return '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18V5l12-2v13"></path><circle cx="6" cy="18" r="3"></circle><circle cx="18" cy="16" r="3"></circle><line x1="3" y1="7" x2="6" y2="7"></line><line x1="2" y1="10" x2="5" y2="10"></line></svg>';
    }

    // Teoria / Harmonia / Percepção -> Caderno / Partitura
    if (strpos($k, 'teoria') !== false || strpos($k, 'harmonia') !== false || strpos($k, 'percep') !== false) {
        return '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path><path d="M10 11V7l5-1.2v4.2"></path><circle cx="9" cy="11" r="1.3" fill="currentColor"></circle><circle cx="14" cy="10" r="1.3" fill="currentColor"></circle></svg>';
    }

    // Padrão: Violão / Guitarra / Cordas
    return '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="15" r="2" fill="currentColor"></circle><path d="M10 2.5h4"></path><line x1="11" y1="2.5" x2="11" y2="6"></line><line x1="13" y1="2.5" x2="13" y2="6"></line><path d="M9.5 6c-2 0-3.5 1.5-3.5 3.5 0 1.5.8 2.5 1.8 3.2-1.5.8-2.3 2.2-2.3 3.8 0 2.8 2.8 5 6.5 5s6.5-2.2 6.5-5c0-1.6-.8-3-2.3-3.8 1-.7 1.8-1.7 1.8-3.2 0-2-1.5-3.5-3.5-3.5"></path><line x1="10" y1="19.5" x2="14" y2="19.5"></line></svg>';
}






/**
 * 11. Converte a URL de uma imagem da Biblioteca de Mídia na URL de um tamanho menor gerado pelo
 * WordPress (ex.: "medium", até 300 px). Se a imagem não estiver na biblioteca, devolve a URL original.
 *
 * @param string $url  URL do arquivo enviado (pode ser a versão "-scaled").
 * @param string $size Tamanho registrado no WordPress.
 * @return string
 */
function eme_sized_image_url($url, $size = 'medium') {
    $id = eme_attachment_id($url);
    if ($id) {
        $sized = wp_get_attachment_image_url($id, $size);
        if ($sized) {
            return $sized;
        }
    }
    return $url;
}

/**
 * ID do anexo de uma URL da Biblioteca de Mídia (0 se não existir), com cache por requisição.
 *
 * @param string $url URL do arquivo enviado.
 * @return int
 */
function eme_attachment_id($url) {
    static $cache = array();
    if (!isset($cache[$url])) {
        $cache[$url] = (int) attachment_url_to_postid($url);
    }
    return $cache[$url];
}

/**
 * Atributos srcset/sizes de uma imagem da Biblioteca de Mídia, para o navegador baixar a versão
 * do tamanho em que a foto aparece (celular não precisa do arquivo de 768 px).
 * Devolve string vazia se a imagem não estiver na biblioteca.
 *
 * @param string $url   URL do arquivo enviado.
 * @param string $sizes Valor do atributo sizes (largura ocupada na tela).
 * @return string Atributos já escapados, com espaço inicial.
 */
function eme_img_srcset($url, $sizes) {
    $id = eme_attachment_id($url);
    $srcset = $id ? wp_get_attachment_image_srcset($id, 'medium_large') : '';
    if (!$srcset) {
        return '';
    }
    // Nunca oferecer arquivos maiores que o de 768 px usado como src (telas de alta densidade
    // escolheriam o original e a página ficaria mais pesada do que é hoje).
    $candidatos = array_filter(explode(', ', $srcset), function($c) {
        return preg_match('/ (\d+)w$/', $c, $m) && (int) $m[1] <= 768;
    });
    if (count($candidatos) < 2) {
        return '';
    }
    $srcset = implode(', ', $candidatos);
    return ' srcset="' . esc_attr($srcset) . '" sizes="' . esc_attr($sizes) . '"';
}

// Miniatura intermediária (480 px) para cards e galeria em celulares. Vale para novos envios;
// as fotos já enviadas precisam ter as miniaturas regeneradas para ganhar este tamanho.
add_action('after_setup_theme', function() {
    add_image_size('eme-thumb', 480, 0, false);
});

/**
 * 12. Tag do contêiner de conteúdo aberto no header.php e fechado no footer.php.
 * Nas páginas do tema (shortcodes e 404 próprio) é o <main>; nos templates do tema pai, que já
 * têm o próprio <main>, vira <div> para não haver dois landmarks principais.
 *
 * @return string "main" ou "div"
 */
function eme_main_tag() {
    return (is_front_page() || is_page() || is_404()) ? 'main' : 'div';
}

/**
 * 13. Tags do Google: o site não exibe anúncios e o Analytics já é enviado pelo MonsterInsights
 * (G-FVYX2L1QW7). A tag do Site Kit (GT-5TJM2963) aponta para a mesma propriedade e duplicava as visitas.
 * O Site Kit continua no painel para Search Console e relatórios.
 */
add_filter('googlesitekit_adsense_tag_blocked', '__return_true');
add_filter('googlesitekit_analytics-4_tag_blocked', '__return_true');
