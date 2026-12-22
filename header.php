<?php
/**
 * Header Template - Hello Elementor Child EME
 */
if (!defined('ABSPATH')) {
    exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="eme-skip-link" href="#eme-conteudo">Pular para o conteúdo</a>

<!-- Header Fixo EME -->
<header class="eme-main-header">
    <div class="eme-container eme-header-container">
        <!-- Marca / Logo -->
        <a href="<?php echo esc_url(home_url('/')); ?>" class="eme-brand" title="Escola de Música Esperança">
            <img src="<?php echo esc_url(eme_sized_image_url('https://escolaeme.com/wp-content/uploads/2026/08/eme-horizontal-verde-renovo-scaled-e1787075643364.png', 'medium_large')); ?>" 
                 alt="Escola de Música Esperança" 
                 class="eme-header-logo"
                 width="256" height="56"
                 decoding="async"
                 fetchpriority="high" />
        </a>

        <!-- Botão Menu Mobile -->
        <button type="button" class="eme-mobile-toggle" aria-label="Abrir menu" aria-expanded="false" aria-controls="eme-main-nav">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <!-- Navegação -->
        <nav class="eme-main-nav" id="eme-main-nav" aria-label="Menu principal">
            <ul class="eme-nav-list">
                <li><a href="<?php echo esc_url(home_url('/')); ?>">Início</a></li>
                <li><a href="<?php echo esc_url(home_url('/quem-somos')); ?>">Quem Somos</a></li>
                <li><a href="<?php echo esc_url(home_url('/aulas')); ?>">Aulas</a></li>
                <li><a href="<?php echo esc_url(home_url('/professores')); ?>">Professores</a></li>
                <li><a href="<?php echo esc_url(home_url('/eventos')); ?>">Eventos</a></li>
                <li class="eme-nav-dropdown">
                    <a href="<?php echo esc_url(home_url('/projetos')); ?>" class="eme-dropdown-link">Projetos</a>
                    <button type="button" class="eme-dropdown-toggle" aria-expanded="false" aria-controls="eme-submenu-projetos" aria-label="Mostrar submenu de Projetos">
                        <svg class="eme-arrow" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"></polyline></svg>
                    </button>
                    <ul class="eme-dropdown-menu" id="eme-submenu-projetos">
                        <li><a href="<?php echo esc_url(home_url('/amigos-da-eme')); ?>">Amigos da EME (Bolsas & Apoio)</a></li>
                        <li><a href="<?php echo esc_url(home_url('/estudio')); ?>">Estúdio & Gravações</a></li>
                    </ul>
                </li>
                <li><a href="<?php echo esc_url(home_url('/galeria')); ?>">Galeria</a></li>
                <li><a href="<?php echo esc_url(home_url('/faq')); ?>">FAQ</a></li>
                <li><a href="<?php echo esc_url(home_url('/contato')); ?>">Contato</a></li>
            </ul>
        </nav>
    </div>
</header>
<div class="eme-header-spacer"></div>
<?php $eme_main_tag = eme_main_tag(); ?>
<<?php echo $eme_main_tag; ?> id="eme-conteudo" class="eme-main-content" tabindex="-1">


