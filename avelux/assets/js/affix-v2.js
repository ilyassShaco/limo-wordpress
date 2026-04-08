const nav = document.querySelector('[data-spy="affix"]');
let lastScroll = 0;
const offsetTop = 100;

function updateAffix() {
    const current = window.pageYOffset;
    const mobileOpen = jQuery('.lte-navbar-custom-mobile').hasClass('show');

    if (current <= offsetTop) {
        nav.classList.remove('affix-hide', 'affix-bottom');
        nav.classList.add('affix', 'affix-top');
        lastScroll = current;
        return;
    }

    if (current > lastScroll) {
        if (!mobileOpen) {
            nav.classList.add('affix-hide');
        }
    } else {
        nav.classList.remove('affix-hide');
        nav.classList.add('affix');
    }

    nav.classList.remove('affix-top');
    lastScroll = current;
}

window.addEventListener('scroll', updateAffix, { passive: true });
window.addEventListener('load', updateAffix);
