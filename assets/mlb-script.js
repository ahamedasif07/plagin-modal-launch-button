/**
 * Modal Launch Button — Frontend Script v1.3 FINAL
 *
 * Scroll-lock: overflow:hidden + padding-right = scrollbar width
 * CSS variable --mlb-scrollbar-w is set on <html> before locking
 * so body keeps exact same visual width. No position:fixed, no jump.
 */
(function ($) {
    'use strict';

    /* ── Measure scrollbar width once ───────────────────── */
    var _sbw = -1;
    function scrollbarWidth() {
        if (_sbw >= 0) return _sbw;
        var d = document.createElement('div');
        d.style.cssText = 'position:absolute;top:-9999px;width:100px;height:100px;overflow:scroll;visibility:hidden;';
        document.body.appendChild(d);
        _sbw = d.offsetWidth - d.clientWidth;
        document.body.removeChild(d);
        return _sbw;
    }

    /* ── Lock / unlock ───────────────────────────────────── */
    function lockScroll() {
        var sw = scrollbarWidth();
        // Set CSS variable so body padding-right can reference it
        document.documentElement.style.setProperty('--mlb-scrollbar-w', sw + 'px');
        document.body.classList.add('mlb-scroll-locked');
    }

    function unlockScroll() {
        document.body.classList.remove('mlb-scroll-locked');
        document.documentElement.style.removeProperty('--mlb-scrollbar-w');
    }

    /* ── Focus trap ──────────────────────────────────────── */
    function getFocusable($el) {
        return $el.find(
            'a[href],button:not([disabled]),textarea,input,select,[tabindex]:not([tabindex="-1"])'
        ).filter(':visible');
    }

    /* ── Open ────────────────────────────────────────────── */
    function openModal(modalId) {
        var $modal   = $('#' + modalId);
        var $trigger = $('[data-modal-id="' + modalId + '"]');
        if (!$modal.length || $modal.hasClass('mlb-modal--open')) return;

        $modal.data('trigger', $trigger);

        lockScroll();                    // lock before display change
        $modal.addClass('mlb-modal--open');
        void $modal[0].offsetWidth;      // force reflow → CSS transition fires
        $modal.addClass('mlb-modal--visible');
        $modal.attr('aria-hidden', 'false');
        $trigger.attr('aria-expanded', 'true');

        setTimeout(function () {
            $modal.find('.mlb-modal-close').first().trigger('focus');
        }, 60);
    }

    /* ── Close ───────────────────────────────────────────── */
    function closeModal($modal) {
        if (!$modal || !$modal.length || !$modal.hasClass('mlb-modal--open')) return;

        $modal.removeClass('mlb-modal--visible');

        setTimeout(function () {
            $modal.removeClass('mlb-modal--open');
            $modal.attr('aria-hidden', 'true');
            unlockScroll();              // unlock after modal hidden

            var $trigger = $modal.data('trigger');
            if ($trigger && $trigger.length) {
                $trigger.attr('aria-expanded', 'false').trigger('focus');
            }
        }, 300);
    }

    /* ── Events ──────────────────────────────────────────── */
    function init() {
        $(document).on('click', '.mlb-button', function () {
            var id = $(this).data('modal-id');
            if (id) openModal(id);
        });

        $(document).on('click', '.mlb-modal-close', function () {
            closeModal($(this).closest('.mlb-modal'));
        });

        $(document).on('click', '.mlb-modal', function (e) {
            if ($(e.target).hasClass('mlb-modal')) closeModal($(this));
        });

        $(document).on('keydown', function (e) {
            if (e.key === 'Escape' || e.keyCode === 27) {
                var $open = $('.mlb-modal.mlb-modal--open');
                if ($open.length) { e.preventDefault(); closeModal($open.last()); }
            }
        });

        $(document).on('keydown', '.mlb-modal.mlb-modal--open', function (e) {
            if (e.key !== 'Tab') return;
            var $f = getFocusable($(this));
            if (!$f.length) { e.preventDefault(); return; }
            var first = $f.first()[0], last = $f.last()[0];
            if (e.shiftKey) {
                if (document.activeElement === first) { e.preventDefault(); last.focus(); }
            } else {
                if (document.activeElement === last)  { e.preventDefault(); first.focus(); }
            }
        });
    }

    $(document).ready(init);

    if (window.elementorFrontend) {
        $(window).on('elementor/frontend/init', function () {
            elementorFrontend.hooks.addAction('frontend/element_ready/mlb_modal_button.default', function () {});
        });
    }

})(jQuery);
