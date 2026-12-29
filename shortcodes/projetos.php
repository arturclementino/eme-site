<?php
/**
 * Shortcode Projetos Hub: [eme_projetos]
 * EME - Escola de Música Esperança
 */

if (!defined('ABSPATH')) {
    exit;
}

function eme_shortcode_projetos($atts) {
    ob_start();
    ?>
    <div class="eme-projetos-wrapper">
        <!-- Hero Section -->
        <section class="eme-hero-sub">
            <div class="eme-container">
                <span class="eme-badge-tag">Iniciativas & Impacto</span>
                <h1 class="eme-hero-title">Projetos EME</h1>
                <p class="eme-hero-subtitle">
                    Conheça nossas ações sociais, infraestrutura de gravações e programação cultural voltadas para a transformação comunitária através da música.
                </p>
            </div>
        </section>

        <!-- Grid de Projetos -->
        <section class="eme-section">
            <div class="eme-container">
                <h2 class="eme-sr-only">Nossos projetos</h2>
                <div class="eme-grid-3">
                    
                    <!-- Card 1: Amigos da EME -->
                    <div class="eme-project-card">
                        <img class="eme-project-photo" src="<?php echo esc_url(eme_sized_image_url('https://escolaeme.com/wp-content/uploads/2026/12/eme-recital-jun-conjunto-de-alunos-no-recital-de-junho-de-2026.jpg', 'medium_large')); ?>"<?php echo eme_img_srcset('https://escolaeme.com/wp-content/uploads/2026/12/eme-recital-jun-conjunto-de-alunos-no-recital-de-junho-de-2026.jpg', '(max-width: 768px) 100vw, 380px'); ?> alt="Alunos da EME tocando em conjunto em um recital" width="768" height="512" loading="lazy" decoding="async" />
                        <div class="eme-project-body">
                            <h3>Amigos da EME</h3>
                            <p>
                                Programa de apoio e bolsas de estudo de até 85% para ampliar o acesso à educação musical de qualidade na comunidade.
                            </p>
                        
                        <div class="eme-card-footer">
                            <a href="<?php echo esc_url(home_url('/amigos-da-eme')); ?>" class="eme-btn-outline eme-btn-block">
                                Ver Amigos da EME &rarr;
                            </a>
                        </div>
                    </div>
                    </div>

                    <!-- Card 2: Estúdio EME -->
                    <div class="eme-project-card">
                        <img class="eme-project-photo" src="<?php echo esc_url(eme_sized_image_url('https://escolaeme.com/wp-content/uploads/2026/12/eme-espaco-estudio-de-gravacao-da-eme.jpg', 'medium_large')); ?>"<?php echo eme_img_srcset('https://escolaeme.com/wp-content/uploads/2026/12/eme-espaco-estudio-de-gravacao-da-eme.jpg', '(max-width: 768px) 100vw, 380px'); ?> alt="Estúdio de gravação da EME" width="768" height="512" loading="lazy" decoding="async" />
                        <div class="eme-project-body">
                            <h3>Estúdio & Gravações</h3>
                            <p>
                                Espaço com tratamento acústico e microfonação de ponta para gravação, mixagem, ensaios e produção musical.
                            </p>
                        
                        <div class="eme-card-footer">
                            <a href="<?php echo esc_url(home_url('/estudio')); ?>" class="eme-btn-outline eme-btn-block">
                                Conhecer o Estúdio &rarr;
                            </a>
                        </div>
                    </div>
                    </div>

                    <!-- Card 3: Eventos & Recitais -->
                    <div class="eme-project-card">
                        <img class="eme-project-photo" src="<?php echo esc_url(eme_sized_image_url('https://escolaeme.com/wp-content/uploads/2026/12/eme-casa-aberta-2-daniel-faria-sexteto-na-ii-casa-aberta.jpg', 'medium_large')); ?>"<?php echo eme_img_srcset('https://escolaeme.com/wp-content/uploads/2026/12/eme-casa-aberta-2-daniel-faria-sexteto-na-ii-casa-aberta.jpg', '(max-width: 768px) 100vw, 380px'); ?> alt="Daniel Faria Sexteto na II Casa Aberta" width="768" height="512" loading="lazy" decoding="async" />
                        <div class="eme-project-body">
                            <h3>Eventos & Casa Aberta</h3>
                            <p>
                                Pocket shows mensais comunitários, oficinas técnicas e recitais semestrais com apresentações dos alunos.
                            </p>
                        
                        <div class="eme-card-footer">
                            <a href="<?php echo esc_url(home_url('/eventos')); ?>" class="eme-btn-outline eme-btn-block">
                                Ver Agenda Cultural &rarr;
                            </a>
                        </div>
                    </div>
                    </div>

                </div>
            </div>
        </section>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('eme_projetos', 'eme_shortcode_projetos');
