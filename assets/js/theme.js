(() => {
    const key = 'cyberzone_theme';
    const system = matchMedia('(prefers-color-scheme: dark)');
    const modes = ['system', 'light', 'dark'];
    let mode = 'system';
    try {
        const saved = localStorage.getItem(key);
        if (modes.includes(saved)) mode = saved;
    } catch {
        // Системная тема доступна и при отключённом хранилище.
    }

    function apply() {
        document.documentElement.dataset.theme = mode === 'system'
            ? (system.matches ? 'dark' : 'light')
            : mode;
    }

    apply();
    system.addEventListener('change', apply);
    document.addEventListener('DOMContentLoaded', () => {
        const picker = document.querySelector('[data-theme-picker]');
        if (!picker) return;
        picker.value = mode;
        picker.addEventListener('change', () => {
            mode = picker.value;
            apply();
            try {
                localStorage.setItem(key, mode);
            } catch {
                // Выбранная тема действует до закрытия страницы.
            }
        });
    });
})();
