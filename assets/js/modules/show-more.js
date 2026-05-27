jQuery(document).ready(function ($) {
    let block_cost;
    function updateBlockCost() {
        const width = window.innerWidth;

        if (width > 1024) {
            block_cost = 10;
        } else if (width > 765) {
            block_cost = 6;
        } else if (width > 0) {
            block_cost = 5;
        }
    }

    updateBlockCost();
    window.addEventListener('resize', updateBlockCost);

    const $items = $('.copyright__item');
    const $btn = $('.show-more');
    let isOpen = false;

    $items.each(function (i) {
        if (i >= block_cost) $(this).hide();
    });

    if ($items.length <= block_cost) {
        $btn.hide();
    } else {
        $btn.find('span:last').hide();
    }

    $btn.on('click', function () {
        if (!isOpen) {
            $items.each(function (i) {
                if (i >= block_cost) $(this).slideDown(300);
            });
            $(this).find('span:first').hide();
            $(this).find('span:last').show();
            isOpen = true;
        } else {
            $items.each(function (i) {
                if (i >= block_cost) $(this).slideUp(300);
            });
            $(this).find('span:first').show();
            $(this).find('span:last').hide();
            isOpen = false;
        }
    });
});
