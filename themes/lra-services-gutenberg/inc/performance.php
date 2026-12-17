<?php
/**
 * Performance: preload the critical fonts, drop the emoji script.
 *
 * @package LraServices\Theme
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

add_action(
    'wp_head',
    static function (): void {
        $fonts = [
            'assets/fonts/open-sans-latin-variable.woff2',
            'assets/fonts/lato-latin-400.woff2',
        ];

        foreach ($fonts as $font) {
            printf(
                '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
                esc_url(get_theme_file_uri($font))
            );
        }
    },
    1
);

/**
 * Drop the emoji detection script and styles (saves a request on every page).
 */
add_action(
    'init',
    static function (): void {
        remove_action('wp_head', 'print_emoji_detection_script', 7);
        remove_action('wp_print_styles', 'print_emoji_styles');
        remove_action('admin_print_scripts', 'print_emoji_detection_script');
        remove_action('admin_print_styles', 'print_emoji_styles');
    }
);
