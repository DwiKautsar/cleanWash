document.addEventListener('DOMContentLoaded', () => {
    const hamburger       = document.getElementById('hamburger');
    const mobileMenu      = document.getElementById('mobileMenu');
    const desktopAvatar   = document.getElementById('desktopAvatar');
    const desktopDropdown = document.getElementById('desktopDropdown');
    const navUserDesktop  = document.getElementById('navUserDesktop');

    if (hamburger && mobileMenu) {
        hamburger.addEventListener('click', (e) => {
            e.stopPropagation();
            hamburger.classList.toggle('open');
            mobileMenu.classList.toggle('open');
        });
    }

    if (desktopAvatar && desktopDropdown) {
        desktopAvatar.addEventListener('click', (e) => {
            e.stopPropagation();
            const isOpen = desktopDropdown.classList.toggle('open');
            desktopAvatar.setAttribute('aria-expanded', String(isOpen));
        });
    }

    document.addEventListener('click', (e) => {
        if (navUserDesktop && !navUserDesktop.contains(e.target)) {
            desktopDropdown?.classList.remove('open');
            desktopAvatar?.setAttribute('aria-expanded', 'false');
        }
        if (hamburger && mobileMenu &&
            !hamburger.contains(e.target) &&
            !mobileMenu.contains(e.target)) {
            hamburger.classList.remove('open');
            mobileMenu.classList.remove('open');
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && desktopDropdown?.classList.contains('open')) {
            desktopDropdown.classList.remove('open');
            desktopAvatar?.setAttribute('aria-expanded', 'false');
        }
    });
});
