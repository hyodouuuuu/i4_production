<script>
document.addEventListener('DOMContentLoaded', function () {
    document.addEventListener('click', async function (event) {
        const trigger = event.target.closest('[data-menu-trigger]');
        if (trigger) {
            const menu = trigger.closest('[data-forum-menu]');
            const popover = menu.querySelector('[data-menu-popover]');
            const open = popover.hidden;

            document.querySelectorAll('[data-menu-popover]').forEach(item => {
                item.hidden = true;
                item.closest('[data-forum-menu]')?.querySelector('[data-menu-trigger]')?.setAttribute('aria-expanded', 'false');
            });

            popover.hidden = !open;
            trigger.setAttribute('aria-expanded', String(open));
            return;
        }

        const copyButton = event.target.closest('[data-copy-url]');
        if (copyButton) {
            const originalLabel = copyButton.dataset.originalLabel || copyButton.textContent;
            copyButton.dataset.originalLabel = originalLabel;
            try {
                if (navigator.clipboard?.writeText) {
                    try {
                        await navigator.clipboard.writeText(copyButton.dataset.copyUrl);
                    } catch {
                        if (!copyUsingFallback(copyButton.dataset.copyUrl)) throw new Error('Clipboard write failed');
                    }
                } else if (!copyUsingFallback(copyButton.dataset.copyUrl)) {
                    throw new Error('Clipboard is unavailable');
                }

                copyButton.textContent = 'Tautan disalin';
                window.setTimeout(() => copyButton.textContent = originalLabel, 1800);
            } catch {
                copyButton.textContent = 'Gagal menyalin tautan';
                window.setTimeout(() => copyButton.textContent = originalLabel, 2500);
            }
            return;
        }

        if (!event.target.closest('[data-forum-menu]')) {
            document.querySelectorAll('[data-menu-popover]').forEach(item => {
                item.hidden = true;
                item.closest('[data-forum-menu]')?.querySelector('[data-menu-trigger]')?.setAttribute('aria-expanded', 'false');
            });
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key !== 'Escape') return;
        document.querySelectorAll('[data-menu-popover]').forEach(item => {
            item.hidden = true;
            item.closest('[data-forum-menu]')?.querySelector('[data-menu-trigger]')?.setAttribute('aria-expanded', 'false');
        });
    });

    function copyUsingFallback(text) {
        const input = document.createElement('textarea');
        input.value = text;
        input.setAttribute('readonly', '');
        input.style.position = 'fixed';
        input.style.opacity = '0';
        document.body.appendChild(input);
        input.select();
        try {
            return document.execCommand('copy');
        } finally {
            input.remove();
        }
    }
});
</script>
