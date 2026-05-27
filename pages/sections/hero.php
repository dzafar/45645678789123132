<?php defined('ABSPATH') || exit; ?>
<?php
$image = get_field('hero_image');
// $image = Image::get_image_attrs(image: $image);
$image = '';
?>

<div class="hero">
   <img src="<?= $image['url']; ?>" srcset="<?= $image['srcset']; ?>" alt="<?= $image['alt']; ?>"
      sizes="<?= $image['sizes']; ?>">

   <h1>
      <!-- разбиваю на отдельные слова  -->
      <?php
      $name = get_field("main_title");
      $words = explode(" ", $name);
      $i = 1;
      foreach ($words as $word): ?>
         <span class="world<?= $i; ?>"><?= $word; ?></span>
         <?php $i++; endforeach; ?>
   </h1>

   <?php if (have_rows('banner_items')): ?>
      <div class="banner-items">
         <?php foreach (get_field('banner_items') as $row): ?>
            <div class="banner-item">
               <?= $row['item']; ?>
            </div>
         <?php endforeach; ?>
      </div>
   <?php endif; ?>
</div>