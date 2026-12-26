const adminShell = document.querySelector('[data-admin-shell]');

if (adminShell) {
    const themeStorageKey = 'krunal-shoes-admin-theme';
    const themeControls = document.querySelectorAll('[data-admin-theme-option]');
    const savedTheme = window.localStorage.getItem(themeStorageKey);

    const setTheme = (theme) => {
        adminShell.dataset.adminTheme = theme;
        window.localStorage.setItem(themeStorageKey, theme);

        themeControls.forEach((control) => {
            control.setAttribute('aria-pressed', String(control.dataset.adminThemeOption === theme));
        });
    };

    setTheme(savedTheme === 'dark' ? 'dark' : 'light');

    themeControls.forEach((control) => {
        control.addEventListener('click', () => {
            if (control.dataset.adminThemeOption === 'light' || control.dataset.adminThemeOption === 'dark') {
                setTheme(control.dataset.adminThemeOption);
            }
        });
    });
}
