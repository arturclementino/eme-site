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

    // ─── 5. Filtros (Aulas, Galeria e Professores) ───────────────────────────
    // Cada filtro: atributo do botão, seletor dos cards e atributo do card com as categorias
    // (uma ou várias, separadas por espaço).
    function bindFilter(btnAttr, cardSel, cardAttr, nomes) {
        $(document).on('click', '.eme-filter-btn[' + btnAttr + ']', function() {
            var cat = $(this).attr(btnAttr);
            var $cards = $(cardSel);
            $('.eme-filter-btn[' + btnAttr + ']').removeClass('active').attr('aria-pressed', 'false');
            $(this).addClass('active').attr('aria-pressed', 'true');

            var $show = cat === 'all' ? $cards : $cards.filter(function() {
                return (' ' + ($(this).attr(cardAttr) || '') + ' ').indexOf(' ' + cat + ' ') !== -1;
            });
            $cards.not($show).stop(true, true).hide();
            $show.stop(true, true).fadeIn(300);

            var n = $show.length;
            $('[data-eme-filter-status]').text(n + ' ' + (n === 1 ? nomes[0] : nomes[1]));
            $(document).trigger('eme:filtered');
        });
    }
    bindFilter('data-filter', '.eme-aula-card', 'data-cat', ['modalidade exibida', 'modalidades exibidas']);
    bindFilter('data-gallery-filter', '.eme-gallery-card', 'data-gallery-cat', ['foto exibida', 'fotos exibidas']);
    bindFilter('data-prof-filter', '.eme-prof-card', 'data-prof-grupos', ['professor exibido', 'professores exibidos']);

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
            $(this).text('Ler menos').attr('aria-expanded', 'true');
        } else {
            $bio.removeClass('eme-bio-expanded').addClass('eme-bio-truncated');
            $(this).text('Ler mais').attr('aria-expanded', 'false');
        }
        eme_travar_linhas_professores();
    });
    $(window).on('resize', eme_travar_linhas_professores);
    $(document).on('eme:filtered', eme_travar_linhas_professores);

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

    // ─── 11. Medição: cliques de contato viram eventos no Google Analytics ───
    // Usa o gtag que o plugin de Analytics já carrega; sem ele, não faz nada.
    $(document).on('click', 'a[href]', function() {
        var href = this.getAttribute('href') || '';
        var tipo = href.indexOf('wa.me/') !== -1 ? 'whatsapp'
            : href.indexOf('sympla.com.br') !== -1 ? 'sympla'
            : href.indexOf('instagram.com') !== -1 ? 'instagram'
            : href.indexOf('photos.app.goo.gl') !== -1 ? 'album_fotos'
            : href.indexOf('mailto:') === 0 ? 'email'
            : '';
        var enviar = window.__gtagTracker || window.gtag;
        if (!tipo || typeof enviar !== 'function') {
            return;
        }
        enviar('event', 'clique_contato', {
            canal: tipo,
            pagina: window.location.pathname,
            rotulo: $.trim($(this).text()).slice(0, 80) || this.getAttribute('aria-label') || ''
        });
    });

});

/* Ampliação de fotos (Galeria): abre a imagem grande em um <dialog>, com anterior/próxima */
(function() {
    var dialog, img, caption, links = [], index = 0;

    function visibleLinks() {
        return Array.prototype.filter.call(document.querySelectorAll('[data-eme-lightbox]'), function(a) {
            return a.offsetParent !== null;
        });
    }
    function show(i) {
        index = (i + links.length) % links.length;
        var a = links[index];
        img.src = a.href;
        img.alt = (a.querySelector('img') || {}).alt || '';
        caption.textContent = a.getAttribute('data-caption') || '';
    }
    function build() {
        dialog = document.createElement('dialog');
        dialog.className = 'eme-lightbox';
        dialog.setAttribute('aria-label', 'Foto ampliada');
        dialog.innerHTML =
            '<button type="button" class="eme-lightbox-btn eme-lightbox-close" aria-label="Fechar">' +
            '<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg></button>' +
            '<button type="button" class="eme-lightbox-btn eme-lightbox-prev" aria-label="Foto anterior">' +
            '<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path d="M15 18l-6-6 6-6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg></button>' +
            '<figure><img alt="" /><figcaption></figcaption></figure>' +
            '<button type="button" class="eme-lightbox-btn eme-lightbox-next" aria-label="Próxima foto">' +
            '<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path d="M9 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg></button>';
        document.body.appendChild(dialog);
        img = dialog.querySelector('img');
        caption = dialog.querySelector('figcaption');
        dialog.querySelector('.eme-lightbox-close').addEventListener('click', function() { dialog.close(); });
        dialog.querySelector('.eme-lightbox-prev').addEventListener('click', function() { show(index - 1); });
        dialog.querySelector('.eme-lightbox-next').addEventListener('click', function() { show(index + 1); });
        dialog.addEventListener('click', function(e) { if (e.target === dialog) dialog.close(); });
        dialog.addEventListener('keydown', function(e) {
            if (e.key === 'ArrowLeft') show(index - 1);
            if (e.key === 'ArrowRight') show(index + 1);
        });
        dialog.addEventListener('close', function() { img.removeAttribute('src'); });
    }

    document.addEventListener('click', function(e) {
        var a = e.target.closest ? e.target.closest('[data-eme-lightbox]') : null;
        // Sem suporte a <dialog>, o link abre a foto grande normalmente.
        if (!a || typeof HTMLDialogElement === 'undefined' || e.ctrlKey || e.metaKey || e.shiftKey) {
            return;
        }
        e.preventDefault();
        if (!dialog) build();
        links = visibleLinks();
        show(Math.max(0, links.indexOf(a)));
        dialog.showModal();
    });
})();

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
