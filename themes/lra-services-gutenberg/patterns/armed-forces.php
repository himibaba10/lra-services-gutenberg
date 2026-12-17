<?php
/**
 * Title: Armed Forces Covenant
 * Slug: lra/armed-forces
 * Description: Rounded photo card with the Covenant logo, a heading and a paragraph.
 * Categories: lra-sections
 * Keywords: armed forces, covenant, military
 *
 * Styled entirely with block settings. The card is "content only": photo, logo
 * and text can change, the layout cannot.
 *
 * @package LraServices\Theme
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

$lra_photo = esc_url(get_theme_file_uri('assets/images/afc-bg-1600.avif'));
$lra_logo  = esc_url(get_theme_file_uri('assets/images/afc-logo.webp'));
?>
<!-- wp:group {"align":"full","className":"lra-afc","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"100px","right":"20px","bottom":"100px","left":"20px"}}},"backgroundColor":"mint-wash","layout":{"type":"constrained","contentSize":"1280px"}} -->
<div class="wp-block-group alignfull lra-afc has-mint-wash-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:100px;padding-right:20px;padding-bottom:100px;padding-left:20px">
    <!-- wp:cover {"url":"<?php echo $lra_photo; ?>","dimRatio":90,"overlayColor":"primary","isUserOverlayColor":true,"minHeight":450,"templateLock":"contentOnly","className":"lra-afc-card","style":{"border":{"radius":"10px"},"spacing":{"padding":{"top":"24px","right":"40px","bottom":"63px","left":"40px"},"blockGap":"0"}},"layout":{"type":"constrained","contentSize":"920px"}} -->
    <div class="wp-block-cover lra-afc-card" style="border-radius:10px;padding-top:24px;padding-right:40px;padding-bottom:63px;padding-left:40px;min-height:450px"><img class="wp-block-cover__image-background" alt="" src="<?php echo $lra_photo; ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-primary-background-color has-background-dim-90 has-background-dim"></span><div class="wp-block-cover__inner-container">
        <!-- wp:image {"width":"168px","height":"210px","sizeSlug":"full","linkDestination":"none","align":"center"} -->
        <figure class="wp-block-image aligncenter size-full is-resized"><img src="<?php echo $lra_logo; ?>" alt="<?php echo esc_attr__('Armed Forces Covenant', 'lra-services-gutenberg'); ?>" style="width:168px;height:210px"/></figure>
        <!-- /wp:image -->

        <!-- wp:heading {"textColor":"base","fontFamily":"open-sans","style":{"typography":{"textAlign":"center","fontSize":"clamp(28px, 3vw, 43px)","fontStyle":"normal","fontWeight":"800","lineHeight":"1.2"},"spacing":{"margin":{"top":"20px","bottom":"10px"}}}} -->
        <h2 class="wp-block-heading has-text-align-center has-base-color has-text-color has-open-sans-font-family" style="margin-top:20px;margin-bottom:10px;font-size:clamp(28px, 3vw, 43px);font-style:normal;font-weight:800;line-height:1.2"><?php echo esc_html__('Supporting the Armed Forces Community', 'lra-services-gutenberg'); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph {"textColor":"base","style":{"typography":{"textAlign":"center","fontSize":"18px","lineHeight":"1.5"}}} -->
        <p class="has-text-align-center has-base-color has-text-color" style="font-size:18px;line-height:1.5"><?php echo esc_html__('LRA Services is proud to be an Armed Forces Covenant signatory. We recognise the contribution made by serving personnel, veterans, reservists and military families and are committed to supporting the Armed Forces community.', 'lra-services-gutenberg'); ?></p>
        <!-- /wp:paragraph -->
    </div></div>
    <!-- /wp:cover -->
</div>
<!-- /wp:group -->
