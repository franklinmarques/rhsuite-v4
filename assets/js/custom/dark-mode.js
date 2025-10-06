window.toggleDarkMode = (theme = '') => {
    if (theme === 'dark' || theme === 'light') {
        localStorage.setItem('rhsuite_theme', theme);
        document.querySelectorAll('.display-dark').forEach(element => {
            element.style.display = (theme === 'dark' ? '' : 'none');
        });
        document.querySelectorAll('.display-light').forEach(element => {
            element.style.display = (theme === 'light' ? '' : 'none');
        });
        document.querySelectorAll('.display-auto').forEach(element => {
            element.style.display = 'none';
        });
        document.querySelectorAll('.visible-dark').forEach(element => {
            element.style.visibility = (theme === 'dark' ? '' : 'hidden');
        });
        document.querySelectorAll('.visible-light').forEach(element => {
            element.style.visibility = (theme === 'light' ? '' : 'hidden');
        });
        document.querySelectorAll('.visible-auto').forEach(element => {
            element.style.visibility = 'hidden';
        });
    } else {
        localStorage.removeItem('rhsuite_theme');
        theme = window?.matchMedia('(prefers-color-scheme: dark)')?.matches ? 'dark' : 'light';
        document.querySelectorAll('.display-dark, .display-light').forEach(element => {
            element.style.display = 'none';
        });
        document.querySelectorAll('.display-auto').forEach(element => {
            element.style.display = '';
        });
        document.querySelectorAll('.visible-dark, .visible-light').forEach(element => {
            element.style.visibility = 'hidden';
        });
        document.querySelectorAll('.visible-auto').forEach(element => {
            element.style.visibility = '';
        });
    }
    document.querySelector('html').setAttribute('data-bs-theme', theme);
};

toggleDarkMode(localStorage.getItem('rhsuite_theme'));
