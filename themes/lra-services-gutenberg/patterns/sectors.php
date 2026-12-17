<?php
/**
 * Title: Featured Sectors
 * Slug: lra/sectors
 * Description: Centred intro, six photo cards linking to the sectors page, and a button.
 * Categories: lra-sections
 * Keywords: sectors, cards, grid
 *
 * Each card is locked to "content only": the photo, title, text and link can be
 * edited, but the parts inside a card cannot be moved or removed.
 *
 * @package LraServices\Theme
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

$lra_sectors = [
    'construction' => [__('Construction', 'lra-services-gutenberg'), __('Safe and compliant water systems for building sites and developers nationwide.', 'lra-services-gutenberg')],
    'education'    => [__('Education', 'lra-services-gutenberg'), __('Protecting schools and universities with routine monitoring and risk assessments.', 'lra-services-gutenberg')],
    'healthcare'   => [__('Healthcare', 'lra-services-gutenberg'), __('Ensuring hospitals and care facilities meet strict water hygiene standards.', 'lra-services-gutenberg')],
    'hospitality'  => [__('Hospitality & Leisure', 'lra-services-gutenberg'), __('Reliable water hygiene solutions for hotels, gyms, and leisure centres.', 'lra-services-gutenberg')],
    'industrial'   => [__('Industrial', 'lra-services-gutenberg'), __('Specialist treatment and monitoring for complex industrial water systems.', 'lra-services-gutenberg')],
    'facilities'   => [__('Facilities Management', 'lra-services-gutenberg'), __('Support for FM teams to maintain compliance across multiple sites.', 'lra-services-gutenberg')],
];
?>
<!-- wp:group {"align":"full","className":"lra-sectors","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"blockGap":"0"}},"backgroundColor":"mint-wash","layout":{"type":"constrained","contentSize":"1280px"}} -->
<div class="wp-block-group alignfull lra-sectors has-mint-wash-background-color has-background" style="margin-top:0;margin-bottom:0">

    <!-- wp:group {"className":"lra-section-head","layout":{"type":"default"}} -->
    <div class="wp-block-group lra-section-head">
        <!-- wp:paragraph {"className":"lra-eyebrow","textColor":"aqua"} -->
        <p class="lra-eyebrow has-aqua-color has-text-color"><?php echo esc_html__('Featured Sectors', 'lra-services-gutenberg'); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:heading {"className":"lra-section-title","textColor":"ink"} -->
        <h2 class="wp-block-heading lra-section-title has-ink-color has-text-color"><?php echo esc_html__('Sectors We Serve', 'lra-services-gutenberg'); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph {"className":"lra-section-intro","textColor":"ink"} -->
        <p class="lra-section-intro has-ink-color has-text-color"><?php echo esc_html__('LRA Services supports a wide range of sectors with tailored water hygiene, treatment, and compliance solutions. From construction and healthcare to education, industrial sites, and commercial buildings, our team delivers reliable, compliant, and industry-specific expertise to keep your water systems safe and fully operational.', 'lra-services-gutenberg'); ?></p>
        <!-- /wp:paragraph -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"className":"lra-sector-grid","layout":{"type":"default"}} -->
    <div class="wp-block-group lra-sector-grid">
<?php foreach ($lra_sectors as $lra_slug => [$lra_title, $lra_text]) :
    $lra_img = esc_url(get_theme_file_uri("assets/images/sector-{$lra_slug}-414.avif"));
    ?>
        <!-- wp:cover {"url":"<?php echo $lra_img; ?>","dimRatio":70,"overlayColor":"ink","isUserOverlayColor":true,"minHeight":280,"templateLock":"contentOnly","className":"lra-sector","layout":{"type":"default"}} -->
        <div class="wp-block-cover lra-sector" style="min-height:280px"><img class="wp-block-cover__image-background" alt="" src="<?php echo $lra_img; ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-ink-background-color has-background-dim-70 has-background-dim"></span><div class="wp-block-cover__inner-container">
            <!-- wp:heading {"textAlign":"center","level":3,"className":"lra-sector-title","textColor":"base"} -->
            <h3 class="wp-block-heading has-text-align-center lra-sector-title has-base-color has-text-color"><a href="/sectors/"><?php echo esc_html($lra_title); ?></a></h3>
            <!-- /wp:heading -->

            <!-- wp:paragraph {"align":"center","className":"lra-sector-text","textColor":"base"} -->
            <p class="has-text-align-center lra-sector-text has-base-color has-text-color"><?php echo esc_html($lra_text); ?></p>
            <!-- /wp:paragraph -->
        </div></div>
        <!-- /wp:cover -->
<?php endforeach; ?>
    </div>
    <!-- /wp:group -->

    <!-- wp:buttons {"className":"lra-sectors-cta","layout":{"type":"flex","justifyContent":"center"}} -->
    <div class="wp-block-buttons lra-sectors-cta">
        <!-- wp:button {"url":"/sectors/"} -->
        <div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/sectors/"><?php echo esc_html__('Explore All Sectors We Serve', 'lra-services-gutenberg'); ?></a></div>
        <!-- /wp:button -->
    </div>
    <!-- /wp:buttons -->

</div>
<!-- /wp:group -->
