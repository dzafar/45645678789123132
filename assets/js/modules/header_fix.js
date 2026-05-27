const header = document.querySelector('.header');

function checkScroll() {
    let scrollThreshold;

    if (window.innerWidth >= 1024) {
        scrollThreshold = window.innerWidth * 0.45313;
    } else if (window.innerWidth >= 768) {
        scrollThreshold = window.innerWidth * 1.20312;
    } else {
        scrollThreshold = window.innerWidth * 1.632;
    }

    if (window.scrollY > scrollThreshold) {
        header.classList.add('scrolled');
    } else {
        header.classList.remove('scrolled');
    }
}

window.addEventListener('scroll', checkScroll);
window.addEventListener('resize', checkScroll);
window.addEventListener('load', checkScroll);
setTimeout(checkScroll, 50);
