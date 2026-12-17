<?php
/**
 * Title: FAQ
 * Slug: lra/faq
 * Description: Heading beside a list of questions, using the core Accordion block.
 * Categories: lra-sections
 * Keywords: faq, questions, accordion
 *
 * Questions can be added, removed and reordered; CSS numbers them.
 *
 * @package LraServices\Theme
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

$lra_faqs = [
    [__('Why should my business invest in professional water testing?', 'lra-services-gutenberg'), __('Professional water testing protects your staff, clients, and visitors, ensures compliance with health and safety regulations, and helps prevent costly issues before they arise.', 'lra-services-gutenberg')],
    [__('How often should water testing be carried out?', 'lra-services-gutenberg'), __('Testing frequency depends on your building type and water systems. Book a free consultation with our experts to create a tailored schedule for your site.', 'lra-services-gutenberg')],
    [__('What water testing and compliance services do you offer?', 'lra-services-gutenberg'), __('We provide comprehensive services, from Legionella risk assessments and routine monitoring to closed system treatment and compliance support, tailored to your business needs.', 'lra-services-gutenberg')],
];
$lra_gradient = 'linear-gradient(90deg,#166FC8 0%,#001433 100%)';
?>
<!-- wp:group {"align":"full","className":"lra-faq","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"100px","right":"20px","bottom":"100px","left":"20px"}}},"backgroundColor":"mint-wash","layout":{"type":"constrained","contentSize":"1280px"}} -->
<div class="wp-block-group alignfull lra-faq has-mint-wash-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:100px;padding-right:20px;padding-bottom:100px;padding-left:20px">
    <!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"50px"}}}} -->
    <div class="wp-block-columns are-vertically-aligned-center">
        <!-- wp:column {"verticalAlignment":"center","width":"48%"} -->
        <div class="wp-block-column is-vertically-aligned-center" style="flex-basis:48%">
            <!-- wp:group {"className":"lra-section-head lra-section-head--left","layout":{"type":"default"}} -->
            <div class="wp-block-group lra-section-head lra-section-head--left">
                <!-- wp:paragraph {"className":"lra-eyebrow","textColor":"aqua"} -->
                <p class="lra-eyebrow has-aqua-color has-text-color"><?php echo esc_html__('FAQ', 'lra-services-gutenberg'); ?></p>
                <!-- /wp:paragraph -->

                <!-- wp:heading {"className":"lra-section-title","textColor":"ink"} -->
                <h2 class="wp-block-heading lra-section-title has-ink-color has-text-color"><?php echo esc_html__('Frequently Asked', 'lra-services-gutenberg'); ?> <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-blue-color"><?php echo esc_html__('Questions', 'lra-services-gutenberg'); ?></mark></h2>
                <!-- /wp:heading -->

                <!-- wp:paragraph {"className":"lra-section-intro","textColor":"ink"} -->
                <p class="lra-section-intro has-ink-color has-text-color"><?php echo esc_html__('Answers to common queries about water hygiene, compliance, and our services. Helping you make informed decisions for your business.', 'lra-services-gutenberg'); ?></p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column {"verticalAlignment":"center","width":"52%"} -->
        <div class="wp-block-column is-vertically-aligned-center" style="flex-basis:52%">
            <!-- wp:accordion {"autoclose":true,"className":"lra-faq-list","style":{"spacing":{"blockGap":"20px"}}} -->
            <div role="group" class="wp-block-accordion lra-faq-list">
<?php foreach ($lra_faqs as $lra_index => [$lra_question, $lra_answer]) : ?>
                <!-- wp:accordion-item {<?php echo 0 === $lra_index ? '"openByDefault":true,' : ''; ?>"textColor":"base","style":{"border":{"radius":"10px"},"color":{"gradient":"<?php echo $lra_gradient; ?>"}}} -->
                <div class="wp-block-accordion-item<?php echo 0 === $lra_index ? ' is-open' : ''; ?> has-base-color has-text-color has-background" style="border-radius:10px;background:<?php echo $lra_gradient; ?>">
                    <!-- wp:accordion-heading {"fontFamily":"lato","style":{"typography":{"fontSize":"20px","fontStyle":"normal","fontWeight":"700","lineHeight":"1.2"},"spacing":{"padding":{"top":"10px","right":"12px","bottom":"10px","left":"20px"}}}} -->
                    <h3 class="wp-block-accordion-heading has-icon has-icon-right has-lato-font-family" style="font-size:20px;font-style:normal;font-weight:700;line-height:1.2"><button type="button" class="wp-block-accordion-heading__toggle" style="padding-top:10px;padding-right:12px;padding-bottom:10px;padding-left:20px"><span class="wp-block-accordion-heading__toggle-title"><?php echo esc_html($lra_question); ?></span><span class="wp-block-accordion-heading__toggle-icon" aria-hidden="true">+</span></button></h3>
                    <!-- /wp:accordion-heading -->

                    <!-- wp:accordion-panel {"style":{"spacing":{"padding":{"top":"10px","right":"40px","bottom":"24px","left":"20px"}},"typography":{"fontSize":"16px","lineHeight":"1.5"}}} -->
                    <div role="region" class="wp-block-accordion-panel" style="padding-top:10px;padding-right:40px;padding-bottom:24px;padding-left:20px;font-size:16px;line-height:1.5">
                        <!-- wp:paragraph -->
                        <p><?php echo esc_html($lra_answer); ?></p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:accordion-panel -->
                </div>
                <!-- /wp:accordion-item -->
<?php endforeach; ?>
            </div>
            <!-- /wp:accordion -->
        </div>
        <!-- /wp:column -->
    </div>
    <!-- /wp:columns -->
</div>
<!-- /wp:group -->
