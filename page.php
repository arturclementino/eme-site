<?php
/**
 * Template de todas as páginas: renderiza o shortcode do tema correspondente ao slug.
 * Páginas fora do mapa mostram o conteúdo normal do WordPress.
 */

if (!defined('ABSPATH')) {
    exit;
}

$eme_page_shortcodes = array(
    'home'          => 'eme_home',
    'quem-somos'    => 'eme_quemsomos',
    'aulas'         => 'eme_cursos',
    'professores'   => 'eme_professores',
    'eventos'       => 'eme_eventos',
    'projetos'      => 'eme_projetos',
    'amigos-da-eme' => 'eme_amigos',
    'estudio'       => 'eme_estudio',
    'galeria'       => 'eme_galeria',
    'faq'           => 'eme_faq',
    'contato'       => 'eme_contato',
    'politicas'     => 'eme_politicas',
);

get_header();

while (have_posts()) {
    the_post();
    $eme_slug = (string) get_post_field('post_name', get_the_ID());
    if (isset($eme_page_shortcodes[$eme_slug])) {
        echo do_shortcode('[' . $eme_page_shortcodes[$eme_slug] . ']');
    } else {
        the_content();
    }
}

get_footer();
