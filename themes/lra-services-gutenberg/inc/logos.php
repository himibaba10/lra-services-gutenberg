<?php
/**
 * Client logos: turn the gallery into a seamless scrolling strip with a pause button.
 *
 * @package LraServices\Theme
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

add_filter(
    'render_block_core/gallery',
    static function (string $content): string {
        if (!str_contains($content, 'lra-logos')
            || !preg_match_all('#<figure[^>]*\bwp-block-image\b[^>]*>.*?</figure>#s', $content, $matches)) {
            return $content;
        }

        $logos = $matches[0];
        $count = count($logos);
        // Each half of the loop must be wider than the 900px frame; a logo takes 151px.
        $repeat = (int) ceil(6 / $count);
        $track  = '';

        for ($copy = 0; $copy < $repeat * 2; $copy++) {
            foreach ($logos as $logo) {
                $tags = new WP_HTML_Tag_Processor($logo);

                if ($tags->next_tag('img')) {
                    $tags->set_attribute('decoding', 'async');
                    $tags->set_attribute('loading', 'lazy');

                    // Screen readers should hear each client once.
                    if ($copy > 0) {
                        $tags->set_attribute('alt', '');
                    }
                }

                $track .= sprintf(
                    '<div class="lra-logos-item%s"%s>%s</div>',
                    $copy > 0 ? ' lra-logos-copy' : '',
                    $copy > 0 ? ' aria-hidden="true"' : '',
                    $tags->get_updated_html()
                );
            }
        }

        // One half is scrolled per cycle, at 50px a second.
        $seconds = round($repeat * $count * 151 / 50, 2);

        return sprintf(
            '<div class="lra-logos-marquee"><div class="lra-logos-window"><div class="lra-logos-track" style="animation-duration:%ss">%s</div></div>'
            . '<input type="checkbox" class="lra-logos-toggle" aria-label="%s"></div>',
            esc_attr((string) $seconds),
            $track,
            esc_attr__('Pause logo scrolling', 'lra-services-gutenberg')
        );
    }
);
