<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/* ---------- ACTIONS (5) ---------- */

// 1. Enqueue child + custom styles
add_action( 'wp_enqueue_scripts', function () {
    wp_enqueue_style(
        'gp-child',
        get_stylesheet_uri(),
        array( 'generate-style' ),
        wp_get_theme()->get( 'Version' )
    );
    wp_enqueue_style(
        'arman-custom',
        get_stylesheet_directory_uri() . '/assets/css/custom.css',
        array( 'gp-child' ),
        filemtime( get_stylesheet_directory() . '/assets/css/custom.css' )
    );
}, 20 );

// 2. Theme supports
add_action( 'after_setup_theme', function () {
    add_theme_support( 'custom-logo' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'responsive-embeds' );
} );

// 3. Meta tags in <head>
add_action( 'wp_head', function () {
    echo '<meta name="theme-color" content="#1e293b">' . "\n";
    echo '<meta name="developer" content="Muhammad Arman">' . "\n";
} );

// 4. Custom footer bar
add_action( 'wp_footer', function () {
    echo '<div class="arman-footer">Muhammad Arman | WordPress Phase 1 Project &copy; ' . date( 'Y' ) . '</div>';
} );

// 5. Dashboard widget
add_action( 'wp_dashboard_setup', function () {
    wp_add_dashboard_widget( 'arman_dev_widget', 'Dev Environment Info', function () {
        echo '<p>PHP: ' . esc_html( PHP_VERSION ) . '</p>';
        echo '<p>WordPress: ' . esc_html( get_bloginfo( 'version' ) ) . '</p>';
        echo '<p>Debug: ' . ( WP_DEBUG ? 'ON' : 'OFF' ) . '</p>';
    } );
} );

/* ---------- FILTERS (3) ---------- */

// 1. Custom "read more" link for excerpts
add_filter( 'excerpt_more', function () {
    return '... <a href="' . esc_url( get_permalink() ) . '">Continue reading</a>';
} );

// 2. Reading time before post content
add_filter( 'the_content', function ( $content ) {
    if ( is_single() && in_the_loop() && is_main_query() ) {
        $mins = max( 1, ceil( str_word_count( wp_strip_all_tags( $content ) ) / 200 ) );
        return '<p class="reading-time">Reading time: ' . $mins . ' min</p>' . $content;
    }
    return $content;
} );

// 3. Login page logo title
add_filter( 'login_headertext', fn() => 'Arman Dev Lab' );

/* ---------- CUSTOM ROLE ---------- */

add_action( 'after_switch_theme', function () {
    add_role( 'support_agent', 'Support Agent', array(
        'read'              => true,
        'edit_posts'        => true,
        'edit_pages'        => true,
        'moderate_comments' => true,
        'upload_files'      => true,
    ) );
} );

// 1. Custom "read more" link for excerpts
add_filter( 'excerpt_more', function () {
    return '... <a href="' . esc_url( get_permalink() ) . '">Continue reading</a>';
}, 99 );