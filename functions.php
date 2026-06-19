<?php

function hotlines_enqueue_styles() {

    wp_enqueue_style(
        'astra-parent',
        get_template_directory_uri() . '/style.css'
    );

    wp_enqueue_style(
        'hotlines-style',
        get_stylesheet_directory_uri() . '/assets/css/hotlines.css',
        array('astra-parent'),
        '1.0'
    );
}

add_action('wp_enqueue_scripts', 'hotlines_enqueue_styles');
