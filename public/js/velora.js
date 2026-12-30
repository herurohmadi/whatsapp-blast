/* Velora UI - dropdown kustom (progressive enhancement untuk <select class="form-select">)
   <select> asli tetap ada & ikut terkirim bersama form; event "change" tetap dipicu. */
(function () {
    'use strict';

    function closeAll(except) {
        document.querySelectorAll('.vl-select.is-open').forEach(function (w) {
            if (w !== except && w._vlClose) w._vlClose();
        });
    }

    function enhance(select) {
        if (select.dataset.vlDone || select.multiple || select.size > 1 || select.hasAttribute('data-native')) return;
        select.dataset.vlDone = '1';

        var wrap = document.createElement('div');
        wrap.className = 'vl-select';
        if (select.classList.contains('is-invalid')) wrap.classList.add('is-invalid');
        select.parentNode.insertBefore(wrap, select);
        wrap.appendChild(select);
        select.classList.add('vl-select-native');
        select.tabIndex = -1;
        select.setAttribute('aria-hidden', 'true');

        var btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'vl-select-btn';
        btn.setAttribute('aria-haspopup', 'listbox');
        btn.setAttribute('aria-expanded', 'false');
        if (select.getAttribute('aria-label')) btn.setAttribute('aria-label', select.getAttribute('aria-label'));
        btn.innerHTML = '<span class="vl-select-label"></span><i class="bi bi-chevron-down vl-select-caret"></i>';

        var menu = document.createElement('div');
        menu.className = 'vl-select-menu';
        menu.setAttribute('role', 'listbox');
        menu.hidden = true;

        wrap.appendChild(btn);
        wrap.appendChild(menu);

        var label = btn.querySelector('.vl-select-label');
        var items = [];

        Array.prototype.forEach.call(select.options, function (opt) {
            var it = document.createElement('button');
            it.type = 'button';
            it.className = 'vl-opt' + (opt.value === '' ? ' is-placeholder' : '');
            it.setAttribute('role', 'option');
            it.dataset.value = opt.value;
            it.disabled = opt.disabled;
            var span = document.createElement('span');
            span.textContent = opt.textContent.trim();
            var check = document.createElement('i');
            check.className = 'bi bi-check2';
            it.appendChild(span);
            it.appendChild(check);
            it.addEventListener('click', function () { choose(opt.value); });
            menu.appendChild(it);
            items.push(it);
        });

        function refresh() {
            var cur = select.options[select.selectedIndex];
            label.textContent = cur ? cur.textContent.trim() : '';
            btn.classList.toggle('is-placeholder', !cur || cur.value === '');
            items.forEach(function (it) {
                var on = it.dataset.value === select.value;
                it.classList.toggle('is-selected', on);
                it.setAttribute('aria-selected', on ? 'true' : 'false');
            });
            btn.disabled = select.disabled;
            wrap.classList.toggle('is-disabled', select.disabled);
        }

        function open() {
            if (select.disabled) return;
            closeAll(wrap);
            menu.hidden = false;
            wrap.classList.add('is-open');
            var card = wrap.closest('.card');
            if (card) card.classList.add('vl-raise');
            btn.setAttribute('aria-expanded', 'true');
            var rect = btn.getBoundingClientRect();
            var need = Math.min(menu.scrollHeight, 264) + 14;
            var below = window.innerHeight - rect.bottom;
            wrap.classList.toggle('drop-up', below < need && rect.top > below);
            var sel = menu.querySelector('.is-selected') || items[0];
            if (sel) { sel.focus({ preventScroll: true }); sel.scrollIntoView({ block: 'nearest' }); }
        }

        function close() {
            menu.hidden = true;
            wrap.classList.remove('is-open', 'drop-up');
            var card = wrap.closest('.card');
            if (card) card.classList.remove('vl-raise');
            btn.setAttribute('aria-expanded', 'false');
        }
        wrap._vlClose = close;

        function choose(value) {
            var changed = select.value !== value;
            select.value = value;
            refresh();
            close();
            btn.focus();
            if (changed) select.dispatchEvent(new Event('change', { bubbles: true }));
        }

        btn.addEventListener('click', function () { wrap.classList.contains('is-open') ? close() : open(); });
        btn.addEventListener('keydown', function (e) {
            if (e.key === 'ArrowDown' || e.key === 'ArrowUp') { e.preventDefault(); open(); }
        });
        menu.addEventListener('keydown', function (e) {
            var enabled = items.filter(function (i) { return !i.disabled; });
            var idx = enabled.indexOf(document.activeElement);
            if (e.key === 'ArrowDown') { e.preventDefault(); (enabled[idx + 1] || enabled[0]).focus(); }
            else if (e.key === 'ArrowUp') { e.preventDefault(); (enabled[idx - 1] || enabled[enabled.length - 1]).focus(); }
            else if (e.key === 'Home') { e.preventDefault(); enabled[0].focus(); }
            else if (e.key === 'End') { e.preventDefault(); enabled[enabled.length - 1].focus(); }
            else if (e.key === 'Escape') { e.preventDefault(); close(); btn.focus(); }
            else if (e.key === 'Tab') { close(); }
        });

        select.addEventListener('change', refresh);
        if (select.form) select.form.addEventListener('reset', function () { setTimeout(refresh, 0); });
        new MutationObserver(refresh).observe(select, { attributes: true, attributeFilter: ['disabled'] });

        select._vlRefresh = refresh;
        refresh();
    }

    document.addEventListener('click', function (e) {
        document.querySelectorAll('.vl-select.is-open').forEach(function (w) {
            if (!w.contains(e.target) && w._vlClose) w._vlClose();
        });
    });

    function init() { document.querySelectorAll('select.form-select').forEach(enhance); }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init); else init();
    window.vlEnhanceSelects = init;
})();
