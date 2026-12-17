<?php
/**
 * Theme bootstrap: fonts, section styles, images and small front-end tweaks.
 *
 * @package LraServices\Theme
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

require_once __DIR__ . '/inc/styles.php';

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
 * Mark the navigation link that matches the current URL as active.
 *
 * Menu links are plain relative URLs (so the theme stays portable between sites),
 * which core does not flag as "current", so we do it here.
 */
add_filter(
    'render_block',
    static function (string $content, array $block): string {
        if (!in_array($block['blockName'], ['core/navigation-link', 'core/navigation-submenu'], true) || '' === $content) {
            return $content;
        }

        $current = trailingslashit((string) wp_parse_url(add_query_arg([]), PHP_URL_PATH));
        $home    = trailingslashit((string) wp_parse_url(home_url('/'), PHP_URL_PATH));
        $url     = (string) ($block['attrs']['url'] ?? '');
        $target  = trailingslashit((string) wp_parse_url($url, PHP_URL_PATH));

        if ('' === $url || '/' === $target && '/' !== $home) {
            $target = $home;
        } elseif (!str_starts_with($target, $home)) {
            $target = trailingslashit($home) . ltrim($target, '/');
        }

        $is_home   = $target === $home;
        $is_active = $is_home ? $current === $home : ('core/navigation-submenu' === $block['blockName']
            ? str_starts_with($current, $target)
            : $current === $target);

        if (!$is_active) {
            return $content;
        }

        $tags = new WP_HTML_Tag_Processor($content);

        if ($tags->next_tag('li')) {
            $tags->add_class('current-menu-item');
        }

        if ($tags->next_tag('a')) {
            $tags->set_attribute('aria-current', 'page');
        }

        return $tags->get_updated_html();
    },
    10,
    2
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

/**
 * Hero photo: AVIF in three sizes, loaded with high priority.
 *
 * The pattern stores one URL (the 1280px file). Here we add a srcset so phones
 * download the 768px file and big screens the 1920px one, and drop lazy-loading
 * because this image is the first thing visitors see (it is the LCP element).
 *
 * @return array<string, string> width => URL
 */
function lra_hero_sources(): array
{
    return [
        '768'  => get_theme_file_uri('assets/images/hero-768.avif'),
        '1280' => get_theme_file_uri('assets/images/hero-1280.avif'),
        '1920' => get_theme_file_uri('assets/images/hero-1920.avif'),
    ];
}

function lra_hero_srcset(): string
{
    $parts = [];
    foreach (lra_hero_sources() as $width => $url) {
        $parts[] = esc_url($url) . ' ' . $width . 'w';
    }

    return implode(', ', $parts);
}

add_filter(
    'render_block_core/cover',
    static function (string $content): string {
        if (!str_contains($content, 'lra-hero')) {
            return $content;
        }

        $tags = new WP_HTML_Tag_Processor($content);

        while ($tags->next_tag('img')) {
            if (!$tags->has_class('wp-block-cover__image-background')) {
                continue;
            }

            $tags->set_attribute('srcset', lra_hero_srcset());
            $tags->set_attribute('sizes', '100vw');
            $tags->set_attribute('fetchpriority', 'high');
            $tags->set_attribute('decoding', 'async');
            $tags->remove_attribute('loading');
            $tags->set_attribute('width', '1280');
            $tags->set_attribute('height', '853');
            break;
        }

        return $tags->get_updated_html();
    }
);

add_action(
    'wp_head',
    static function (): void {
        if (!is_front_page()) {
            return;
        }

        printf(
            '<link rel="preload" as="image" type="image/avif" imagesrcset="%s" imagesizes="100vw" fetchpriority="high">' . "\n",
            esc_attr(lra_hero_srcset())
        );
    },
    2
);

/**
 * Service slider photos: add a 2x srcset (the pattern stores the 500px file).
 * The first slide is visible on load, so only the others are lazy-loaded.
 */
add_filter(
    'render_block_core/cover',
    static function (string $content): string {
        if (!str_contains($content, 'lra-slide')) {
            return $content;
        }

        $tags = new WP_HTML_Tag_Processor($content);

        if (!$tags->next_tag(['tag_name' => 'img', 'class_name' => 'wp-block-cover__image-background'])) {
            return $content;
        }

        $src = (string) $tags->get_attribute('src');

        if (!str_ends_with($src, '-500.avif')) {
            return $content;
        }

        $retina = substr($src, 0, -9) . '-1000.avif';
        $tags->set_attribute('srcset', esc_url($src) . ' 500w, ' . esc_url($retina) . ' 1000w');
        $tags->set_attribute('sizes', '(max-width: 540px) 100vw, 500px');
        $tags->set_attribute('width', '500');
        $tags->set_attribute('height', '400');
        $tags->set_attribute('decoding', 'async');
        $tags->set_attribute('loading', str_contains($content, 'lra-slide--first') ? 'eager' : 'lazy');

        return $tags->get_updated_html();
    }
);

/**
 * Sector card photos: add a 2x srcset (the pattern stores the 414px file).
 */
add_filter(
    'render_block_core/cover',
    static function (string $content): string {
        if (!str_contains($content, 'lra-sector')) {
            return $content;
        }

        $tags = new WP_HTML_Tag_Processor($content);

        if (!$tags->next_tag(['tag_name' => 'img', 'class_name' => 'wp-block-cover__image-background'])) {
            return $content;
        }

        $src = (string) $tags->get_attribute('src');

        // A photo the client picked from the Media Library keeps WordPress's own srcset.
        if (!str_ends_with($src, '-414.avif')) {
            return $content;
        }

        $tags->set_attribute('srcset', esc_url($src) . ' 414w, ' . esc_url(substr($src, 0, -9) . '-828.avif') . ' 828w');
        $tags->set_attribute('sizes', '(max-width: 767px) 100vw, (max-width: 1024px) 50vw, 414px');
        $tags->set_attribute('loading', 'lazy');
        $tags->set_attribute('decoding', 'async');

        return $tags->get_updated_html();
    }
);
