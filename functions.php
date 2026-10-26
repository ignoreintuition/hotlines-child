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

/**
 * Use the existing templates page instead of WooCommerce's separate downloads.
 * Resolve its permalink so links follow the site's configured domain.
 */
function hotlines_templates_url() {
    foreach ( array( 'templates', 'library' ) as $path ) {
        $page = get_page_by_path( $path );
        if ( $page && 'publish' === $page->post_status ) {
            return get_permalink( $page );
        }
    }

    return home_url( '/templates/' );
}

function hotlines_account_templates_menu( $items ) {
    if ( isset( $items['downloads'] ) ) {
        $items['downloads'] = __( 'My Templates', 'hotlines' );
    }
    return $items;
}
add_filter( 'woocommerce_account_menu_items', 'hotlines_account_templates_menu', 20 );

function hotlines_account_templates_endpoint_url( $url, $endpoint, $value, $permalink ) {
    if ( 'downloads' === $endpoint ) {
        return hotlines_templates_url();
    }
    return $url;
}
add_filter( 'woocommerce_get_endpoint_url', 'hotlines_account_templates_endpoint_url', 20, 4 );

/** Redirect bookmarks to the old account downloads screen as well. */
function hotlines_redirect_account_downloads() {
    if ( function_exists( 'is_account_page' ) && is_account_page()
        && function_exists( 'is_wc_endpoint_url' ) && is_wc_endpoint_url( 'downloads' ) ) {
        wp_safe_redirect( hotlines_templates_url() );
        exit;
    }
}
add_action( 'template_redirect', 'hotlines_redirect_account_downloads' );
