<?php
/**
 * Title: Why Us
 * Slug: lra/why-us
 * Description: Photo beside a heading and a list of points, each with an icon.
 * Categories: lra-sections
 * Keywords: why, features, points, icons
 *
 * The list is unlocked, so points can be added, duplicated, reordered and removed.
 * Each point is "content only": its icon, title and text can change, not its layout.
 *
 * @package LraServices\Theme
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

$lra_points = [
    ['core/star-filled', __('Experience You Can Trust', 'lra-services-gutenberg'), __('20 years delivering safe, compliant water hygiene solutions.', 'lra-services-gutenberg')],
    ['core/settings', __('Tailored Solutions', 'lra-services-gutenberg'), __('Bespoke services for construction, commercial, industrial, and public sectors.', 'lra-services-gutenberg')],
    ['core/map-marker', __('Nationwide Support', 'lra-services-gutenberg'), __('Rapid response across the UK, no matter the project size.', 'lra-services-gutenberg')],
    ['core/shield', __('Safety & Integrity', 'lra-services-gutenberg'), __('Protecting people and systems with honesty and transparency.', 'lra-services-gutenberg')],
    ['core/people', __('Client-Focused Approach', 'lra-services-gutenberg'), __('Clear reporting, digital logbooks, and ongoing support.', 'lra-services-gutenberg')],
    ['core/published', __('Accredited & Compliant', 'lra-services-gutenberg'), __('Fully ACoP L8 and HSG 274 compliant, giving you confidence.', 'lra-services-gutenberg')],
];
?>
<!-- wp:group {"align":"full","className":"lra-why","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"80px","right":"20px","bottom":"80px","left":"20px"}}},"backgroundColor":"base","layout":{"type":"constrained","contentSize":"1280px"}} -->
<div class="wp-block-group alignfull lra-why has-base-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:80px;padding-right:20px;padding-bottom:80px;padding-left:20px">

    <!-- wp:columns {"className":"lra-why-columns","style":{"spacing":{"blockGap":{"left":"50px"}}}} -->
    <div class="wp-block-columns lra-why-columns">

        <!-- wp:column -->
        <div class="wp-block-column">
            <?php $lra_photo = esc_url(get_theme_file_uri('assets/images/why-us-1440.avif')); ?>
            <!-- wp:cover {"url":"<?php echo $lra_photo; ?>","dimRatio":0,"isUserOverlayColor":true,"minHeight":300,"className":"lra-why-photo","style":{"border":{"radius":"10px"}}} -->
            <div class="wp-block-cover lra-why-photo" style="border-radius:10px;min-height:300px"><img class="wp-block-cover__image-background" alt="" src="<?php echo $lra_photo; ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container"></div></div>
            <!-- /wp:cover -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column">
            <!-- wp:group {"className":"lra-section-head lra-section-head--left","layout":{"type":"default"}} -->
            <div class="wp-block-group lra-section-head lra-section-head--left">
                <!-- wp:paragraph {"className":"lra-eyebrow","textColor":"aqua"} -->
                <p class="lra-eyebrow has-aqua-color has-text-color"><?php echo esc_html__('Why We', 'lra-services-gutenberg'); ?></p>
                <!-- /wp:paragraph -->

                <!-- wp:heading {"className":"lra-section-title","textColor":"ink"} -->
                <h2 class="wp-block-heading lra-section-title has-ink-color has-text-color"><?php echo esc_html__('What Makes Us Different', 'lra-services-gutenberg'); ?></h2>
                <!-- /wp:heading -->

                <!-- wp:paragraph {"className":"lra-section-intro","textColor":"ink"} -->
                <p class="lra-section-intro has-ink-color has-text-color"><?php echo esc_html__('At LRA Services, we don’t just provide water hygiene and treatment, we deliver peace of mind. Here’s what sets us apart:', 'lra-services-gutenberg'); ?></p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->

            <!-- wp:group {"className":"lra-points","style":{"spacing":{"margin":{"top":"20px"},"blockGap":"11px"}},"layout":{"type":"default"}} -->
            <div class="wp-block-group lra-points" style="margin-top:20px">
<?php foreach ($lra_points as [$lra_icon, $lra_title, $lra_text]) : ?>
                <!-- wp:group {"templateLock":"contentOnly","className":"lra-point","style":{"spacing":{"blockGap":"15px"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
                <div class="wp-block-group lra-point">
                    <!-- wp:icon {"icon":"<?php echo esc_attr($lra_icon); ?>","textColor":"base","style":{"dimensions":{"width":"48px"},"spacing":{"padding":{"top":"11px","right":"11px","bottom":"11px","left":"11px"}},"border":{"radius":"50%"},"background":{"gradient":"var:preset|gradient|brand"}}} /-->

                    <!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
                    <div class="wp-block-group">
                        <!-- wp:heading {"level":3,"textColor":"primary","fontFamily":"open-sans","style":{"typography":{"fontSize":"22px","fontStyle":"normal","fontWeight":"700","lineHeight":"1.2"},"spacing":{"padding":{"top":"8px","bottom":"6px"}}}} -->
                        <h3 class="wp-block-heading has-primary-color has-text-color has-open-sans-font-family" style="padding-top:8px;padding-bottom:6px;font-size:22px;font-style:normal;font-weight:700;line-height:1.2"><?php echo esc_html($lra_title); ?></h3>
                        <!-- /wp:heading -->

                        <!-- wp:paragraph {"textColor":"ink","style":{"typography":{"fontSize":"18px","lineHeight":"1.5"}}} -->
                        <p class="has-ink-color has-text-color" style="font-size:18px;line-height:1.5"><?php echo esc_html($lra_text); ?></p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:group -->
<?php endforeach; ?>
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->

    </div>
    <!-- /wp:columns -->

</div>
<!-- /wp:group -->
