<?php

/**
 * An empty comparison slot.
 *
 * Args:
 *   suggestions (int[]) Project IDs offered as one-click choices.
 *   can_add     (bool)  Whether any project is left to add.
 *   first       (bool)  Small screens show only the first empty slot.
 *
 * @package EstatePartners
 */

if (! defined('ABSPATH')) {
    exit;
}
?>
<div class="flex flex-col items-center rounded-xl border border-dashed border-gold bg-white p-5 text-center max-sm:col-span-2 xl:p-6 <?php echo $args['first'] ? '' : 'max-xl:hidden'; ?>">
    <button type="button" data-compare-open <?php disabled(! $args['can_add']); ?> class="group flex w-full flex-col items-center py-6 enabled:cursor-pointer disabled:opacity-60 xl:pt-12">
        <span class="flex h-24 w-24 items-center justify-center rounded-full bg-cream text-4xl text-gold transition-colors group-enabled:group-hover:bg-gold group-enabled:group-hover:text-white"><i class="fa-solid fa-plus" aria-hidden="true"></i></span>
        <span class="mt-4 text-xl font-semibold text-navy"><?php esc_html_e('Add a Project', 'estatepartners'); ?></span>
        <span class="mt-1 text-sm text-[#404042]">
            <?php echo $args['can_add']
                ? esc_html(sprintf(__('Compare up to %d projects', 'estatepartners'), EP_COMPARE_MAX))
                : esc_html__('No more projects of this type', 'estatepartners'); ?>
        </span>
    </button>

    <?php if ($args['suggestions']) : ?>
        <div class="mt-auto w-full text-left">
            <p class="text-xs text-[#404042]"><?php esc_html_e('Suggestions', 'estatepartners'); ?></p>
            <?php foreach ($args['suggestions'] as $id) :
                $project = ep_project_data($id); ?>
                <button type="button" data-compare-add="<?php echo (int) $id; ?>" class="mt-2 flex w-full items-center gap-4 overflow-hidden rounded-md border border-gold/50 bg-white text-left transition-colors hover:border-navy cursor-pointer"
                    aria-label="<?php echo esc_attr(sprintf(__('Add %s to comparison', 'estatepartners'), $project['name'])); ?>">
                    <span class="h-14 w-18 shrink-0 bg-gold-pale">
                        <?php if ($project['thumb']) : ?><img src="<?php echo esc_url($project['thumb']); ?>" alt="" class="h-full w-full object-cover" loading="lazy"><?php endif; ?>
                    </span>
                    <span class="min-w-0 py-1 pr-2">
                        <span class="block truncate text-sm font-semibold text-navy"><?php echo esc_html($project['name']); ?></span>
                        <span class="block truncate text-xs text-[#404042]"><?php echo esc_html($project['area']); ?></span>
                    </span>
                </button>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
