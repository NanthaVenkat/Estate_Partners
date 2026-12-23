<?php

/**
 * "Compare Plots / Apartments / Villas" switch. Args: type (selected type).
 *
 * @package EstatePartners
 */

if (! defined('ABSPATH')) {
    exit;
}
?>
<nav class="bg-cream py-5 sm:py-7" aria-label="<?php esc_attr_e('Property type to compare', 'estatepartners'); ?>">
    <div class="container mx-auto grid max-w-7xl grid-cols-3 gap-2 px-4 sm:gap-6 sm:px-6 lg:gap-9 lg:px-8">
        <?php foreach (ep_compare_types() as $key => $type) : ?>
            <a href="<?php echo esc_url(add_query_arg('compare_type', $key, ep_list_page_url('compare'))); ?>" data-compare-type="<?php echo esc_attr($key); ?>"
                class="flex items-center justify-center rounded-lg border border-gold/50 bg-white px-2 py-3 text-center text-sm font-semibold text-navy transition-colors hover:border-navy aria-[current=true]:border-navy aria-[current=true]:bg-navy aria-[current=true]:text-white sm:py-5 sm:text-xl xl:py-6 xl:text-2xl"
                <?php echo $args['type'] === $key ? 'aria-current="true"' : ''; ?>>
                <span><span class="max-sm:sr-only"><?php esc_html_e('Compare', 'estatepartners'); ?></span> <?php echo esc_html($type['label']); ?></span>
            </a>
        <?php endforeach; ?>
    </div>
</nav>
