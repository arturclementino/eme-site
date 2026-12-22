jQuery(document).ready(function($) {

    // ─── 0. Menu mobile e submenu Projetos ──────────────────────────────────
    var $toggle = $('.eme-mobile-toggle');
    var $nav = $('.eme-main-nav');

    function setMenu(open) {
        $nav.toggleClass('active', open);
        $toggle.toggleClass('open', open)
            .attr('aria-expanded', open ? 'true' : 'false')
            .attr('aria-label', open ? 'Fechar menu' : 'Abrir menu');
        if (!open) {
            setSubmenu($('.eme-nav-dropdown'), false);
        }
    }

    function setSubmenu($dropdown, open) {
        $dropdown.toggleClass('open', open)
            .find('.eme-dropdown-toggle').attr('aria-expanded', open ? 'true' : 'false');
    }

    $toggle.on('click', function(e) {
        e.stopPropagation();
        setMenu(!$nav.hasClass('active'));
    });

    // Links normais navegam e fecham o menu ("Projetos" também é um link de verdade)
    $('.eme-main-nav a').on('click', function() {
        setMenu(false);
    });

    // A setinha ao lado de "Projetos" abre/fecha o submenu
    $('.eme-dropdown-toggle').on('click', function(e) {
        e.stopPropagation();
        var $dropdown = $(this).closest('.eme-nav-dropdown');
        setSubmenu($dropdown, !$dropdown.hasClass('open'));
    });

    // Fechar ao clicar fora ou com Esc
    $(document).on('click', function(e) {
        if (!$(e.target).closest('.eme-main-header').length) {
            setMenu(false);
        }
    });
    $(document).on('keydown', function(e) {
        if (e.key === 'Escape' && $nav.hasClass('active')) {
            setMenu(false);
            $toggle.trigger('focus');
        }
    });

    // ─── 1. Header scroll-shrink + botão voltar ao topo (um listener, 1x por frame)
    var $header = $('.eme-main-header');
    var $spacer = $('.eme-header-spacer');
    var $backToTop = $('#eme-back-to-top');
    var scrollTicking = false;

    function handleScroll() {
        var y = window.pageYOffset || document.documentElement.scrollTop;
        var scrolled = y > 40;
        $header.toggleClass('scrolled', scrolled);
        $spacer.toggleClass('scrolled', scrolled);
        $backToTop.toggleClass('visible', y > 500);
        scrollTicking = false;
    }
    window.addEventListener('scroll', function() {
        if (!scrollTicking) {
            scrollTicking = true;
            window.requestAnimationFrame(handleScroll);
        }
    }, { passive: true });
    handleScroll();

    // ─── 2. Marcar link ativo no menu ────────────────────────────────────────
    var currentPath = window.location.pathname.replace(/\/$/, '');
    $('.eme-nav-list a').each(function() {
        var linkPath = $(this).attr('href');
        try {
            linkPath = new URL(linkPath).pathname.replace(/\/$/, '');
        } catch(e) {}
        if (linkPath === currentPath || (currentPath === '' && linkPath === '')) {
            $(this).addClass('eme-nav-active').attr('aria-current', 'page');
            // Página dentro do submenu: destaca também o item pai ("Projetos")
            $(this).closest('.eme-dropdown-menu').siblings('.eme-dropdown-link').addClass('eme-nav-active');
        }
    });

    // ─── 3. Scroll suave para links internos (#ancora) ───────────────────────
    var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    $('a[href^="#"]').not('.eme-skip-link').on('click', function(e) {
        var target = this.hash;
        if (target && target.length > 1 && $(target).length) {
            e.preventDefault();
            var offset = $header.hasClass('scrolled') ? 64 : 80;
            window.scrollTo({ top: $(target).offset().top - offset, behavior: reduceMotion ? 'auto' : 'smooth' });
        }
    });

    // ─── 4. Acordeão FAQ ─────────────────────────────────────────────────────
    $(document).on('click', '.eme-faq-question', function() {
        var $item    = $(this).closest('.eme-faq-item');
        var $answer  = $item.find('.eme-faq-answer');
        var isOpen   = $item.hasClass('active');

        // Fechar todos
        $('.eme-faq-item.active').not($item).each(function() {
            $(this).removeClass('active')
                .find('.eme-faq-answer').slideUp(280);
            $(this).find('.eme-faq-icon').text('+');
            $(this).find('.eme-faq-question').attr('aria-expanded', 'false');
        });

        // Alternar atual
        if (isOpen) {
            $item.removeClass('active');
            $answer.slideUp(280);
            $(this).find('.eme-faq-icon').text('+');
            $(this).attr('aria-expanded', 'false');
        } else {
            $item.addClass('active');
            $answer.slideDown(280);
            $(this).find('.eme-faq-icon').text('−');
            $(this).attr('aria-expanded', 'true');
        }
    });

    // ─── 5. Filtro de Cursos / Modalidades ───────────────────────────────────
    $(document).on('click', '.eme-filter-btn[data-filter]', function() {
        var category = $(this).attr('data-filter');
        $('.eme-filter-btn[data-filter]').removeClass('active').attr('aria-pressed', 'false');
        $(this).addClass('active').attr('aria-pressed', 'true');
        if (category === 'all') {
            $('.eme-aula-card').stop(true, true).fadeIn(300);
        } else {
            $('.eme-aula-card').hide();
            $('.eme-aula-card[data-cat="' + category + '"], .eme-aula-card[data-category="' + category + '"]').stop(true, true).fadeIn(300);
        }
    });

    // ─── 6. Filtro da Galeria ─────────────────────────────────────────────────
    $('.eme-filter-btn[data-gallery-filter]').on('click', function() {
        var cat = $(this).data('gallery-filter');
        $('.eme-filter-btn[data-gallery-filter]').removeClass('active').attr('aria-pressed', 'false');
        $(this).addClass('active').attr('aria-pressed', 'true');
        if (cat === 'all') {
            $('.eme-gallery-card').fadeIn(300);
        } else {
            $('.eme-gallery-card').hide();
            $('.eme-gallery-card[data-gallery-cat="' + cat + '"]').fadeIn(300);
        }
    });

    // ─── 7. Filtro do Blog ────────────────────────────────────────────────────
    $('.eme-filter-btn[data-blog-filter]').on('click', function() {
        var cat = $(this).data('blog-filter');
        $('.eme-filter-btn[data-blog-filter]').removeClass('active').attr('aria-pressed', 'false');
        $(this).addClass('active').attr('aria-pressed', 'true');
        if (cat === 'all') {
            $('.eme-blog-card').fadeIn(300);
        } else {
            $('.eme-blog-card').hide();
            $('.eme-blog-card[data-blog-cat="' + cat + '"]').fadeIn(300);
        }
    });

    // ─── 8. Expansor de Bio dos Professores ──────────────────────────────────
    // Os cards da mesma linha dividem as alturas (subgrid). Com uma bio aberta, os vizinhos
    // ficam presos nas medidas de antes, para só o card aberto crescer.
    function eme_travar_linhas_professores() {
        var $cards = $('.eme-prof-grid > .eme-prof-card');
        var $abertas = $cards.find('.eme-bio-expanded');
        $cards.css({ gridTemplateRows: '', alignSelf: '' });
        if (!$abertas.length) {
            return;
        }

        $abertas.removeClass('eme-bio-expanded').addClass('eme-bio-truncated');
        var topo = function(el) { return el.getBoundingClientRect().top; };
        var medidas = $cards.map(function() {
            var cabecalho = topo(this.querySelector('.eme-prof-header'));
            var bio = topo(this.querySelector('.eme-prof-bio-box'));
            var form = this.querySelector('.eme-prof-form');
            var meio = form ? topo(form) : bio;
            return {
                linha: Math.round(this.offsetTop),
                r1: meio - cabecalho,
                r2: bio - meio,
                r3: topo(this.querySelector('.eme-prof-footer')) - bio
            };
        }).get();
        $abertas.removeClass('eme-bio-truncated').addClass('eme-bio-expanded');

        var linhasAbertas = {};
        $cards.each(function(i) {
            if ($(this).find('.eme-bio-expanded').length) {
                linhasAbertas[medidas[i].linha] = true;
            }
        });
        $cards.each(function(i) {
            var m = medidas[i];
            if (!linhasAbertas[m.linha]) {
                return;
            }
            var r3 = $(this).find('.eme-bio-expanded').length ? 'auto' : m.r3 + 'px';
            $(this).css({ gridTemplateRows: m.r1 + 'px ' + m.r2 + 'px ' + r3 + ' auto', alignSelf: 'start' });
        });
    }

    $(document).on('click', '.eme-bio-toggle-btn', function() {
        var $bio = $(this).siblings('.eme-prof-bio');
        if ($bio.hasClass('eme-bio-truncated')) {
            $bio.removeClass('eme-bio-truncated').addClass('eme-bio-expanded');
            $(this).text('Ler menos (-)').attr('aria-expanded', 'true');
        } else {
            $bio.removeClass('eme-bio-expanded').addClass('eme-bio-truncated');
            $(this).text('Ler mais (+)').attr('aria-expanded', 'false');
        }
        eme_travar_linhas_professores();
    });
    $(window).on('resize', eme_travar_linhas_professores);

    // ─── 9. Scroll Reveal (IntersectionObserver) ─────────────────────────────
    if ('IntersectionObserver' in window) {
        var revealElements = document.querySelectorAll('.eme-section, .eme-diff-card, .eme-card-item, .eme-pillar-card, .eme-method-card, .eme-facility-card, .eme-gallery-card, .eme-event-card, .eme-testimonial-card, .eme-aula-card, .eme-prof-card, .eme-partner-card, .eme-faq-item, .eme-info-card, .eme-event-mini-card, .eme-prev-event-card, .eme-faq-help-box, .eme-home-about-text, .eme-home-about-img, .eme-pedagogia-box');

        revealElements.forEach(function(el) {
            el.classList.add('eme-reveal');
        });

        var revealObserver = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('eme-revealed');
                    revealObserver.unobserve(entry.target);
                }
            });
        }, {
            // 0: em seções muito altas (Professores no celular) uma fração maior nunca seria atingida
            threshold: 0,
            rootMargin: '0px 0px -40px 0px'
        });

        revealElements.forEach(function(el) {
            revealObserver.observe(el);
        });
    }

    // ─── 10. Back-to-Top Button (visibilidade controlada no item 1) ─────────
    $backToTop.on('click', function() {
        window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' });
        $('#eme-conteudo').trigger('focus');
    });

    // ─── 11. Universal Pop-up Modal LGPD (Home, Contato, Footer) ─────────────
    var lgpdOpener = null;

    function openLgpdModal() {
        var $modal = $('#eme-modal-lgpd-global');
        if (!$modal.length) {
            $modal = $('#eme-modal-lgpd-home, #eme-modal-lgpd').first();
        }
        if ($modal.length) {
            lgpdOpener = document.activeElement;
            $modal.addClass('active').attr('aria-hidden', 'false');
            $('body').css('overflow', 'hidden');
            $modal.find('.eme-modal-content').trigger('focus');
        }
    }

    function closeLgpdModal() {
        if (!$('.eme-modal-overlay.active').length) {
            return;
        }
        $('.eme-modal-overlay').removeClass('active').attr('aria-hidden', 'true');
        $('body').css('overflow', '');
        if (lgpdOpener && lgpdOpener.focus) {
            lgpdOpener.focus();
        }
        lgpdOpener = null;
    }

    // Mantém o foco do teclado dentro do modal aberto
    $(document).on('keydown', function(e) {
        var $open = $('.eme-modal-overlay.active');
        if (e.key !== 'Tab' || !$open.length) {
            return;
        }
        var $f = $open.find('a[href], button:not([disabled]), input, select, textarea, [tabindex]:not([tabindex="-1"])').filter(':visible');
        if (!$f.length) {
            return;
        }
        var first = $f.get(0), last = $f.get($f.length - 1);
        if (e.shiftKey && (document.activeElement === first || !$open[0].contains(document.activeElement))) {
            e.preventDefault();
            last.focus();
        } else if (!e.shiftKey && document.activeElement === last) {
            e.preventDefault();
            first.focus();
        }
    });

    // Open handlers
    $(document).on('click', '.eme-open-lgpd-modal, .eme-open-modal-btn, #eme-open-modal-home-btn, #eme-open-modal-btn, #eme-footer-lgpd-btn', function(e) {
        e.preventDefault();
        e.stopPropagation();
        openLgpdModal();
    });

    // Close handlers (Close button)
    $(document).on('click', '.eme-modal-close, .eme-modal-close-btn, #eme-close-modal-home-btn, #eme-close-modal-btn', function(e) {
        e.preventDefault();
        closeLgpdModal();
    });

    // Accept handler
    $(document).on('click', '.eme-modal-accept-btn, #eme-accept-modal-home-btn, #eme-accept-modal-btn', function(e) {
        e.preventDefault();
        closeLgpdModal();
        $('#eme-lgpd-check-home, #eme-lgpd-check, input[name="lgpd_agree"]').prop('checked', true).trigger('change');
    });

    // Backdrop click
    $(document).on('click', '.eme-modal-overlay', function(e) {
        if ($(e.target).hasClass('eme-modal-overlay')) {
            closeLgpdModal();
        }
    });

    // Keyboard ESC key to close
    $(document).on('keydown', function(e) {
        if (e.key === 'Escape' && $('.eme-modal-overlay.active').length) {
            closeLgpdModal();
        }
    });

});


// ─── 11. Toast Notification System ───────────────────────────────────────────
window.emeToast = function(message, type) {
    type = type || 'success';
    var existing = document.querySelector('.eme-toast');
    if (existing) existing.remove();

    var toast = document.createElement('div');
    toast.className = 'eme-toast eme-toast-' + type;
    
    toast.setAttribute('role', type === 'error' ? 'alert' : 'status');

    var icon = document.createElement('span');
    icon.className = 'eme-toast-icon';
    icon.setAttribute('aria-hidden', 'true');
    icon.textContent = type === 'success' ? '✓' : type === 'error' ? '✕' : 'ℹ';

    var msg = document.createElement('span');
    msg.className = 'eme-toast-msg';
    msg.textContent = String(message);

    toast.appendChild(icon);
    toast.appendChild(msg);
    
    document.body.appendChild(toast);
    
    // Trigger animation
    requestAnimationFrame(function() {
        toast.classList.add('eme-toast-visible');
    });
    
    // Auto-dismiss after 5s
    setTimeout(function() {
        toast.classList.remove('eme-toast-visible');
        toast.classList.add('eme-toast-hiding');
        setTimeout(function() {
            if (toast.parentNode) toast.remove();
        }, 400);
    }, 5000);
};

/* Carrossel de fotos (página de Eventos): botões anterior/próximo sobre a rolagem nativa */
(function() {
    function initCarousel(root) {
        var track = root.querySelector('.eme-carousel-track');
        var prev = root.querySelector('.eme-carousel-prev');
        var next = root.querySelector('.eme-carousel-next');
        if (!track || !prev || !next) return;

        function update() {
            var max = track.scrollWidth - track.clientWidth - 2;
            prev.disabled = track.scrollLeft <= 2;
            next.disabled = track.scrollLeft >= max;
        }
        function go(dir) {
            track.scrollBy({ left: dir * track.clientWidth * 0.8 });
        }
        prev.addEventListener('click', function() { go(-1); });
        next.addEventListener('click', function() { go(1); });
        track.addEventListener('keydown', function(e) {
            if (e.key === 'ArrowLeft') { e.preventDefault(); go(-1); }
            if (e.key === 'ArrowRight') { e.preventDefault(); go(1); }
        });
        var ticking = false;
        track.addEventListener('scroll', function() {
            if (ticking) return;
            ticking = true;
            requestAnimationFrame(function() { update(); ticking = false; });
        }, { passive: true });
        window.addEventListener('resize', update);
        window.addEventListener('load', update);
        update();
    }
    function boot() {
        document.querySelectorAll('[data-eme-carousel]').forEach(initCarousel);
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }
})();
