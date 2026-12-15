/**
 * Dropdown kustom: semua <select class="shadcn-input"> diganti tampilan baru.
 * <select> asli tetap ada (disembunyikan) dan menjadi sumber nilai yang dikirim form.
 */
const CHEVRON = '<svg class="cs-chevron" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>';
const CHECK = '<svg class="cs-check" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>';

function enhanceSelect(select) {
    if (select.dataset.enhanced) {
        return;
    }
    select.dataset.enhanced = '1';

    const wrap = document.createElement('div');
    wrap.className = 'cs';

    const trigger = document.createElement('button');
    trigger.type = 'button';
    trigger.className = 'shadcn-input cs-trigger';
    trigger.setAttribute('aria-haspopup', 'listbox');
    trigger.setAttribute('aria-expanded', 'false');
    if (select.classList.contains('border-red-500')) {
        trigger.classList.add('border-red-500');
    }
    if (select.id) {
        trigger.id = `${select.id}-trigger`;
        document.querySelectorAll(`label[for="${select.id}"]`).forEach((label) => {
            label.addEventListener('click', () => trigger.focus());
        });
    }

    const label = document.createElement('span');
    label.className = 'cs-label';
    trigger.append(label);
    trigger.insertAdjacentHTML('beforeend', CHEVRON);

    const backdrop = document.createElement('div');
    backdrop.className = 'cs-backdrop';

    const panel = document.createElement('ul');
    panel.className = 'cs-panel';
    panel.setAttribute('role', 'listbox');
    panel.tabIndex = -1;

    const items = Array.from(select.options).map((option, index) => {
        const li = document.createElement('li');
        li.className = 'cs-option';
        li.setAttribute('role', 'option');
        li.dataset.index = String(index);
        if (option.value === '') {
            li.classList.add('cs-empty');
        }
        const text = document.createElement('span');
        text.textContent = option.textContent.trim();
        li.append(text);
        li.insertAdjacentHTML('beforeend', CHECK);
        panel.append(li);

        return li;
    });

    let active = select.selectedIndex;

    function paint() {
        const current = select.options[select.selectedIndex];
        label.textContent = current ? current.textContent.trim() : '';
        label.classList.toggle('cs-placeholder', !current || current.value === '');
        items.forEach((li, i) => {
            li.setAttribute('aria-selected', String(i === select.selectedIndex));
            li.classList.toggle('cs-selected', i === select.selectedIndex);
            li.classList.toggle('cs-active', i === active);
        });
    }

    function isOpen() {
        return wrap.classList.contains('cs-open');
    }

    function place() {
        wrap.classList.remove('cs-up');
        const rect = trigger.getBoundingClientRect();
        const below = window.innerHeight - rect.bottom;
        const needed = Math.min(panel.scrollHeight, 240) + 12;
        if (below < needed && rect.top > below) {
            wrap.classList.add('cs-up');
        }
    }

    function open() {
        if (isOpen()) {
            return;
        }
        active = select.selectedIndex;
        place();
        wrap.classList.add('cs-open');
        trigger.setAttribute('aria-expanded', 'true');
        paint();
        items[active]?.scrollIntoView({ block: 'nearest' });
    }

    function close(refocus = false) {
        wrap.classList.remove('cs-open');
        trigger.setAttribute('aria-expanded', 'false');
        if (refocus) {
            trigger.focus();
        }
    }

    function choose(index) {
        select.selectedIndex = index;
        select.dispatchEvent(new Event('change', { bubbles: true }));
        paint();
        close(true);
    }

    function move(step) {
        active = (active + step + items.length) % items.length;
        paint();
        items[active].scrollIntoView({ block: 'nearest' });
    }

    trigger.addEventListener('click', () => (isOpen() ? close() : open()));
    backdrop.addEventListener('click', () => close());
    items.forEach((li, i) => {
        li.addEventListener('click', () => choose(i));
        li.addEventListener('mousemove', () => {
            if (active !== i) {
                active = i;
                paint();
            }
        });
    });

    trigger.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
            event.preventDefault();
            isOpen() ? move(event.key === 'ArrowDown' ? 1 : -1) : open();
        } else if (event.key === 'Enter' || event.key === ' ') {
            event.preventDefault();
            isOpen() ? choose(active) : open();
        } else if (event.key === 'Escape' && isOpen()) {
            event.preventDefault();
            close(true);
        } else if (event.key === 'Tab') {
            close();
        }
    });

    document.addEventListener('click', (event) => {
        if (isOpen() && !wrap.contains(event.target)) {
            close();
        }
    });

    select.addEventListener('change', paint);
    select.hidden = true;
    select.parentNode.insertBefore(wrap, select);
    wrap.append(trigger, backdrop, panel, select);
    paint();
}

/**
 * Toast (khusus layar desktop). Di layar kecil pesan tampil sebagai alert di dalam halaman.
 */
const TOAST_ICONS = {
    success: '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>',
    error: '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 8v4"/><path d="M12 16h.01"/></svg>',
    close: '<svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>',
};

const TOAST_MS = 4500;

function toast(type, message) {
    const root = document.getElementById('toast-root');
    if (!root || !message) {
        return;
    }

    const el = document.createElement('div');
    el.className = `toast toast-${type}`;
    el.setAttribute('role', type === 'error' ? 'alert' : 'status');

    const icon = document.createElement('span');
    icon.className = 'toast-icon';
    icon.innerHTML = TOAST_ICONS[type] ?? TOAST_ICONS.success;

    const text = document.createElement('p');
    text.className = 'toast-text';
    text.textContent = message;

    const closeButton = document.createElement('button');
    closeButton.type = 'button';
    closeButton.className = 'toast-close';
    closeButton.setAttribute('aria-label', 'Tutup');
    closeButton.innerHTML = TOAST_ICONS.close;

    const bar = document.createElement('span');
    bar.className = 'toast-bar';
    bar.style.animationDuration = `${TOAST_MS}ms`;

    el.append(icon, text, closeButton, bar);
    root.append(el);
    setTimeout(() => el.classList.add('toast-in'), 20);

    let timer;
    const dismiss = () => {
        clearTimeout(timer);
        el.classList.remove('toast-in');
        el.classList.add('toast-out');
        setTimeout(() => el.remove(), 250);
    };
    const start = () => {
        el.classList.remove('toast-paused');
        timer = setTimeout(dismiss, TOAST_MS);
    };

    closeButton.addEventListener('click', dismiss);
    el.addEventListener('mouseenter', () => {
        clearTimeout(timer);
        el.classList.add('toast-paused');
    });
    el.addEventListener('mouseleave', () => {
        bar.style.animation = 'none';
        void bar.offsetWidth;
        bar.style.animation = '';
        bar.style.animationDuration = `${TOAST_MS}ms`;
        start();
    });
    start();
}

window.toast = toast;

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('select.shadcn-input').forEach(enhanceSelect);

    const flash = document.getElementById('flash-data');
    if (flash) {
        toast('success', flash.dataset.success);
        toast('error', flash.dataset.error);
        toast('error', flash.dataset.validation);
    }
});
