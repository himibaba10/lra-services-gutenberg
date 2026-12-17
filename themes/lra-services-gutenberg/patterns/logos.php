<?php
/**
 * Title: Client Logos
 * Slug: lra/logos
 * Description: A scrolling strip of client logos. Add or remove images in the gallery.
 * Categories: lra-sections
 * Keywords: logos, clients, marquee, carousel
 *
 * The loop and pause button are added on the front end by inc/logos.php.
 *
 * @package LraServices\Theme
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

$lra_logos = [
    'nhs'          => __('East Suffolk and North Essex NHS Foundation Trust', 'lra-services-gutenberg'),
    'whitbread'    => __('Whitbread', 'lra-services-gutenberg'),
    'armed-forces' => __('Armed Forces Covenant', 'lra-services-gutenberg'),
    'crest'        => __('Client crest', 'lra-services-gutenberg'),
];
?>
<!-- wp:group {"align":"full","className":"lra-logo-band","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"20px","right":"20px","bottom":"20px","left":"20px"}}},"backgroundColor":"base","layout":{"type":"constrained","contentSize":"900px"}} -->
<div class="wp-block-group alignfull lra-logo-band has-base-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:20px;padding-right:20px;padding-bottom:20px;padding-left:20px">
    <!-- wp:gallery {"imageCrop":false,"linkTo":"none","className":"lra-logos"} -->
    <figure class="wp-block-gallery has-nested-images columns-default lra-logos">
<?php foreach ($lra_logos as $lra_slug => $lra_name) : ?>
        <!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
        <figure class="wp-block-image size-full"><img src="<?php echo esc_url(get_theme_file_uri("assets/images/logo-{$lra_slug}.webp")); ?>" alt="<?php echo esc_attr($lra_name); ?>"/></figure>
        <!-- /wp:image -->
<?php endforeach; ?>
    </figure>
    <!-- /wp:gallery -->
</div>
<!-- /wp:group -->
