<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google" content="notranslate">
    <link rel="icon" href="<?= THEME_PATH; ?>/favicon.svg">
    <link rel="mask-icon" href="<?= THEME_PATH; ?>/favicon.svg">
    <link rel="shortcut icon" href="<?= THEME_PATH; ?>/favicon.svg">
    <link rel="apple-touch-icon" href="<?= THEME_PATH; ?>/favicon.svg">
    <style id="load-css"></style>
    <?php wp_head(); ?>

    <?php $option_id = Get::option_id(); ?>
</head>

<body class="notranslate">
    <div class="wrapper gap load-on-vissible--js " data-module="./modules/lazyLoad.js,./modules/header_fix.js?v=1.02">
        <header class="header">
            <h2>header</h2>
        </header>