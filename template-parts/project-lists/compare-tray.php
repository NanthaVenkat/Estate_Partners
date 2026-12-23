<?php

/**
 * "Compare Projects" bar at the bottom of the screen. Printed by AJAX.
 *
 * Args:
 *   type (string) Comparison type.
 *   ids  (int[])  Selected projects.
 *
 * @package EstatePartners
 */

if (! defined('ABSPATH')) {
    exit;
}

$types      = ep_compare_types();
$type       = $args['type'];
$free       = EP_COMPARE_MAX - count($args['ids']);
$candidates = array_values(array_diff(ep_project_ids_by_type($type), $args['ids']));
$url        = add_query_arg(array('compare_type' => $type, 'compare_ids' => implode(',', $args['ids'])), ep_list_page_url('compare'));
?>
<section class="fixed inset-x-3 bottom-3 z-[54] mx-auto max-w-[63.375rem] rounded-xl border border-gold/50 bg-cream p-4 shadow-2xl sm:px-8 sm:py-5 lg:px-[3.9375rem]" role="region" aria-labelledby="compare-tray-title">
    <h2 id="compare-tray-title" class="text-center text-lg font-semibold text-navy outline-none sm:text-2xl" tabindex="-1"><?php esc_html_e('Compare Projects', 'estatepartners'); ?></h2>

    <div class="mt-3 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <ul class="flex gap-2.5 overflow-x-auto pb-1 lg:pb-0">
            <?php foreach ($args['ids'] as $id) :
                $project = ep_project_data($id); ?>
                <li class="relative flex h-[5.1875rem] w-[9.6875rem] shrink-0 overflow-hidden rounded-md border border-gold/50 bg-white lg:min-w-0 lg:shrink">
                    <span class="w-14 shrink-0 bg-gold-pale">
                        <?php if ($project['thumb']) : ?><img src="<?php echo esc_url($project['thumb']); ?>" alt="" class="h-full w-full object-cover"><?php endif; ?>
                    </span>
                    <span class="flex min-w-0 flex-col justify-center px-2.5 leading-tight">
                        <span class="line-clamp-2 pr-3 text-xs font-semibold text-navy"><?php echo esc_html($project['name']); ?></span>
                        <span class="mt-0.5 truncate text-[0.6875rem] text-[#404042]"><?php echo esc_html($project['area']); ?></span>
                        <span class="mt-1 text-[0.6875rem] text-gold-dark"><?php echo esc_html($project['type_label']); ?></span>
                    </span>
                    <button type="button" data-compare-remove="<?php echo (int) $id; ?>" class="absolute right-0 top-0 flex h-6 w-6 items-center justify-center text-xs text-navy hover:text-gold cursor-pointer" aria-label="<?php echo esc_attr(sprintf(__('Remove %s from comparison', 'estatepartners'), $project['name'])); ?>"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
                </li>
            <?php endforeach; ?>

            <?php for ($i = 0; $i < $free; $i++) : ?>
                <li class="shrink-0">
                    <button type="button" data-compare-open <?php disabled(! $candidates); ?> class="flex h-[5.1875rem] w-[5.5625rem] flex-col items-center justify-center gap-1.5 rounded-md border border-dashed border-gold bg-white px-1.5 text-center text-[0.625rem] leading-tight text-[#404042] transition-colors enabled:cursor-pointer enabled:hover:border-navy disabled:opacity-60">
                        <span class="flex h-[1.625rem] w-[1.625rem] items-center justify-center rounded-full bg-gold-pale text-sm text-gold"><i class="fa-solid fa-plus" aria-hidden="true"></i></span>
                        <?php esc_html_e('Add Projects to Compare', 'estatepartners'); ?>
                    </button>
                </li>
            <?php endfor; ?>
        </ul>

        <div class="flex shrink-0 justify-end gap-3">
            <button type="button" data-compare-tray-close class="h-11 rounded-lg border border-navy bg-white px-6 text-sm font-medium text-navy transition-colors hover:bg-navy hover:text-white cursor-pointer max-lg:flex-1"><?php esc_html_e('Cancel', 'estatepartners'); ?></button>
            <?php if ($args['ids']) : ?>
                <a href="<?php echo esc_url($url); ?>" class="flex h-11 items-center justify-center whitespace-nowrap rounded-lg bg-navy px-5 text-sm font-medium text-white transition-colors hover:bg-navy-dark max-lg:flex-1"><?php esc_html_e('Compare Now', 'estatepartners'); ?></a>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php
if ($free && $candidates) {
    get_template_part('template-parts/project-lists/compare-picker', null, array(
        'label' => $types[$type]['label'],
        'ids'   => $candidates,
        'free'  => $free,
    ));
}
