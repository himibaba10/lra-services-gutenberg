<?php
/**
 * Stat counter: the real number is printed here (good for SEO and no-JS visitors);
 * view.js only animates it.
 *
 * @var array<string, mixed> $attributes
 *
 * @package LraServices\Core
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

$lra_value    = (float) ($attributes['value'] ?? 0);
$lra_decimals = floor($lra_value) === $lra_value ? 0 : min(2, strlen(rtrim(substr(strrchr(number_format($lra_value, 2, '.', ''), '.'), 1), '0')));

$lra_context = [
    'from'     => (float) ($attributes['from'] ?? 0),
    'to'       => $lra_value,
    'duration' => max(0, (int) ($attributes['duration'] ?? 4000)),
    'decimals' => $lra_decimals,
];
?>
<div <?php echo get_block_wrapper_attributes(['class' => 'lra-counter']); // phpcs:ignore WordPress.Security.EscapeOutput ?>
    data-wp-interactive="lra/counter"
    <?php echo wp_interactivity_data_wp_context($lra_context); // phpcs:ignore WordPress.Security.EscapeOutput ?>
    data-wp-init="callbacks.animate">
    <p class="lra-counter__number"><span class="lra-counter__value"><?php echo esc_html(number_format_i18n($lra_value, $lra_decimals)); ?></span><?php echo esc_html((string) ($attributes['suffix'] ?? '')); ?></p>
    <p class="lra-counter__label"><?php echo esc_html(wp_specialchars_decode(wp_strip_all_tags((string) ($attributes['label'] ?? '')), ENT_QUOTES)); ?></p>
</div>
