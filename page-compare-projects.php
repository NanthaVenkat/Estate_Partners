<?php

/**
 * Template Name: Compare Projects
 *
 * Compares up to four projects of one type. A comparison can be shared by URL:
 * ?compare_type=plots&compare_ids=12,34
 *
 * @package EstatePartners
 */

if (! defined('ABSPATH')) {
    exit;
}

ep_enqueue_project_lists();
get_header();

$request = ep_compare_request();
?>

<main id="primary" class="site-main bg-white" data-compare>
    <?php
    get_template_part('template-parts/listing-hero', null, array(
        'title'    => __('Compare Projects', 'estatepartners'),
        'subtitle' => __('Compare Price, Location, Size, Amenities, Connectivity of your specified projects', 'estatepartners'),
    ));
    ?>

    <?php get_template_part('template-parts/project-lists/compare-tabs', null, array('type' => $request['type'])); ?>

    <section class="py-12 sm:py-14">
        <div class="<?php echo esc_attr(EP_LIST_CONTAINER); ?>">
            <p class="sr-only" data-list-status aria-live="polite"></p>
            <p class="mb-6 rounded-lg border border-gold/50 bg-cream px-5 py-4 text-body" role="alert" data-compare-error hidden><?php esc_html_e('We could not update the comparison. Please check your connection and try again.', 'estatepartners'); ?></p>
            <div class="transition-opacity aria-busy:opacity-50" data-compare-board>
                <?php get_template_part('template-parts/project-lists/compare-board', null, $request); ?>
            </div>
        </div>
    </section>

    <?php
    get_template_part('template-parts/project-lists/faq', null, array('faqs' => array(
        array(
            'q' => __('How do I tell which is actually the better between two projects?', 'estatepartners'),
            'a' => __("Don't stop at total price — compare price per sq. ft. against current approvals, infrastructure readiness, and possession stage.", 'estatepartners'),
        ),
        array(
            'q' => __('How do I compare resale and appreciation between two locations?', 'estatepartners'),
            'a' => __('Look at recent resale prices for similar properties in each area, planned roads and public infrastructure, rental demand, and how much new supply is coming up nearby. Past growth does not guarantee future returns.', 'estatepartners'),
        ),
        array(
            'q' => __('How do I compare the credibility of unfamiliar builders?', 'estatepartners'),
            'a' => __('Check the RERA registration, visit projects they have already completed, compare promised and actual handover dates, and speak to existing owners where possible.', 'estatepartners'),
        ),
        array(
            'q' => __('How should I compare ready-to-move and under-construction projects?', 'estatepartners'),
            'a' => __('Compare the full cost, including taxes, loan interest and any rent you pay while waiting. A ready home can be inspected before you buy; an under-construction home carries completion risk, so check its RERA timeline.', 'estatepartners'),
        ),
        array(
            'q' => __('How do I tell good construction quality from a sales pitch?', 'estatepartners'),
            'a' => __('Ask for the written specifications, inspect the actual site and not only the model unit, and consider an independent engineer before you commit.', 'estatepartners'),
        ),
    )));
    ?>
</main>

<?php
get_footer();
