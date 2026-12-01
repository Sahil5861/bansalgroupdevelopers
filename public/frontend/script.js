/* ==========================================================
   script.js : jQuery interactions and animations
   ========================================================== */
$(function() {
    var $win = $(window),
        $body = $('body');

    /* ---- 1. Splash screen: shows on every load / reload ---- */
    var splashStart = Date.now(),
        MIN_SPLASH = 1500;

    function hideSplash() {
        var wait = Math.max(0, MIN_SPLASH - (Date.now() - splashStart));
        setTimeout(function() {
            $('#splash').addClass('is-hidden');
            $body.removeClass('is-loading').addClass('is-ready');
            revealCheck();
            setTimeout(function() {
                $('#splash').hide();
            }, 1000);
        }, wait);
    }
    if (document.readyState === 'complete') {
        hideSplash();
    } else {
        $win.on('load', hideSplash);
    }
    // setTimeout(hideSplash, 6000); // safety: never keep the visitor waiting
    $win.on('pageshow', function(e) {
        if (e.originalEvent && e.originalEvent.persisted) {
            $('#splash').hide();
            $body.removeClass('is-loading').addClass('is-ready');
        }
    });

    /* ---- 2. Sticky navbar + back to top ---- */
    var $nav = $('.site-nav'),
        $top = $('.to-top');

    function onScroll() {
        var y = $win.scrollTop();
        $nav.toggleClass('is-stuck', y > 40);
        $top.toggleClass('show', y > 500);
        parallax(y);
        revealCheck();
    }
    $top.on('click', function() {
        $('html, body').animate({
            scrollTop: 0
        }, 700);
    });

    /* ---- 3. Parallax on hero and quote images ---- */
    var $para = $('[data-parallax]');

    function parallax(y) {
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        $para.each(function() {
            var $el = $(this),
                $p = $el.parent(),
                top = $p.offset().top,
                h = $p.outerHeight();
            if (y + $win.height() < top || y > top + h) return;
            var shift = (y + $win.height() / 2 - (top + h / 2)) * parseFloat($el.data('parallax') || .12);
            $el.css('transform', 'translate3d(0,' + shift.toFixed(1) + 'px,0)');
        });
    }

    /* ---- 4. Reveal on scroll ---- */
    function revealCheck() {
        var bottom = $win.scrollTop() + $win.height() - 60;
        $('.reveal:not(.in)').each(function() {
            if ($(this).offset().top < bottom) {
                $(this).addClass('in');
            }
        });
        $('.counter:not(.done)').each(function() {
            if ($(this).offset().top < bottom) {
                runCounter($(this));
            }
        });
    }

    /* ---- 5. Number counters ---- */
    function runCounter($el) {
        $el.addClass('done');
        var target = parseFloat($el.data('count')),
            suffix = $el.data('suffix') || '';
        $({
            n: 0
        }).animate({
            n: target
        }, {
            duration: 1800,
            easing: 'swing',
            step: function(now) {
                $el.text(Math.floor(now).toLocaleString() + suffix);
            },
            complete: function() {
                $el.text(target.toLocaleString() + suffix);
            }
        });
    }

    /* ---- 6. Property filter (All / For Sale / For Rent) ---- */
    $(document).on('click', '.filter-tabs button', function() {

        let filter = $(this).data('filter');

        $('.filter-tabs button').removeClass('active');
        $(this).addClass('active');

        $('.prop-item').each(function() {

            let types = ($(this).attr('data-type') || '').split(' ');

            let show = filter === 'all' || types.includes(filter);

            $(this).toggle(show);

        });

    });

    /* ---- 7. Hero search (front-end demo: jumps to listings) ---- */
    $('#searchForm').on('submit', function(e) {
        e.preventDefault();
        var t = $('#sType').val();
        $('.filter-tabs button[data-filter="' + (t || 'all') + '"]').trigger('click');
        $('html, body').animate({
            scrollTop: $('#properties').offset().top - 70
        }, 800);
    });

    /* ---- 8. Mobile sidebar: close after choosing a link ---- */
    $('#sideMenu .nav-link').on('click', function() {
        var el = document.getElementById('sideMenu');
        var oc = bootstrap.Offcanvas.getInstance(el);
        if (oc) {
            oc.hide();
        }
    });

    /* ---- 9. Smooth in-page links ---- */
    $('a[href^="#"]').on('click', function(e) {
        var id = $(this).attr('href');
        if (id.length > 1 && $(id).length) {
            e.preventDefault();
            $('html, body').animate({
                scrollTop: $(id).offset().top - 70
            }, 800);
        }
    });

    /* ---- 10. Contact form: validation + success message (demo, no server) ---- */

    $('#sendAnother').on('click', function() {
        var $f = $('#contactForm');
        $('.form-success').hide();
        $f[0].reset();
        $f.removeClass('was-validated').fadeIn(300).find('button[type="submit"]').prop('disabled', false).html('Send a little hello <i class="bi bi-arrow-up-right"></i>');
    });

    /* ---- 11. Footer year ---- */
    $('.js-year').text(new Date().getFullYear());

    $win.on('scroll resize', onScroll);
    onScroll();
});