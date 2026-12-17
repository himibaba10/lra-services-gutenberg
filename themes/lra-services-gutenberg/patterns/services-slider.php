<?php
/**
 * Title: Stats and Services Slider
 * Slug: lra/services-slider
 * Description: Pale band under the hero: count-up stats on the left, card slider overlapping the hero on the right. Script loads from the core plugin.
 * Categories: lra-sections
 * Keywords: slider, services, carousel
 *
 * @package LraServices\Theme
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

$lra_img   = static fn (string $name): string => esc_url(get_theme_file_uri('assets/images/slide-' . $name . '-500.avif'));
$lra_grad  = 'linear-gradient(90deg,#166FC8 0%,#001433 100%)';
$lra_prev  = '<svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 12H4M10 6l-6 6 6 6"/></svg>';
$lra_next  = '<svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h16M14 6l6 6-6 6"/></svg>';
?>
<!-- wp:group {"align":"full","className":"lra-intro-band","style":{"spacing":{"padding":{"top":"0","bottom":"20px","left":"20px","right":"20px"},"margin":{"top":"0","bottom":"0"}}},"backgroundColor":"mint-wash","layout":{"type":"constrained","contentSize":"1280px"}} -->
<div class="wp-block-group alignfull lra-intro-band has-mint-wash-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:0;padding-right:20px;padding-bottom:20px;padding-left:20px">

    <!-- wp:group {"className":"lra-slider-wrap","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
    <div class="wp-block-group lra-slider-wrap">

        <!-- wp:pattern {"slug":"lra/stats"} /-->

        <!-- wp:group {"className":"lra-slider","layout":{"type":"default"}} -->
        <div class="wp-block-group lra-slider">

            <!-- wp:html -->
            <div class="lra-slider-nav"><button type="button" class="lra-slider-prev" aria-label="<?php echo esc_attr__('Previous service', 'lra-services-gutenberg'); ?>"><?php echo $lra_prev; // phpcs:ignore WordPress.Security.EscapeOutput ?></button><button type="button" class="lra-slider-next" aria-label="<?php echo esc_attr__('Next service', 'lra-services-gutenberg'); ?>"><?php echo $lra_next; // phpcs:ignore WordPress.Security.EscapeOutput ?></button></div>
            <!-- /wp:html -->

            <!-- wp:group {"className":"lra-slider-track","layout":{"type":"flex","flexWrap":"nowrap"}} -->
            <div class="wp-block-group lra-slider-track">

                <!-- wp:cover {"url":"<?php echo $lra_img('water-hygiene'); ?>","dimRatio":80,"customGradient":"<?php echo esc_attr($lra_grad); ?>","minHeight":400,"contentPosition":"center left","className":"lra-slide lra-slide--first","style":{"spacing":{"padding":{"top":"40px","right":"40px","bottom":"40px","left":"40px"}}},"textColor":"base","layout":{"type":"default"}} -->
                <div class="wp-block-cover has-custom-content-position is-position-center-left lra-slide lra-slide--first has-base-color has-text-color" style="padding-top:40px;padding-right:40px;padding-bottom:40px;padding-left:40px;min-height:400px"><img class="wp-block-cover__image-background" alt="" src="<?php echo $lra_img('water-hygiene'); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-80 has-background-dim wp-block-cover__gradient-background has-background-gradient" style="background:<?php echo esc_attr($lra_grad); ?>"></span><div class="wp-block-cover__inner-container">

                    <!-- wp:heading {"level":3,"className":"lra-slide-title","textColor":"base"} -->
                    <h3 class="wp-block-heading lra-slide-title has-base-color has-text-color"><?php echo esc_html__('Water Hygiene', 'lra-services-gutenberg'); ?></h3>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph {"className":"lra-slide-text","textColor":"base"} -->
                    <p class="lra-slide-text has-base-color has-text-color"><?php echo esc_html__('Legionella control, risk assessments, monitoring, and ongoing compliance to keep your water systems safe', 'lra-services-gutenberg'); ?></p>
                    <!-- /wp:paragraph -->

                    <!-- wp:buttons {"className":"lra-slide-buttons"} -->
                    <div class="wp-block-buttons lra-slide-buttons">
                        <!-- wp:button {"className":"is-style-slide-arrow","url":"/services/water-hygiene-services-uk/"} -->
                        <div class="wp-block-button is-style-slide-arrow"><a class="wp-block-button__link wp-element-button" href="/services/water-hygiene-services-uk/"><?php echo esc_html__('Explore Our Services', 'lra-services-gutenberg'); ?></a></div>
                        <!-- /wp:button -->
                    </div>
                    <!-- /wp:buttons -->

                </div></div>
                <!-- /wp:cover -->

                <!-- wp:cover {"url":"<?php echo $lra_img('water-treatment'); ?>","dimRatio":80,"customGradient":"<?php echo esc_attr($lra_grad); ?>","minHeight":400,"contentPosition":"center left","className":"lra-slide","style":{"spacing":{"padding":{"top":"40px","right":"40px","bottom":"40px","left":"40px"}}},"textColor":"base","layout":{"type":"default"}} -->
                <div class="wp-block-cover has-custom-content-position is-position-center-left lra-slide has-base-color has-text-color" style="padding-top:40px;padding-right:40px;padding-bottom:40px;padding-left:40px;min-height:400px"><img class="wp-block-cover__image-background" alt="" src="<?php echo $lra_img('water-treatment'); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-80 has-background-dim wp-block-cover__gradient-background has-background-gradient" style="background:<?php echo esc_attr($lra_grad); ?>"></span><div class="wp-block-cover__inner-container">

                    <!-- wp:heading {"level":3,"className":"lra-slide-title","textColor":"base"} -->
                    <h3 class="wp-block-heading lra-slide-title has-base-color has-text-color"><?php echo esc_html__('Water Treatment', 'lra-services-gutenberg'); ?></h3>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph {"className":"lra-slide-text","textColor":"base"} -->
                    <p class="lra-slide-text has-base-color has-text-color"><?php echo esc_html__('Closed system treatment, disinfection, filtration, and remedial works tailored for your building or site.', 'lra-services-gutenberg'); ?></p>
                    <!-- /wp:paragraph -->

                    <!-- wp:buttons {"className":"lra-slide-buttons"} -->
                    <div class="wp-block-buttons lra-slide-buttons">
                        <!-- wp:button {"className":"is-style-slide-arrow","url":"/services/water-treatment-services-uk/"} -->
                        <div class="wp-block-button is-style-slide-arrow"><a class="wp-block-button__link wp-element-button" href="/services/water-treatment-services-uk/"><?php echo esc_html__('Explore Our Services', 'lra-services-gutenberg'); ?></a></div>
                        <!-- /wp:button -->
                    </div>
                    <!-- /wp:buttons -->

                </div></div>
                <!-- /wp:cover -->

                <!-- wp:cover {"url":"<?php echo $lra_img('compliance'); ?>","dimRatio":80,"customGradient":"<?php echo esc_attr($lra_grad); ?>","minHeight":400,"contentPosition":"center left","className":"lra-slide","style":{"spacing":{"padding":{"top":"40px","right":"40px","bottom":"40px","left":"40px"}}},"textColor":"base","layout":{"type":"default"}} -->
                <div class="wp-block-cover has-custom-content-position is-position-center-left lra-slide has-base-color has-text-color" style="padding-top:40px;padding-right:40px;padding-bottom:40px;padding-left:40px;min-height:400px"><img class="wp-block-cover__image-background" alt="" src="<?php echo $lra_img('compliance'); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-80 has-background-dim wp-block-cover__gradient-background has-background-gradient" style="background:<?php echo esc_attr($lra_grad); ?>"></span><div class="wp-block-cover__inner-container">

                    <!-- wp:heading {"level":3,"className":"lra-slide-title","textColor":"base"} -->
                    <h3 class="wp-block-heading lra-slide-title has-base-color has-text-color"><?php echo esc_html__('Compliance Services', 'lra-services-gutenberg'); ?></h3>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph {"className":"lra-slide-text","textColor":"base"} -->
                    <p class="lra-slide-text has-base-color has-text-color"><?php echo esc_html__('ACoP L8, HSG 274, and legal compliance support with detailed reporting and digital logbooks.', 'lra-services-gutenberg'); ?></p>
                    <!-- /wp:paragraph -->

                    <!-- wp:buttons {"className":"lra-slide-buttons"} -->
                    <div class="wp-block-buttons lra-slide-buttons">
                        <!-- wp:button {"className":"is-style-slide-arrow","url":"/services/legionella-risk-assessment-uk/"} -->
                        <div class="wp-block-button is-style-slide-arrow"><a class="wp-block-button__link wp-element-button" href="/services/legionella-risk-assessment-uk/"><?php echo esc_html__('Explore Our Services', 'lra-services-gutenberg'); ?></a></div>
                        <!-- /wp:button -->
                    </div>
                    <!-- /wp:buttons -->

                </div></div>
                <!-- /wp:cover -->

                <!-- wp:cover {"url":"<?php echo $lra_img('training'); ?>","dimRatio":80,"customGradient":"<?php echo esc_attr($lra_grad); ?>","minHeight":400,"contentPosition":"center left","className":"lra-slide lra-slide--wide","style":{"spacing":{"padding":{"top":"40px","right":"40px","bottom":"40px","left":"40px"}}},"textColor":"base","layout":{"type":"default"}} -->
                <div class="wp-block-cover has-custom-content-position is-position-center-left lra-slide lra-slide--wide has-base-color has-text-color" style="padding-top:40px;padding-right:40px;padding-bottom:40px;padding-left:40px;min-height:400px"><img class="wp-block-cover__image-background" alt="" src="<?php echo $lra_img('training'); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-80 has-background-dim wp-block-cover__gradient-background has-background-gradient" style="background:<?php echo esc_attr($lra_grad); ?>"></span><div class="wp-block-cover__inner-container">

                    <!-- wp:heading {"level":3,"className":"lra-slide-title","textColor":"base"} -->
                    <h3 class="wp-block-heading lra-slide-title has-base-color has-text-color"><?php echo esc_html__('Legionella / Water Safety Training Courses', 'lra-services-gutenberg'); ?></h3>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph {"className":"lra-slide-text","textColor":"base"} -->
                    <p class="lra-slide-text has-base-color has-text-color"><?php echo esc_html__('Practical, UK-compliant Legionella / Water Safety training to keep your people competent, confident, and compliant.', 'lra-services-gutenberg'); ?></p>
                    <!-- /wp:paragraph -->

                    <!-- wp:buttons {"className":"lra-slide-buttons"} -->
                    <div class="wp-block-buttons lra-slide-buttons">
                        <!-- wp:button {"className":"is-style-slide-arrow","url":"/legionella-training-courses-uk/"} -->
                        <div class="wp-block-button is-style-slide-arrow"><a class="wp-block-button__link wp-element-button" href="/legionella-training-courses-uk/"><?php echo esc_html__('Explore Our Services', 'lra-services-gutenberg'); ?></a></div>
                        <!-- /wp:button -->
                    </div>
                    <!-- /wp:buttons -->

                </div></div>
                <!-- /wp:cover -->

            </div>
            <!-- /wp:group -->

        </div>
        <!-- /wp:group -->

    </div>
    <!-- /wp:group -->

</div>
<!-- /wp:group -->
