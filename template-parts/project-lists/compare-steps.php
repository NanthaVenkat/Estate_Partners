<?php

/**
 * "Comparing Key Features" panel with the three steps.
 *
 * @package EstatePartners
 */

if (! defined('ABSPATH')) {
    exit;
}

$steps = array(
    array('fa-building', __('Step 1 — Choose Property Type', 'estatepartners'), __('Compare Plots, Villas & Apartments', 'estatepartners')),
    array('fa-plus', __('Step 2 — Add Your Projects', 'estatepartners'), __('Select Your Preferred Projects to Compare', 'estatepartners')),
    array('fa-scale-balanced', __('Step 3 — Compare & Decide', 'estatepartners'), __('Compare Key Details and Choose the Right Project for You', 'estatepartners')),
);
?>
<div class="rounded-xl border border-gold/50 bg-cream p-5 col-span-2 xl:col-span-1 xl:py-6">
    <div class="text-center text-navy">
        <img src="<?php echo esc_url(ep_list_icon('compare.svg')); ?>" alt="" class="mx-auto my-3 h-14 w-14 max-xl:hidden">
        <p class="text-lg font-semibold"><?php esc_html_e('Comparing Key Features', 'estatepartners'); ?></p>
    </div>
    <ol class="mt-5 grid gap-5 sm:grid-cols-3 xl:grid-cols-1">
        <?php foreach ($steps as $step) : ?>
            <li>
                <p class="text-sm font-semibold text-gold-dark"><?php echo esc_html($step[1]); ?></p>
                <div class="mt-1.5 flex items-center gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-white text-navy"><i class="fa-solid <?php echo esc_attr($step[0]); ?>" aria-hidden="true"></i></span>
                    <p class="text-xs leading-relaxed text-[#404042]"><?php echo esc_html($step[2]); ?></p>
                </div>
            </li>
        <?php endforeach; ?>
    </ol>
</div>
