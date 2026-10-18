<?php
/**
 * PyroPaths child theme setup.
 *
 * The project began as HotLines, so existing function names and CSS handles are
 * intentionally retained to avoid breaking any code that may reference them.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function hotlines_enqueue_styles() {
    wp_enqueue_style(
        'astra-parent',
        get_template_directory_uri() . '/style.css'
    );

    $brand_css = get_stylesheet_directory() . '/assets/css/hotlines.css';
    $version   = file_exists( $brand_css ) ? (string) filemtime( $brand_css ) : '1.1.0';

    wp_enqueue_style(
        'hotlines-style',
        get_stylesheet_directory_uri() . '/assets/css/hotlines.css',
        array( 'astra-parent' ),
        $version
    );
}
add_action( 'wp_enqueue_scripts', 'hotlines_enqueue_styles', 20 );

/**
 * Make the PyroPaths palette available in the block editor so new content can
 * use the same colors as the front-end theme.
 */
function hotlines_editor_brand_support() {
    add_theme_support(
        'editor-color-palette',
        array(
            array(
                'name'  => __( 'PyroPaths Onyx', 'hotlines' ),
                'slug'  => 'pyropaths-onyx',
                'color' => '#161616',
            ),
            array(
                'name'  => __( 'PyroPaths Taupe', 'hotlines' ),
                'slug'  => 'pyropaths-taupe',
                'color' => '#4A4540',
            ),
            array(
                'name'  => __( 'PyroPaths Bone', 'hotlines' ),
                'slug'  => 'pyropaths-bone',
                'color' => '#EDE4D4',
            ),
            array(
                'name'  => __( 'PyroPaths Red Ochre', 'hotlines' ),
                'slug'  => 'pyropaths-red-ochre',
                'color' => '#BA582B',
            ),
            array(
                'name'  => __( 'PyroPaths Chestnut', 'hotlines' ),
                'slug'  => 'pyropaths-chestnut',
                'color' => '#8C2F1E',
            ),
            array(
                'name'  => __( 'PyroPaths Goldenrod', 'hotlines' ),
                'slug'  => 'pyropaths-goldenrod',
                'color' => '#D6A23A',
            ),
        )
    );
}
add_action( 'after_setup_theme', 'hotlines_editor_brand_support', 20 );
