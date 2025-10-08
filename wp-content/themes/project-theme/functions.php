<?php
function vendor_styles()
{
    wp_enqueue_style('vendor-styles', get_stylesheet_directory_uri() . '/styles/vendor.css', false);
}
add_action('wp_enqueue_scripts', 'vendor_styles');

/// check for webp support

// function webp_upload_mimes( $existing_mimes ) {
//     $existing_mimes['webp'] = 'image/webp';
//     return $existing_mimes;
// }
// add_filter( 'mime_types', 'webp_upload_mimes' );

//remove default emoji scripts
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');

function custom_google_fonts_preconnect() {
    echo '<link rel="preconnect" href="https://fonts.googleapis.com">';
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>';
}
add_action('wp_head', 'custom_google_fonts_preconnect', 5);

function custom_add_google_fonts() {
    wp_enqueue_style(
        'custom-google-fonts',
        'https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&display=swap',
        [],
        null
    );
}
add_action('wp_enqueue_scripts', 'custom_add_google_fonts');

function starter_scripts() {
    wp_deregister_script( 'jquery' );
    wp_register_script( 'jquery', includes_url( '/js/jquery/jquery.min.js' ), false, NULL, true );
    wp_enqueue_script( 'jquery' );

    // wp_enqueue_style( 'starter-style', get_stylesheet_uri() );
    // wp_enqueue_script( 'includes', get_template_directory_uri() . '/js/min/includes.min.js', '', '', true );
}
add_action( 'wp_enqueue_scripts', 'starter_scripts' );

function custom_scripts()
{
    wp_enqueue_script('vendor_javascript', get_stylesheet_directory_uri() . '/js/vendor.js', array('jquery'), filemtime(get_stylesheet_directory() . '/js/vendor.js'), true);
    wp_script_add_data('vendor_javascript', 'async', true);
    wp_enqueue_script('custom_javascript', get_stylesheet_directory_uri() . '/js/custom.js', array('jquery'), filemtime(get_stylesheet_directory() . '/js/custom.js'), true);
    wp_script_add_data('custom_javascript', 'async', true);
}
add_action('wp_enqueue_scripts', 'custom_scripts');

// ENQUEUE SCRIPTS
add_action('wp_enqueue_scripts', function () {
    // Blogs Archive Script
    if (is_page_template('archive.php')) {
        wp_enqueue_script('troo-blogs-ajax', get_stylesheet_directory_uri() . '/js/blogs_ajax.js', ['jquery'], null, true);
        wp_localize_script('troo-blogs-ajax', 'trooBlogsAjax', [
            'ajaxurl' => admin_url('admin-ajax.php'),
            'nonce'   => wp_create_nonce('troo_blogs_nonce'),
            // 'exclude' => [],
            // 'total'   => 1,
        ]);
    }
});
