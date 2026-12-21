<?php
/**
 * Shortcode Eventos: [eme_eventos]
 * EME - Escola de Música Esperança
 */

if (!defined('ABSPATH')) {
    exit;
}

function eme_shortcode_eventos($atts) {
    // Próximos eventos confirmados. Lista vazia mostra o aviso "agenda em breve".
    // Formato: titulo, data, horario, local, categoria, publico, desc, img (URL da Mídia), sympla_url.
    $proximos_eventos = [];

    // Eventos já realizados (mais recente primeiro). 'album' é opcional (link público de fotos).
    $eventos_anteriores = [
        [
            'titulo' => 'Recital Trilha Orquestral',
            'data' => 'Novembro de 2026',
            'badge' => 'Recital do 2º semestre',
            'desc' => 'Alunos de cordas, sopros e piano apresentaram o repertório erudito do semestre no auditório da Igreja Esperança.',
            'img' => 'https://escolaeme.com/wp-content/uploads/2026/12/eme-recital-orquestral-alunos-de-cordas-no-recital-trilha-orquestral.jpg',
            'album' => 'https://photos.app.goo.gl/T8sz4f6f9HjmUCdb7'
        ],
        [
            'titulo' => 'Recital Trilha Popular',
            'data' => 'Novembro de 2026',
            'badge' => 'Recital do 2º semestre',
            'desc' => 'Voz, violão, guitarra, bateria e bandas de alunos em uma noite de música popular no auditório da Igreja Esperança.',
            'img' => 'https://escolaeme.com/wp-content/uploads/2026/12/eme-recital-popular-aluna-em-voz-e-violao-no-recital-trilha-popular.jpg',
            'album' => 'https://photos.app.goo.gl/kMky32HNPr87tF8AA'
        ],
        [
            'titulo' => 'II Casa Aberta: Daniel Faria Sexteto',
            'data' => 'Outubro de 2026',
            'badge' => 'Projeto Casa Aberta',
            'desc' => 'Segunda edição do Casa Aberta, com o sexteto do professor Daniel Faria tocando ao vivo na varanda da EME.',
            'img' => 'https://escolaeme.com/wp-content/uploads/2026/12/eme-casa-aberta-2-daniel-faria-sexteto-na-ii-casa-aberta.jpg',
            'album' => 'https://photos.app.goo.gl/R7vv7vuzziJC4jqv9'
        ],
        [
            'titulo' => 'I Casa Aberta: Ana Esther Duo',
            'data' => 'Setembro de 2026',
            'badge' => 'Projeto Casa Aberta',
            'desc' => 'Estreia do projeto Casa Aberta, com música ao vivo e convivência entre alunos, famílias e comunidade na sede da EME.',
            'img' => 'https://escolaeme.com/wp-content/uploads/2026/12/eme-casa-aberta-1-ana-esther-duo-na-i-casa-aberta.jpg',
            'album' => 'https://photos.app.goo.gl/QuaztKUJr8yqrjq29'
        ],
        [
            'titulo' => 'Recital do 1º semestre',
            'data' => '11 de junho de 2026',
            'badge' => 'Recital do 1º semestre',
            'desc' => 'Primeira grande audição do ano, com apresentações solo e em conjunto no auditório da Igreja Esperança.',
            'img' => 'https://escolaeme.com/wp-content/uploads/2026/12/eme-recital-jun-conjunto-de-alunos-no-recital-de-junho-de-2026.jpg',
            'album' => 'https://photos.app.goo.gl/TTQHVE8LeQVKjefA8'
        ],
        [
            'titulo' => 'Harmonia Funcional — Módulo I',
            'data' => '1º semestre de 2026',
            'badge' => 'Curso complementar',
            'desc' => 'Lançamento da linha de cursos complementares da EME, ministrado pelo Prof. João Camilo.'
        ]
    ];

    // Fotos do carrossel de eventos realizados (mais recentes primeiro): arquivo em uploads/2026/12, largura, altura, legenda.
    $eme_fotos_eventos = [
        ['eme-recital-orquestral-alunos-de-cordas-no-recital-trilha-orquestral.jpg', 1600, 1067, 'Alunos de cordas no Recital Trilha Orquestral'],
        ['eme-recital-orquestral-violinista-no-recital-trilha-orquestral.jpg', 1067, 1600, 'Violinista no Recital Trilha Orquestral'],
        ['eme-recital-orquestral-publico-no-recital-trilha-orquestral.jpg', 1600, 1067, 'Público no Recital Trilha Orquestral'],
        ['eme-recital-popular-aluna-em-voz-e-violao-no-recital-trilha-popular.jpg', 1067, 1600, 'Aluna em voz e violão no Recital Trilha Popular'],
        ['eme-recital-popular-publico-no-recital-trilha-popular.jpg', 1067, 1600, 'Público no Recital Trilha Popular'],
        ['eme-casa-aberta-2-daniel-faria-sexteto-na-ii-casa-aberta.jpg', 1067, 1600, 'Daniel Faria Sexteto na II Casa Aberta'],
        ['eme-casa-aberta-2-saxofone-na-ii-casa-aberta.jpg', 1067, 1600, 'Saxofone na II Casa Aberta'],
        ['eme-casa-aberta-2-varanda-da-eme-preparada-para-a-ii-casa-aberta.jpg', 900, 1600, 'Varanda da EME preparada para a II Casa Aberta'],
        ['eme-casa-aberta-1-ana-esther-duo-na-i-casa-aberta.jpg', 900, 1600, 'Ana Esther Duo na I Casa Aberta'],
        ['eme-casa-aberta-1-palco-da-i-casa-aberta-na-varanda-da-eme.jpg', 1067, 1600, 'Palco da I Casa Aberta na varanda da EME'],
        ['eme-recital-jun-conjunto-de-alunos-no-recital-de-junho-de-2026.jpg', 1600, 1067, 'Conjunto de alunos no Recital de junho de 2026'],
        ['eme-recital-jun-aluno-ao-violao-no-recital-de-junho-de-2026.jpg', 1600, 1067, 'Aluno ao violão no Recital de junho de 2026'],
        ['eme-recital-jun-professor-e-aluno-no-recital-de-junho-de-2026.jpg', 1067, 1600, 'Professor e aluno no Recital de junho de 2026'],
    ];

    ob_start();
    ?>
    <div class="eme-eventos-wrapper">
        <section class="eme-hero-sub">
            <div class="eme-container">
                <span class="eme-badge-tag">Programação Cultural & Workshops</span>
                <h1 class="eme-hero-title">Eventos e Recitais EME</h1>
                <p class="eme-hero-subtitle">
                    Acompanhe nossa agenda de apresentações públicas, oficinas técnicas e cursos. Inscrições e ingressos oficiais pelo Sympla.
                </p>
            </div>
        </section>

        <!-- Sympla Integration Banner (Visual Identity EME) -->
        <section class="eme-sympla-banner-section" style="background: linear-gradient(135deg, #0F2E23 0%, #1B4332 100%); color: #FFFFFF; padding: 40px 0; margin-bottom: 30px; border-bottom: 3px solid #C17B4A;">
            <div class="eme-container" style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 20px;">
                <div style="max-width: 650px;">
                    <span style="background: rgba(193, 123, 74, 0.25); color: #E5A93C; border: 1px solid rgba(229, 169, 60, 0.4); padding: 6px 16px; border-radius: 20px; font-size: 0.82rem; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; display: inline-block;">Bilheteria Oficial Sympla</span>
                    <h2 style="font-size: 1.8rem; font-weight: 700; margin: 14px 0 8px; color: #FFFFFF !important;">Bilheteria & Inscrições EME no Sympla</h2>
                    <p style="font-size: 0.95rem; margin: 0; line-height: 1.6; color: #FDFBF7 !important; opacity: 0.95; font-weight: 400;">
                        Garanta sua presença em nossos workshops, cursos complementares e recitais através do perfil produtor oficial da EME.
                    </p>
                </div>
                <div>
                    <a href="https://www.sympla.com.br/produtor/escolaeme" target="_blank" rel="noopener noreferrer" class="eme-btn-primary">
                        Perfil Oficial EME no Sympla
                    </a>
                </div>
            </div>
        </section>

        <!-- Próximos Eventos -->
        <section class="eme-section">
            <div class="eme-container">
                <h2 class="eme-section-title">Agenda de Eventos</h2>
                <div class="eme-divider"></div>
                <p class="eme-section-desc">Confira os eventos com inscrições abertas ou programação confirmada.</p>

                <?php if (empty($proximos_eventos)): ?>
                    <div class="eme-events-empty">
                        <h3>A agenda de 2027 será divulgada em breve</h3>
                        <p>Recitais, Casa Aberta e workshops são anunciados no Instagram e no Sympla da EME.</p>
                        <div class="eme-events-empty-actions">
                            <a href="https://www.instagram.com/eme.esperanca/" target="_blank" rel="noopener noreferrer" class="eme-btn-primary">Seguir @eme.esperanca</a>
                            <a href="https://www.sympla.com.br/produtor/escolaeme" target="_blank" rel="noopener noreferrer" class="eme-btn-outline">Ver o Sympla da EME</a>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="eme-events-list">
                    <?php foreach ($proximos_eventos as $evt): 
                        $sympla_link = isset($evt['sympla_url']) ? $evt['sympla_url'] : 'https://www.sympla.com.br/produtor/escolaeme';
                        $is_em_breve = (isset($evt['status']) && $evt['status'] === 'em_breve');
                    ?>
                        <div class="eme-event-card">
                            <div class="eme-event-img">
                                <img src="<?php echo esc_url(eme_sized_image_url($evt['img'], 'medium_large')); ?>" alt="<?php echo esc_attr($evt['titulo']); ?>" decoding="async" loading="lazy" />
                                <span class="eme-event-tag"><?php echo esc_html($evt['categoria']); ?></span>
                            </div>
                            <div class="eme-event-content">
                                <div class="eme-event-meta" style="color: #1B4332; font-weight: 500;">
                                    <span>Data: <?php echo esc_html($evt['data']); ?></span>
                                    <span>Horário: <?php echo esc_html($evt['horario']); ?></span>
                                    <span>Local: <?php echo esc_html($evt['local']); ?></span>
                                </div>
                                <h3 style="color: #0F2E23 !important; font-size: 22px; margin: 12px 0 8px; font-weight: 700;"><?php echo esc_html($evt['titulo']); ?></h3>
                                <p style="color: #444444 !important; font-size: 15px; line-height: 1.6; margin-bottom: 16px; font-weight: 400;"><?php echo esc_html($evt['desc']); ?></p>
                                <div class="eme-event-footer">
                                    <span class="eme-event-target" style="color: #6B7280; font-size: 13px; font-weight: 500;">Público: <?php echo esc_html($evt['publico']); ?></span>
                                    <?php if ($is_em_breve): ?>
                                        <a href="<?php echo esc_url($sympla_link); ?>" target="_blank" rel="noopener noreferrer" class="eme-btn-outline">
                                            Em Breve no Sympla
                                        </a>
                                    <?php else: ?>
                                        <a href="<?php echo esc_url($sympla_link); ?>" target="_blank" rel="noopener noreferrer" class="eme-btn-primary">
                                            Garantir Vaga no Sympla
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- Carrossel de fotos dos eventos realizados -->
        <section class="eme-section eme-events-carousel-section" aria-labelledby="eme-carrossel-titulo">
            <div class="eme-container">
                <h2 class="eme-section-title" id="eme-carrossel-titulo">Momentos dos nossos eventos</h2>
                <div class="eme-divider"></div>
                <div class="eme-carousel" data-eme-carousel>
                    <button type="button" class="eme-carousel-btn eme-carousel-prev" aria-label="Fotos anteriores" aria-controls="eme-carrossel-eventos">
                        <svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" focusable="false"><path d="M15 18l-6-6 6-6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </button>
                    <ul class="eme-carousel-track" id="eme-carrossel-eventos" tabindex="0" aria-label="Fotos dos eventos realizados">
                        <?php foreach ($eme_fotos_eventos as $i => $foto):
                            $foto_url = 'https://escolaeme.com/wp-content/uploads/2026/12/' . $foto[0]; ?>
                            <li class="eme-carousel-slide">
                                <figure>
                                    <img src="<?php echo esc_url(eme_sized_image_url($foto_url, 'medium_large')); ?>" alt="<?php echo esc_attr($foto[3]); ?>" width="<?php echo (int) $foto[1]; ?>" height="<?php echo (int) $foto[2]; ?>" decoding="async"<?php echo $i > 2 ? ' loading="lazy"' : ''; ?> />
                                    <figcaption><?php echo esc_html($foto[3]); ?></figcaption>
                                </figure>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <button type="button" class="eme-carousel-btn eme-carousel-next" aria-label="Próximas fotos" aria-controls="eme-carrossel-eventos">
                        <svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" focusable="false"><path d="M9 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </button>
                </div>
            </div>
        </section>

        <!-- Eventos Anteriores -->
        <section class="eme-section eme-bg-light">
            <div class="eme-container">
                <h2 class="eme-section-title">Eventos Realizados</h2>
                <div class="eme-divider"></div>
                <div class="eme-grid-2">
                    <?php foreach ($eventos_anteriores as $prev): ?>
                        <div class="eme-prev-event-card" style="padding: 28px; background: #FFFFFF; border-radius: 14px; border: 1px solid #E2DACD;">
                            <?php if (!empty($prev['img'])): ?>
                                <img class="eme-prev-event-photo" src="<?php echo esc_url(eme_sized_image_url($prev['img'], 'medium_large')); ?>" alt="<?php echo esc_attr($prev['titulo']); ?>" width="768" height="480" loading="lazy" decoding="async" />
                            <?php endif; ?>
                            <span class="eme-prev-date" style="color: var(--terracota-texto); font-weight: 600; font-size: 13px; display: block; margin-bottom: 6px;"><?php echo esc_html($prev['data']); ?></span>
                            <h3 style="color: #0F2E23; font-size: 18px; margin: 0 0 10px; font-weight: 600;"><?php echo esc_html($prev['titulo']); ?></h3>
                            <p style="color: #555555; font-size: 14px; margin: 0 0 12px; line-height: 1.6; font-weight: 400;"><?php echo esc_html($prev['desc']); ?></p>
                            <span class="eme-prev-badge" style="background: rgba(45,106,79,0.1); color: #2D6A4F; font-weight: 500; font-size: 12px; padding: 4px 12px; border-radius: 20px; display: inline-block;"><?php echo esc_html($prev['badge']); ?></span>
                            <?php if (!empty($prev['album'])): ?>
                                <a class="eme-prev-album-link" href="<?php echo esc_url($prev['album']); ?>" target="_blank" rel="noopener noreferrer">Ver álbum de fotos</a>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('eme_eventos', 'eme_shortcode_eventos');


