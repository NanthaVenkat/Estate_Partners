<?php

/**
 * "Download Brochure" row. Shown when at least one project has a brochure. Args: projects.
 *
 * @package EstatePartners
 */

if (! defined('ABSPATH')) {
    exit;
}

$projects = $args['projects'];
if (! array_filter(wp_list_pluck($projects, 'brochure'))) {
    return;
}
?>
<section class="mt-6 grid gap-4 rounded-xl border border-gold/50 bg-cream p-4 sm:grid-cols-2 sm:p-6 xl:grid-cols-[minmax(0,17.8fr)_repeat(4,minmax(0,20fr))] xl:items-center xl:px-9 xl:py-6">
    <h3 class="text-xl font-semibold text-gold sm:col-span-2 sm:text-[1.625rem] sm:leading-[1.4] xl:col-span-1"><?php esc_html_e('Download Brochure', 'estatepartners'); ?></h3>
    <?php foreach ($projects as $project) :
        if ($project['brochure']) : ?>
            <a href="<?php echo esc_url($project['brochure']); ?>" download class="flex flex-wrap items-center justify-center gap-x-3 rounded-md bg-gold-dark px-4 py-3 text-center font-semibold text-white transition-colors hover:bg-navy"
                aria-label="<?php echo esc_attr(sprintf(__('Download %s brochure', 'estatepartners'), $project['name'])); ?>">
                <span class="w-full text-xs font-medium xl:hidden"><?php echo esc_html($project['name']); ?></span>
                <i class="fa-solid fa-download" aria-hidden="true"></i><?php esc_html_e('Download Now', 'estatepartners'); ?>
            </a>
        <?php else : ?>
            <p class="text-center text-sm text-[#404042] max-xl:hidden"><?php esc_html_e('Not available', 'estatepartners'); ?></p>
    <?php endif;
    endforeach; ?>
</section>
