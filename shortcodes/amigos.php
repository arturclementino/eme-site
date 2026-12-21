<?php
/**
 * Shortcode Amigos da EME & Projetos: [eme_amigos], [eme_projetos]
 * EME - Escola de Música Esperança
 */

if (!defined('ABSPATH')) {
    exit;
}

function eme_shortcode_amigos($atts) {
    ob_start();
    ?>
    <div class="eme-amigos-wrapper">
        <!-- Hero Section -->
        <section class="eme-hero-sub">
            <div class="eme-container">
                <span class="eme-badge-tag">Projetos Sociais & Ação Comunitária</span>
                <h1 class="eme-hero-title">Amigos da EME</h1>
                <p class="eme-hero-subtitle">
                    Transformando realidades e ampliando o acesso à educação musical de excelência através do nosso programa de bolsas de estudo.
                </p>
            </div>
        </section>

        <section class="eme-section">
            <div class="eme-container">
                <!-- Destaques & Pilares do Programa -->
                <div class="eme-stats-grid eme-stats-light">
                    <div class="eme-stat-item">
                        <span class="eme-stat-number">Inclusão Social</span>
                        <span class="eme-stat-label">Bolsas Parciais & Integrais</span>
                    </div>
                    <div class="eme-stat-item">
                        <span class="eme-stat-number">Formação Musical</span>
                        <span class="eme-stat-label">Desenvolvimento de Novos Talentos</span>
                    </div>
                    <div class="eme-stat-item">
                        <span class="eme-stat-number">Metodologia EME</span>
                        <span class="eme-stat-label">Acompanhamento Pedagógico Contínuo</span>
                    </div>
                    <div class="eme-stat-item">
                        <span class="eme-stat-number">Parceria Solidária</span>
                        <span class="eme-stat-label">Apoio de Padrinhos & Empresas</span>
                    </div>
                </div>

                <!-- Sobre o Projeto -->
                <div class="eme-grid-2 eme-align-center eme-block-gap">
                    <div>
                        <span class="eme-badge-tag">Música para Todos</span>
                        <h2 class="eme-section-title text-left">A Música Como Agente de Transformação Social</h2>
                        <div class="eme-divider divider-left"></div>
                        <p>
                            O programa Amigos da EME foi criado com a convicção de que o talento musical e a paixão pela arte não devem ser limitados por barreiras financeiras.
                        </p>
                        <p>
                            Através de parcerias com membros da comunidade, doadores e apoiadores institucionais, oferecemos bolsas de estudo de até 85% para crianças, jovens e adultos que desejam estudar música com propósito e rigor técnico.
                        </p>
                    </div>
                    <div class="eme-pedagogia-box">
                        <h3>Como Funciona o Apoio</h3>
                        <ul class="eme-feature-checklist">
                            <li>
                                <svg class="eme-check-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                <span><span class="eme-detail-label">Apadrinhamento Individual:</span> Apoie a mensalidade parcial ou integral de um estudante.</span>
                            </li>
                            <li>
                                <svg class="eme-check-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                <span><span class="eme-detail-label">Empresas Parceiras:</span> Apoio institucional com incentivo à formação artística local.</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Opções de Contribuição & Apadrinhamento -->
                <div class="eme-section-head">
                    <h2 class="eme-section-title">Como Fazer Parte</h2>
                    <div class="eme-divider"></div>
                    <p class="eme-section-desc">Escolha a melhor maneira de contribuir para o crescimento deste projeto social</p>
                </div>

                <div class="eme-grid-2">
                    <div class="eme-partner-card">
                        <div class="eme-partner-logo">
                            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                        </div>
                        <h3>Apadrinhar um Aluno</h3>
                        <p>
                            Faça uma contribuição mensal e ajude a cobrir a bolsa de estudos de um futuro instrumentista.
                        </p>
                        <a href="https://wa.me/5531984201358?text=Ol%C3%A1!%20Gostaria%20de%20apadrinhar%20um%20aluno%20bolsista%20no%20projeto%20Amigos%20da%20EME." target="_blank" rel="noopener noreferrer" class="eme-btn-outline eme-btn-block">
                            Seja um Padrinho
                        </a>
                    </div>

                    <div class="eme-partner-card">
                        <div class="eme-partner-logo">
                            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path></svg>
                        </div>
                        <h3>Empresa Parceira</h3>
                        <p>
                            Associe sua empresa a uma causa cultural e educacional transformadora em Belo Horizonte.
                        </p>
                        <a href="mailto:coordenacao@escolaeme.com?subject=Parceria%20Institucional%20-%20Amigos%20da%20EME" class="eme-btn-outline eme-btn-block">
                            Parceria Empresarial
                        </a>
                    </div>
                </div>

                <!-- Call to Action Final -->
                <div class="eme-recruitment-box">
                    <div class="eme-recruitment-icon">
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
                    </div>
                    <h3>Quer saber mais ou inscrever-se para o Programa de Bolsas?</h3>
                    <p>Fale diretamente com nossa coordenação pedagógica para conhecer os critérios de seleção e vagas disponíveis.</p>
                    <div class="eme-box-actions">
                        <a href="https://wa.me/5531984201358?text=Ol%C3%A1!%20Gostaria%20de%20informa%C3%A7%C3%B5es%20sobre%20as%20bolsas%20de%20estudo%20Amigos%20da%20EME." target="_blank" rel="noopener noreferrer" class="eme-btn-primary">
                            Falar no WhatsApp
                        </a>
                        <a href="mailto:coordenacao@escolaeme.com?subject=Informac%C3%B5es%20Bolsas%20Amigos%20da%20EME" class="eme-btn-outline">
                            Enviar e-mail
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('eme_amigos', 'eme_shortcode_amigos');
