<?php

/**
 * Filter panel for a grid of template-parts/project-lists/project-card.php cards.
 * Unlike project-filters.php, it also works for cards that arrive after the page loads.
 *
 * The chips in the design are always shown; values found only on the visitor's cards are added after them.
 *
 * Args:
 *   target (string) Selector of the grid. Required.
 *   budget (array)  Rows of label, min (inclusive), max (exclusive, '' = no limit), in rupees.
 *
 * @package EstatePartners
 */

if (! defined('ABSPATH')) {
    exit;
}

$budget = ! empty($args['budget']) ? $args['budget'] : array(
    array('Under 80 L', 0, 8000000),
    array('80 L - 90 L', 8000000, 9000000),
    array('90 L - 1 Cr', 9000000, 10000000),
    array('1 Cr - 2 Cr', 10000000, 20000000),
    array('Above 2 Cr', 20000000, ''),
);

// Heading, chips, and minimum chip width per group.
$groups = array(
    'bhk'       => array(__('No.of Bedrooms', 'estatepartners'), array('1', '2', '3', '3.5', '4'), 'min-w-[5.6875rem]'),
    'budget'    => array(__('Budget', 'estatepartners'), $budget, 'min-w-[8.625rem]'),
    'location'  => array(__('Location', 'estatepartners'), array('Kalapatti', 'Saravanampatti', 'Ganapathy', 'Vadavalli'), 'min-w-[8.625rem]'),
    'amenities' => array(__('Amenities', 'estatepartners'), array('Parking', 'Swimming Pool', 'Lift', 'Security', 'Gym', 'Party Hall', 'Kids Play Area', 'Library', 'Terrace BBQ', 'Mini Theatre', 'Leisure'), 'min-w-[4.625rem]'),
    'handover'  => array(__('Status / Handover', 'estatepartners'), array('Ready to move', '2027', '2028'), 'min-w-[5.5625rem]'),
);
?>
<aside class="rounded-3xl border border-gold/50 bg-white px-3.5 py-5 lg:pb-16 lg:pt-9" data-list-filters data-target="<?php echo esc_attr($args['target']); ?>" aria-label="<?php esc_attr_e('Project filters', 'estatepartners'); ?>">
    <div class="flex items-center justify-between gap-3 px-3 lg:px-[1.625rem]">
        <h2 class="text-2xl font-semibold text-[#404042]"><?php esc_html_e('Filters', 'estatepartners'); ?></h2>
        <button type="button" class="text-sm font-semibold text-gold-dark hover:underline cursor-pointer" data-filter-reset hidden><?php esc_html_e('Reset', 'estatepartners'); ?></button>
        <button type="button" class="flex h-10 w-10 items-center justify-center rounded-lg border border-ink-line text-navy lg:hidden" data-filter-open aria-expanded="false" aria-controls="list-filter-groups" aria-label="<?php esc_attr_e('Show filters', 'estatepartners'); ?>">
            <i class="fa-solid fa-sliders" aria-hidden="true"></i>
        </button>
    </div>

    <!-- Phones: closed until the filter button is tapped. -->
    <div id="list-filter-groups" class="mt-4 hidden space-y-[1.375rem] data-open:block lg:block" data-filter-groups>
        <?php foreach ($groups as $key => $group) : ?>
            <details class="group" data-filter-group="<?php echo esc_attr($key); ?>" open>
                <summary class="flex cursor-pointer list-none items-center justify-between rounded-md bg-cream py-3.5 pl-7 pr-2.5 leading-[1.4] text-[#404042] [&::-webkit-details-marker]:hidden">
                    <?php echo esc_html($group[0]); ?>
                    <i class="fa-solid fa-caret-down text-sm text-[#8b8b8b] transition-transform group-open:rotate-180" aria-hidden="true"></i>
                </summary>
                <div class="flex flex-wrap gap-3 px-2.5 pt-[1.1875rem] *:<?php echo esc_attr($group[2]); ?>" data-filter-chips>
                    <?php foreach ($group[1] as $chip) {
                        get_template_part('template-parts/project-lists/filter-chip', null, is_array($chip)
                            ? array('label' => $chip[0], 'min' => $chip[1], 'max' => $chip[2])
                            : array('label' => 'bhk' === $key ? $chip . ' BHK' : $chip, 'value' => $chip));
                    } ?>
                </div>
            </details>
        <?php endforeach; ?>
    </div>

    <!-- Copied by the script for each value it finds. -->
    <template><?php get_template_part('template-parts/project-lists/filter-chip'); ?></template>
</aside>
