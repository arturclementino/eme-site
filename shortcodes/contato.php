<?php
/**
 * Shortcode Contato: [eme_contato]
 * EME - Escola de Música Esperança
 */

if (!defined('ABSPATH')) {
    exit;
}

function eme_shortcode_contato($atts) {
    ob_start();
    ?>
    <div id="contato" class="eme-contato-wrapper">
        <!-- Hero Section -->
        <section class="eme-hero-sub">
            <div class="eme-container">
                <span class="eme-badge-tag">Atendimento & Localização</span>
                <h1 class="eme-hero-title">Fale Conosco</h1>
                <p class="eme-hero-subtitle">
                    Estamos à disposição para agendar sua visita, tirar dúvidas e orientar sua jornada musical na EME.
                </p>
            </div>
        </section>

        <section class="eme-section">
            <div class="eme-container">
                <h2 class="eme-sr-only">Formulário e canais de atendimento</h2>
                <div class="eme-grid-contato">
                    <!-- Formulário de Contato Completo (Coluna Esquerda) -->
                    <div class="eme-contato-form-box">
                        <h3>Envie uma mensagem</h3>
                        <p>
                            Preencha os campos abaixo e nossa secretaria pedagógica entrará em contato em breve.
                        </p>

                        <div>
                            <iframe src="<?php echo esc_url(EME_EMUSYS_FORM_URL); ?>" title="Formulário de contato e matrícula da EME (Emusys)" class="eme-emusys-iframe eme-emusys-iframe-tall" loading="lazy"></iframe>
                        </div>
                        <p class="eme-form-alt">O formulário não abriu? <a href="<?php echo esc_url(eme_wa_link('Olá! Gostaria de mais informações sobre as aulas da EME.')); ?>" target="_blank" rel="noopener noreferrer">Fale com a secretaria pelo WhatsApp</a>.</p>
                    </div>

                    <!-- Informações de Atendimento & Canais (Coluna Direita Otimizada) -->
                    <div class="eme-contato-info-box">
                        <!-- WhatsApp Rápido -->
                        <div class="eme-info-card">
                            <div class="eme-info-icon">
                                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                            </div>
                            <div class="eme-info-text">
                                <h3>Atendimento via WhatsApp</h3>
                                <p>Fale diretamente com nossa secretaria pedagógica em tempo real:</p>
                                <a href="<?php echo esc_url(eme_wa_link('Olá! Gostaria de mais informações sobre as aulas da EME.')); ?>" target="_blank" rel="noopener noreferrer" class="eme-btn-primary eme-btn-whatsapp">
                                    <?php echo esc_html(EME_WHATSAPP_EXIBICAO); ?>
                                </a>
                            </div>
                        </div>

                        <!-- Endereço Exato & Localização -->
                        <div class="eme-info-card">
                            <div class="eme-info-icon">
                                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                            </div>
                            <div class="eme-info-text">
                                <h3>Endereço da Sede</h3>
                                <p class="eme-info-strong">
                                    Rua Bonaparte, 86 — Bairro Padre Eustáquio
                                </p>
                                <p>
                                    Belo Horizonte / MG — CEP: 30720-070<br>
                                    <em>(Núcleo de Arte e Música Esperança — NAME)</em>
                                </p>
                                <a href="https://maps.google.com/?q=Rua+Bonaparte,+86,+Padre+Eust%C3%A1quio,+Belo+Horizonte+-+MG" target="_blank" rel="noopener noreferrer" class="eme-btn-outline">
                                    Abrir no Google Maps
                                </a>
                            </div>
                        </div>

                        <!-- E-mails Institucionais -->
                        <div class="eme-info-card">
                            <div class="eme-info-icon">
                                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                            </div>
                            <div class="eme-info-text">
                                <h3>Atendimento por E-mail</h3>
                                <p>Dúvidas gerais, visitas e orientações pedagógicas:</p>
                                <a href="mailto:<?php echo esc_attr(EME_EMAIL_CONTATO); ?>" class="eme-info-link"><?php echo esc_html(EME_EMAIL_CONTATO); ?></a>
                                <p class="eme-info-extra">Currículos e coordenação pedagógica:</p>
                                <a href="mailto:<?php echo esc_attr(EME_EMAIL_COORDENACAO); ?>" class="eme-info-link"><?php echo esc_html(EME_EMAIL_COORDENACAO); ?></a>
                                <p class="eme-info-extra">Mensalidades e financeiro:</p>
                                <a href="mailto:<?php echo esc_attr(EME_EMAIL_FINANCEIRO); ?>" class="eme-info-link"><?php echo esc_html(EME_EMAIL_FINANCEIRO); ?></a>
                            </div>
                        </div>

                        <!-- Horários de Funcionamento -->
                        <div class="eme-info-card">
                            <div class="eme-info-icon">
                                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                            </div>
                            <div class="eme-info-text">
                                <h3>Horário de Atendimento</h3>
                                <p>Segunda a sexta-feira, das 8h às 22h</p>
                            </div>
                        </div>

                        <!-- Instagram -->
                        <div class="eme-info-card">
                            <div class="eme-info-icon">
                                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
                            </div>
                            <div class="eme-info-text">
                                <h3>Instagram</h3>
                                <p>Bastidores das aulas, vídeos de alunos e novidades da escola.</p>
                                <a href="<?php echo esc_url(EME_INSTAGRAM_URL); ?>" target="_blank" rel="noopener noreferrer" class="eme-info-link">@eme.esperanca</a>
                            </div>
                        </div>
                        <!-- Mapa: Rua Bonaparte, 86 -->
                        <div class="eme-map-responsive">
                            <iframe title="Mapa: Rua Bonaparte, 86, Padre Eustáquio, Belo Horizonte" src="https://maps.google.com/maps?q=Rua+Bonaparte,+86,+Padre+Eust%C3%A1quio,+Belo+Horizonte+-+MG,+30720-070&t=&z=17&ie=UTF8&iwloc=&output=embed" width="100%" height="320" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <?php
    return ob_get_clean();
}
add_shortcode('eme_contato', 'eme_shortcode_contato');
