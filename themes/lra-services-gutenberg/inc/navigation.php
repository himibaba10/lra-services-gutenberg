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
