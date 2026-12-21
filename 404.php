<?php
/**
 * Página 404 da EME: mantém a identidade visual e oferece atalhos.
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>
<section class="eme-hero-sub">
    <div class="eme-container">
        <span class="eme-badge-tag">Erro 404</span>
        <h1 class="eme-hero-title">Página não encontrada</h1>
        <p class="eme-hero-subtitle">O endereço pode ter mudado ou não existe mais. Veja alguns caminhos:</p>
    </div>
</section>
<section class="eme-section">
    <div class="eme-container eme-404-links">
        <a class="eme-btn-primary" href="<?php echo esc_url(home_url('/')); ?>">Página inicial</a>
        <a class="eme-btn-outline" href="<?php echo esc_url(home_url('/aulas/')); ?>">Aulas</a>
        <a class="eme-btn-outline" href="<?php echo esc_url(home_url('/professores/')); ?>">Professores</a>
        <a class="eme-btn-outline" href="<?php echo esc_url(home_url('/contato/')); ?>">Contato</a>
    </div>
</section>
<?php
get_footer();
