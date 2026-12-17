<?php
/**
 * Title: Stats Counters
 * Slug: lra/stats
 * Description: Four count-up figures with labels (lra/counter block from the core plugin).
 * Categories: lra-sections
 * Keywords: stats, numbers, counter
 *
 * @package LraServices\Theme
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

$lra_stats = [
    ['value' => 1000, 'suffix' => '+', 'label' => __('People that LRA Services has kept safe', 'lra-services-gutenberg'), 'duration' => 4000],
    ['value' => 2.5, 'suffix' => '%', 'label' => __('Total Percentage of Earth’s Water that is Fresh Water (SafeWater, 2017)', 'lra-services-gutenberg'), 'duration' => 4500],
    ['value' => 120000, 'suffix' => '+', 'label' => __('US Hospitalisations from Waterborne Diseases (CDC, 2021)', 'lra-services-gutenberg'), 'duration' => 5000],
    ['value' => 200000000, 'from' => 2, 'suffix' => '', 'label' => __('People Without Clean Drinking Water (WHO, 2023)', 'lra-services-gutenberg'), 'duration' => 5000],
];
?>
<!-- wp:group {"className":"lra-stats","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group lra-stats">
<?php foreach ($lra_stats as $lra_stat) : ?>
    <!-- wp:lra/counter <?php echo serialize_block_attributes($lra_stat); // phpcs:ignore WordPress.Security.EscapeOutput ?> /-->
<?php endforeach; ?>
</div>
<!-- /wp:group -->
