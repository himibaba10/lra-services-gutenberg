<?php
/**
 * Navigation: mark the menu link for the current page.
 *
 * @package LraServices\Theme
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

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
 * Point root-relative links ("/about-us/") at this WordPress install.
 *
 * Patterns and page content use them so nothing is tied to one domain. When
 * WordPress lives in a subfolder (example.com/lra-services) the browser would
 * otherwise look for them at the domain root.
 */
add_filter(
    'render_block',
    static function (string $content): string {
        if (!str_contains($content, 'href="/')) {
            return $content;
        }

        $home_path = trailingslashit((string) wp_parse_url(home_url('/'), PHP_URL_PATH));
        $tags      = new WP_HTML_Tag_Processor($content);

        while ($tags->next_tag('a')) {
            $href = $tags->get_attribute('href');

            // "//host/..." is another site; a link that already has the subfolder is fine.
            if (!is_string($href) || !str_starts_with($href, '/') || str_starts_with($href, '//')
                || ('/' !== $home_path && str_starts_with($href, $home_path))) {
                continue;
            }

            $tags->set_attribute('href', home_url($href));
        }

        return $tags->get_updated_html();
    },
    30
);
