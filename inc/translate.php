<?php
defined('ABSPATH') || exit;

// Buttons
pll_register_string('btn-submit', 'Submit application', 'Buttons', false);



$translate = [
    'Телефон' => [
        'en' => 'Phone',
        'ru' => 'Телефон',
        'de' => 'Telefon'
    ],
    'Email' => [
        'en' => 'Email',
        'ru' => 'Email',
        'de' => 'Email'
    ]
];

foreach ($translate as $key => $langs) :

    pll_register_string($key, $langs['en'], 'theme');

    foreach ($langs as $lang => $text) :
        pll_translate_string($langs['en'], $text, $lang);
    endforeach;

endforeach;
