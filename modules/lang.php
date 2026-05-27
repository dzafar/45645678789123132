<?php
$translations = pll_the_languages(
  array(
    "raw" => 1,
    'show_flags' => true,
  )
);
$current_language = pll_current_language();
?>


<div class="lang load-on-vissible--js" data-module="./modules/lazyLoad.js,./modules/lang.js">
  <div class="lang__current">
    <span><?= $translations[$current_language]['name'] ?></span>

    <div>
      <svg xmlns="http://www.w3.org/2000/svg" width="8" height="5" viewBox="0 0 8 5" fill="none">
        <path d="M7.47388 0.926758L4.08516 3.79563C4.08516 3.79563 0.791335 1.00715 0.698387 0.928695" stroke="white"
          stroke-width="0.968562" />
      </svg>
    </div>

  </div>
  <div class="lang__drop">
    <span class="lang__drop-item lang__drop-item--current">
      <?= $translations[$current_language]['name'] ?>
    </span>
    <?php foreach ($translations as $slug => $translation): ?>
      <?php if ($slug !== $current_language): ?>

        <?php
        if ($translation["slug"] != 'th') {
          ?>

          <a class="lang__drop-item" href="<?= $translation["url"]; ?>">
            <?= $translation["name"]; ?>
          </a>

          <?php
        }
        ?>

      <?php endif; ?>
    <?php endforeach; ?>
  </div>
</div>