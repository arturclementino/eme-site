<?php
/**
 * Shortcode Galeria: [eme_galeria]
 * EME - Escola de Música Esperança
 */

if (!defined('ABSPATH')) {
    exit;
}

function eme_shortcode_galeria($atts) {
    $midias = [
        [
            'titulo' => 'Sala de prática coletiva',
            'categoria' => 'espaco',
            'cat_label' => 'Espaço Físico',
            'url' => 'https://escolaeme.com/wp-content/uploads/2026/12/eme-espaco-sala-de-pratica-coletiva-da-eme.jpg',
            'legenda' => 'Sala ampla com tratamento acústico para aulas em grupo, ensaios e prática de conjunto.'
        ],
        [
            'titulo' => 'Sala de aula com piano',
            'categoria' => 'espaco',
            'cat_label' => 'Espaço Físico',
            'url' => 'https://escolaeme.com/wp-content/uploads/2026/12/eme-espaco-sala-de-aula-com-piano-digital.jpg',
            'legenda' => 'Salas climatizadas e equipadas para aulas individuais e teóricas.'
        ],
        [
            'titulo' => 'Estúdio de gravação',
            'categoria' => 'espaco',
            'cat_label' => 'Espaço Físico',
            'url' => 'https://escolaeme.com/wp-content/uploads/2026/12/eme-espaco-estudio-de-gravacao-da-eme.jpg',
            'legenda' => 'Estúdio da EME para ensaios, gravações e produção musical.'
        ],
        [
            'titulo' => 'Varanda da sede',
            'categoria' => 'espaco',
            'cat_label' => 'Espaço Físico',
            'url' => 'https://escolaeme.com/wp-content/uploads/2026/12/eme-espaco-varanda-da-sede-da-eme.jpg',
            'legenda' => 'Área externa da sede, onde acontece o projeto Casa Aberta.'
        ],
        [
            'titulo' => 'Aula de violino',
            'categoria' => 'aulas',
            'cat_label' => 'Aulas',
            'url' => 'https://escolaeme.com/wp-content/uploads/2026/12/eme-home-professora-e-aluno-em-aula-de-violino-na-eme.jpg',
            'legenda' => 'Aula individual de violino com acompanhamento próximo do professor.'
        ],
        [
            'titulo' => 'Aula de guitarra',
            'categoria' => 'aulas',
            'cat_label' => 'Aulas',
            'url' => 'https://escolaeme.com/wp-content/uploads/2026/12/eme-aulas-aula-de-guitarra-na-eme.jpg',
            'legenda' => 'Técnica, repertório e prática em aula de guitarra.'
        ],
        [
            'titulo' => 'Aula de bateria',
            'categoria' => 'aulas',
            'cat_label' => 'Aulas',
            'url' => 'https://escolaeme.com/wp-content/uploads/2026/12/eme-aulas-aula-de-bateria-no-estudio-da-eme.jpg',
            'legenda' => 'Aula de bateria no estúdio da EME.'
        ],
        [
            'titulo' => 'Aula de piano',
            'categoria' => 'aulas',
            'cat_label' => 'Aulas',
            'url' => 'https://escolaeme.com/wp-content/uploads/2026/12/eme-aulas-professor-e-aluno-em-aula-de-piano.jpg',
            'legenda' => 'Professor e aluno em aula de piano.'
        ],
        [
            'titulo' => 'Violino em dupla',
            'categoria' => 'aulas',
            'cat_label' => 'Aulas',
            'url' => 'https://escolaeme.com/wp-content/uploads/2026/12/eme-aulas-aula-de-violino-em-grupo-na-eme.jpg',
            'legenda' => 'Prática em dupla para desenvolver escuta e afinação.'
        ],
        [
            'titulo' => 'Recital de junho de 2026',
            'categoria' => 'recitais',
            'cat_label' => 'Recitais',
            'url' => 'https://escolaeme.com/wp-content/uploads/2026/12/eme-recital-jun-conjunto-de-alunos-no-recital-de-junho-de-2026.jpg',
            'legenda' => 'Alunos em conjunto no recital do 1º semestre de 2026.'
        ],
        [
            'titulo' => 'Recital Trilha Orquestral',
            'categoria' => 'recitais',
            'cat_label' => 'Recitais',
            'url' => 'https://escolaeme.com/wp-content/uploads/2026/12/eme-recital-orquestral-alunos-de-cordas-no-recital-trilha-orquestral.jpg',
            'legenda' => 'Alunos de cordas no Recital Trilha Orquestral, em novembro de 2026.'
        ],
        [
            'titulo' => 'Recital Trilha Popular',
            'categoria' => 'recitais',
            'cat_label' => 'Recitais',
            'url' => 'https://escolaeme.com/wp-content/uploads/2026/12/eme-recital-popular-aluna-em-voz-e-violao-no-recital-trilha-popular.jpg',
            'legenda' => 'Voz e violão no Recital Trilha Popular, em novembro de 2026.'
        ],
        [
            'titulo' => 'Violino no palco',
            'categoria' => 'recitais',
            'cat_label' => 'Recitais',
            'url' => 'https://escolaeme.com/wp-content/uploads/2026/12/eme-recital-orquestral-violinista-no-recital-trilha-orquestral.jpg',
            'legenda' => 'Apresentação solo no Recital Trilha Orquestral.'
        ],
        [
            'titulo' => 'I Casa Aberta: Ana Esther Duo',
            'categoria' => 'casa-aberta',
            'cat_label' => 'Casa Aberta',
            'url' => 'https://escolaeme.com/wp-content/uploads/2026/12/eme-casa-aberta-1-ana-esther-duo-na-i-casa-aberta.jpg',
            'legenda' => 'Primeira edição do Casa Aberta, em setembro de 2026.'
        ],
        [
            'titulo' => 'II Casa Aberta: Daniel Faria Sexteto',
            'categoria' => 'casa-aberta',
            'cat_label' => 'Casa Aberta',
            'url' => 'https://escolaeme.com/wp-content/uploads/2026/12/eme-casa-aberta-2-daniel-faria-sexteto-na-ii-casa-aberta.jpg',
            'legenda' => 'Segunda edição do Casa Aberta, em outubro de 2026.'
        ],
        [
            'titulo' => 'Sopros no Casa Aberta',
            'categoria' => 'casa-aberta',
            'cat_label' => 'Casa Aberta',
            'url' => 'https://escolaeme.com/wp-content/uploads/2026/12/eme-casa-aberta-2-saxofone-na-ii-casa-aberta.jpg',
            'legenda' => 'Música ao vivo na varanda da EME.'
        ]
    ];

    ob_start();
    ?>
    <div class="eme-galeria-wrapper">
        <section class="eme-hero-sub">
            <div class="eme-container">
                <span class="eme-badge-tag">Galeria Institucional</span>
                <h1 class="eme-hero-title">Fotos da EME</h1>
                <p class="eme-hero-subtitle">
                    Confira registros dos nossos espaços, audições, aulas e vivência comunitária.
                </p>
            </div>
        </section>

        <section class="eme-section">
            <div class="eme-container">
                <!-- Filtros de Galeria -->
                <div class="eme-filter-bar">
                    <button type="button" class="eme-filter-btn active" aria-pressed="true" data-gallery-filter="all">Todos os Registros</button>
                    <button type="button" class="eme-filter-btn" aria-pressed="false" data-gallery-filter="espaco">Espaço Físico</button>
                    <button type="button" class="eme-filter-btn" aria-pressed="false" data-gallery-filter="aulas">Aulas em Andamento</button>
                    <button type="button" class="eme-filter-btn" aria-pressed="false" data-gallery-filter="recitais">Recitais</button>
                    <button type="button" class="eme-filter-btn" aria-pressed="false" data-gallery-filter="casa-aberta">Projeto Casa Aberta</button>
                </div>
                <p class="eme-sr-only" role="status" data-eme-filter-status></p>

                <!-- Grid de Galeria -->
                <div class="eme-grid-3 eme-gallery-grid">
                    <?php foreach ($midias as $item): ?>
                        <div class="eme-gallery-card" data-gallery-cat="<?php echo esc_attr($item['categoria']); ?>">
                            <div class="eme-gallery-img-box">
                                <a class="eme-gallery-zoom" href="<?php echo esc_url(eme_sized_image_url($item['url'], 'large')); ?>" data-eme-lightbox data-caption="<?php echo esc_attr($item['titulo'] . ' — ' . $item['legenda']); ?>" aria-label="<?php echo esc_attr('Ampliar foto: ' . $item['titulo']); ?>">
                                <img src="<?php echo esc_url(eme_sized_image_url($item['url'], 'medium_large')); ?>"<?php echo eme_img_srcset($item['url'], '(max-width: 992px) 50vw, 380px'); ?> alt="<?php echo esc_attr($item['legenda']); ?>" width="768" height="512" loading="lazy" decoding="async" />
                                </a>
                                <span class="eme-gallery-badge"><?php echo esc_html($item['cat_label']); ?></span>
                            </div>
                            <div class="eme-gallery-content">
                                <h2 class="eme-gallery-title"><?php echo esc_html($item['titulo']); ?></h2>
                                <p><?php echo esc_html($item['legenda']); ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('eme_galeria', 'eme_shortcode_galeria');

