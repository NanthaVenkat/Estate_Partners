<?php

/**
 * "Add a project to compare" dialog.
 *
 * Args:
 *   label (string) Property type, e.g. "Plots".
 *   ids   (int[])  Projects that can be added.
 *   free  (int)    Number of empty slots.
 *
 * @package EstatePartners
 */

if (! defined('ABSPATH')) {
    exit;
}
?>
<dialog data-compare-picker data-free="<?php echo (int) $args['free']; ?>" aria-labelledby="compare-picker-title"
    class="m-auto max-h-[90dvh] w-[calc(100%-2rem)] max-w-3xl flex-col overflow-hidden rounded-xl bg-white p-0 shadow-2xl backdrop:bg-black/70 open:flex">
    <div class="flex items-start justify-between gap-4 bg-cream px-5 py-6 sm:px-10">
        <div>
            <h2 id="compare-picker-title" class="text-xl font-semibold text-navy"><?php esc_html_e('Add a project to compare', 'estatepartners'); ?></h2>
            <p class="mt-1 text-sm text-[#404042] sm:text-base"><?php echo esc_html(sprintf(__('Pick a project to fill the comparison slot for %s', 'estatepartners'), $args['label'])); ?></p>
        </div>
        <button type="button" data-picker-close class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white text-navy hover:bg-navy hover:text-white cursor-pointer" aria-label="<?php esc_attr_e('Close', 'estatepartners'); ?>"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
    </div>

    <div class="px-5 pt-6 sm:px-8">
        <label class="relative block">
            <span class="sr-only"><?php esc_html_e('Search projects', 'estatepartners'); ?></span>
            <i class="fa-solid fa-magnifying-glass absolute left-5 top-1/2 -translate-y-1/2 text-gold" aria-hidden="true"></i>
            <input type="search" data-picker-search placeholder="<?php esc_attr_e('Search', 'estatepartners'); ?>" autocomplete="off" class="w-full rounded-md border border-gold/50 py-3 pl-13 pr-4 text-base text-navy">
        </label>
        <p class="mt-5 text-sm uppercase text-[#404042]"><?php esc_html_e('Suggestions', 'estatepartners'); ?></p>
    </div>

    <div class="min-h-0 flex-1 space-y-3 overflow-y-auto px-5 py-3 sm:px-8">
        <?php foreach ($args['ids'] as $id) :
            $project = ep_project_data($id); ?>
            <label data-picker-item data-search="<?php echo esc_attr($project['name'] . ' ' . $project['location']); ?>"
                class="flex cursor-pointer select-none items-center gap-4 rounded-lg border border-gold/50 p-2.5 transition-colors hover:bg-cream has-checked:border-navy has-checked:bg-cream has-disabled:cursor-not-allowed has-disabled:opacity-50 sm:gap-6 sm:pl-6">
                <input type="checkbox" value="<?php echo (int) $id; ?>" class="h-5 w-5 shrink-0 accent-navy">
                <span class="h-16 w-16 shrink-0 overflow-hidden rounded-md bg-gold-pale sm:h-23 sm:w-23">
                    <?php if ($project['thumb']) : ?><img src="<?php echo esc_url($project['thumb']); ?>" alt="" class="h-full w-full object-cover" loading="lazy"><?php endif; ?>
                </span>
                <span class="min-w-0">
                    <span class="block text-base font-semibold text-navy sm:text-xl"><?php echo esc_html($project['name']); ?></span>
                    <span class="block text-sm text-[#404042]"><?php echo esc_html($project['area']); ?></span>
                </span>
            </label>
        <?php endforeach; ?>
        <p class="py-8 text-center text-body" data-picker-empty hidden><?php esc_html_e('No projects match your search.', 'estatepartners'); ?></p>
    </div>

    <div class="flex flex-wrap items-center justify-end gap-4 border-t border-gold/30 px-5 py-5 sm:px-8">
        <p class="mr-auto text-sm text-[#404042] max-sm:hidden"><?php esc_html_e('Tip: Double-Click a project to add it instantly', 'estatepartners'); ?></p>
        <button type="button" data-picker-close class="btn btn-outline"><?php esc_html_e('Cancel', 'estatepartners'); ?></button>
        <button type="button" data-picker-submit disabled class="btn btn-navy disabled:cursor-not-allowed! disabled:opacity-50"><?php esc_html_e('Add to comparison', 'estatepartners'); ?></button>
    </div>
</dialog>
