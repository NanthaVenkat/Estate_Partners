<?php

/**
 * Template Name: Apartment Landing Page ACF
 * Apartment project landing page built from ACF.
 *
 * Every section is a reusable template-parts/property-landing/ component. ACF sections
 * render nothing until their fields are filled in, so an empty field group simply hides
 * its section.
 *
 * @package EstatePartners
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

// Accordion CSS used by the Specifications section.
get_template_part('template-parts/property-landing/styles');
?>

<main>

    <!-- Hero & Feature Strip (ACF) -->
    <?php get_template_part('template-parts/property-landing/hero'); ?>

    <!-- Overview (ACF) -->
    <?php get_template_part('template-parts/property-landing/overview'); ?>

    <!-- About (ACF) -->
    <?php get_template_part('template-parts/property-landing/about'); ?>

    <!-- Why Invest / Investment Location (ACF) -->
    <?php get_template_part('template-parts/property-landing/investment-location'); ?>

    <!-- Location Advantage (ACF) -->
    <?php get_template_part('template-parts/property-landing/location-advantage'); ?>

    <!-- Need Guidance / Who Is It For (ACF) -->
    <?php get_template_part('template-parts/property-landing/project-guidance'); ?>

    <!-- Why Choose (ACF) -->
    <?php get_template_part('template-parts/property-landing/why-choose'); ?>

    <!-- Amenities (ACF) -->
    <?php get_template_part('template-parts/property-landing/amenities'); ?>

    <!-- Gallery (ACF) -->
    <?php get_template_part('template-parts/property-landing/gallery'); ?>

    <!-- Supported By (ACF) -->
    <?php get_template_part('template-parts/property-landing/supported-by'); ?>

    <!-- Master Plan (ACF) -->
    <?php get_template_part('template-parts/property-landing/master-plan'); ?>

    <!-- Floor Plans: tower groups > BHK > plans (ACF) -->
    <?php get_template_part('template-parts/property-landing/floor-plans-acf'); ?>

    <!-- Price tables per tower (ACF) -->
    <?php get_template_part('template-parts/property-landing/pricing-table'); ?>

    <!-- Specifications accordion (ACF, optional) -->
    <?php get_template_part('template-parts/property-landing/specifications-acf'); ?>

    <!-- Location Benefits (ACF) -->
    <?php get_template_part('template-parts/property-landing/location-benefits'); ?>

    <!-- Process / Buyers Journey (ACF) -->
    <?php get_template_part('template-parts/property-landing/buyer-journey'); ?>

    <!-- Home vs Investment (ACF) -->
    <?php get_template_part('template-parts/property-landing/ownership-vs-investment'); ?>

    <!-- Need Guidance / Latest Price (ACF) -->
    <?php get_template_part('template-parts/property-landing/buyer-guidance'); ?>

    <!-- Testimonials -->
    <?php get_template_part('template-parts/template-testimonials'); ?>

    <!-- Video Testimonials (ACF) -->
    <?php get_template_part('template-parts/property-landing/video-testimonials'); ?>

    <!-- NRI Assistance -->
    <?php get_template_part('template-parts/property-landing/financing'); ?>

    <!-- Ready to Find Your Apartment -->
    <?php get_template_part('template-parts/property-landing/contact-guidance'); ?>

    <!-- Developer -->
    <?php get_template_part('template-parts/property-landing/developer'); ?>

    <!-- Similar Projects -->
    <?php get_template_part('template-parts/section-similar-projects', null, array('type' => 'apartment')); ?>

    <!-- Nearby Projects -->
    <?php get_template_part('template-parts/property-landing/nearby-projects'); ?>

    <!-- Calculator -->
    <?php get_template_part('template-parts/calculators'); ?>

    <!-- FAQ (ACF) -->
    <?php get_template_part('template-parts/property-landing/faq'); ?>

</main>

<!-- Page scripts (gallery swiper, tabs, FAQ toggle, accordion, etc.) -->
<?php get_template_part('template-parts/property-landing/scripts'); ?>

<?php get_footer(); ?>
