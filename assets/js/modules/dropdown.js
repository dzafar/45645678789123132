const dropdowns = document.querySelectorAll('.dropdown');

function initDropdowns() {
    const isDesktop = window.innerWidth > 768;

    dropdowns.forEach(dropdown => {
        dropdown.removeEventListener('mouseenter', dropdown.openHandler);
        dropdown.removeEventListener('mouseleave', dropdown.closeHandler);
        dropdown.removeEventListener('click', dropdown.clickHandler);

        dropdown.openHandler = function () {
            closeAllDropdowns();
            dropdown.classList.add('active');
        };

        dropdown.closeHandler = function () {
            dropdown.classList.remove('active');
        };

        dropdown.clickHandler = function (e) {
            e.stopPropagation();
            const wasActive = dropdown.classList.contains('active');
            closeAllDropdowns();
            if (!wasActive) {
                dropdown.classList.add('active');
            }
        };

        if (isDesktop) {
            dropdown.addEventListener('mouseenter', dropdown.openHandler);
            dropdown.addEventListener('mouseleave', dropdown.closeHandler);
        } else {
            dropdown.addEventListener('click', dropdown.clickHandler);
        }
    });

    if (!isDesktop) {
        document.addEventListener('click', closeAllDropdowns);
    } else {
        document.removeEventListener('click', closeAllDropdowns);
    }
}

function closeAllDropdowns() {
    dropdowns.forEach(dropdown => dropdown.classList.remove('active'));
}

window.addEventListener('resize', initDropdowns);
initDropdowns();