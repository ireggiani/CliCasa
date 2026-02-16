<?php
/**
 * CliCasa theme functions and definitions
 */

if (!function_exists('clicasa_setup')):
    function clicasa_setup()
    {
        add_theme_support('title-tag');
        add_theme_support('post-thumbnails');
        add_theme_support('custom-logo');

        register_nav_menus(array(
            'primary' => esc_html__('Primary Menu', 'clicasa'),
            'footer-menu' => esc_html__('Footer Menu', 'clicasa'),
        ));
    }
endif;
add_action('after_setup_theme', 'clicasa_setup');

/**
 * Enqueue scripts and styles
 */
function clicasa_scripts()
{
    // Fonts: Lato (300, 400, 700, 900)
    wp_enqueue_style('clicasa-fonts', 'https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700;900&display=swap', array(), null);

    // Global Styles
    wp_enqueue_style('clicasa-global', get_template_directory_uri() . '/assets/css/global.css', array(), '1.0.0');
    wp_enqueue_style('clicasa-footer', get_template_directory_uri() . '/assets/css/footer.css', array('clicasa-global'), '1.0.0');

    // Lightbox Assets
    wp_enqueue_style('clicasa-lightbox', get_template_directory_uri() . '/assets/css/lightbox.css', array(), '1.0.0');
    wp_enqueue_script('clicasa-lightbox', get_template_directory_uri() . '/assets/js/lightbox.js', array(), '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'clicasa_scripts');

/**
 * Disable Gutenberg
 */
add_filter('use_block_editor_for_post_type', '__return_false', 10);
add_filter('use_widgets_block_editor', '__return_false');

/**
 * Enable SVG Uploads
 */
function clicasa_mime_types($mimes)
{
    $mimes['svg'] = 'image/svg+xml';
    return $mimes;
}
add_filter('upload_mimes', 'clicasa_mime_types');

function clicasa_fix_svg()
{
    echo '<style type="text/css">
        .attachment-266x266, .thumbnail img {
             width: 100% !important;
             height: auto !important;
        }
        </style>';
}
add_action('admin_head', 'clicasa_fix_svg');
