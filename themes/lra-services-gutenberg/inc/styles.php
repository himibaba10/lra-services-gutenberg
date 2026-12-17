<?php
/**
 * Section stylesheets: one CSS file per section, loaded only on pages that use it.
 *
 * To add a section: create assets/css/<name>.css and add a line to
 * lra_section_styles() with a class that only that section's markup has.
 *
 * @package LraServices\Theme
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

/**
 * @return array<string, string> file name => regex that finds the section in rendered HTML
 */
function lra_section_styles(): array
{
    return [
        'button'          => '/wp-block-button__link/',
        'header'          => '/lra-topbar|wp-block-navigation/',
        'footer'          => '/lra-footer/',
        'hero'            => '/lra-hero/',
        'services-slider' => '/lra-intro-band|lra-slide/',
        'stats'           => '/lra-stats/',
        'section-heading' => '/lra-section-head/',
        'sectors'         => '/lra-sector-grid|lra-sectors/',
        'why-us'          => '/lra-why|lra-point/',
        'logos'           => '/lra-logos/',
        'faq'             => '/lra-faq/',
        'legacy'          => '/lra-(pill|accreditation|sector|term|form|field|survey|notice)/',
    ];
}

function lra_enqueue_section_style(string $name): void
{
    $path = get_theme_file_path("assets/css/{$name}.css");

    wp_enqueue_style("lra-{$name}", get_theme_file_uri("assets/css/{$name}.css"), ['global-styles'], (string) filemtime($path));
    // Giving WordPress the path lets it print small files inline (no extra request).
    wp_style_add_data("lra-{$name}", 'path', $path);
}

/**
 * Which sections are on this page. Block templates render before <head>, so we
 * only note them here and enqueue later, after core's block styles. That order
 * matters: with equal specificity, the stylesheet printed last wins.
 *
 * @param string|null $add Section to record.
 * @return list<string>
 */
function lra_used_sections(?string $add = null): array
{
    static $used = [];

    if (null !== $add) {
        $used[$add] = true;
    }

    return array_keys($used);
}

add_filter(
    'render_block',
    static function (string $content): string {
        foreach (lra_section_styles() as $name => $pattern) {
            if (in_array($name, lra_used_sections(), true) || 1 !== preg_match($pattern, $content)) {
                continue;
            }

            lra_used_sections($name);

            // A block rendered after <head>: enqueue straight away (prints in the footer).
            if (did_action('wp_enqueue_scripts')) {
                lra_enqueue_section_style($name);
            }
        }

        return $content;
    },
    20
);

add_action(
    'wp_enqueue_scripts',
    static function (): void {
        array_map('lra_enqueue_section_style', lra_used_sections());
    },
    100
);

// The Site Editor loads all of them, so it looks like the front end.
add_action(
    'after_setup_theme',
    static function (): void {
        add_editor_style(
            array_map(
                static fn (string $name): string => "assets/css/{$name}.css",
                array_keys(lra_section_styles())
            )
        );
    }
);
