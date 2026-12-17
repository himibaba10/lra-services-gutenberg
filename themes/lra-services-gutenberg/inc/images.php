<?php
/**
 * Images: responsive sources and loading priority for the theme's Cover photos.
 *
 * @package LraServices\Theme
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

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

/**
 * Whether the page being rendered shows the theme's own hero photo. The Cover
 * filter records it, and block templates render before <head>, so wp_head can
 * read it when deciding what to preload.
 */
function lra_uses_theme_hero(?bool $set = null): bool
{
    static $uses = false;

    if (null !== $set) {
        $uses = $set;
    }

    return $uses;
}

add_filter(
    'render_block_core/cover',
    static function (string $content): string {
        if (!str_contains($content, 'lra-hero')) {
            return $content;
        }

        $tags = new WP_HTML_Tag_Processor($content);

        if (!$tags->next_tag(['tag_name' => 'img', 'class_name' => 'wp-block-cover__image-background'])) {
            return $content;
        }

        // Whatever the photo, it is the first thing visitors see.
        $tags->set_attribute('fetchpriority', 'high');
        $tags->set_attribute('decoding', 'async');
        $tags->remove_attribute('loading');

        // A photo the client picked keeps WordPress's own srcset and size.
        if (str_ends_with((string) $tags->get_attribute('src'), '/assets/images/hero-1280.avif')) {
            lra_uses_theme_hero(true);
            $tags->set_attribute('srcset', lra_hero_srcset());
            $tags->set_attribute('sizes', '100vw');
            $tags->set_attribute('width', '1280');
            $tags->set_attribute('height', '853');
        }

        return $tags->get_updated_html();
    }
);

add_action(
    'wp_head',
    static function (): void {
        if (!is_front_page() || !lra_uses_theme_hero()) {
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

/**
 * "Why We" photo: a smaller file for phones, lazy-loaded.
 */
add_filter(
    'render_block_core/cover',
    static function (string $content): string {
        if (!str_contains($content, 'lra-why-photo')) {
            return $content;
        }

        $tags = new WP_HTML_Tag_Processor($content);

        if (!$tags->next_tag(['tag_name' => 'img', 'class_name' => 'wp-block-cover__image-background'])) {
            return $content;
        }

        $src = (string) $tags->get_attribute('src');

        if (!str_ends_with($src, 'why-us-1440.avif')) {
            return $content;
        }

        $tags->set_attribute('srcset', esc_url(str_replace('-1440.', '-768.', $src)) . ' 768w, ' . esc_url($src) . ' 1440w');
        $tags->set_attribute('sizes', '(max-width: 781px) 100vw, 990px');
        $tags->set_attribute('width', '1440');
        $tags->set_attribute('height', '1021');
        $tags->set_attribute('loading', 'lazy');
        $tags->set_attribute('decoding', 'async');

        return $tags->get_updated_html();
    }
);

/**
 * Armed Forces card: a smaller background for phones; both images lazy-loaded.
 */
add_filter(
    'render_block_core/cover',
    static function (string $content): string {
        if (!str_contains($content, 'lra-afc-card')) {
            return $content;
        }

        $tags = new WP_HTML_Tag_Processor($content);

        while ($tags->next_tag('img')) {
            $src = (string) $tags->get_attribute('src');
            $tags->set_attribute('loading', 'lazy');
            $tags->set_attribute('decoding', 'async');

            if (str_ends_with($src, '/afc-bg-1600.avif')) {
                $tags->set_attribute('srcset', esc_url(str_replace('-1600.', '-768.', $src)) . ' 768w, ' . esc_url($src) . ' 1600w');
                $tags->set_attribute('sizes', '(max-width: 1320px) 100vw, 1280px');
            }
        }

        return $tags->get_updated_html();
    }
);
