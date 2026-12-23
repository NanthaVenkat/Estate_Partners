<?php

/**
 * Heart, share and compare buttons for a project.
 *
 * Works inside any "relative" image box, on any page:
 *   get_template_part('template-parts/project-lists/card-actions');                    // project in the loop
 *   get_template_part('template-parts/project-lists/card-actions', null, array('id' => 12));
 *
 * @package EstatePartners
 */

if (! defined('ABSPATH')) {
    exit;
}

ep_enqueue_project_lists();

$project = ep_project_data(! empty($args['id']) ? (int) $args['id'] : get_the_ID());
$button  = 'group flex h-9 w-9 items-center justify-center rounded bg-white text-base text-ink transition-colors hover:bg-gold-pale cursor-pointer lg:h-[1.625rem] lg:w-[1.625rem] lg:text-sm';
?>
<div class="absolute right-4 top-4 z-10 flex flex-col gap-1.5 lg:right-6 lg:top-6">
    <button type="button" class="<?php echo esc_attr($button); ?>" data-wishlist-toggle="<?php echo (int) $project['id']; ?>" aria-pressed="false"
        aria-label="<?php echo esc_attr(sprintf(__('Shortlist %s', 'estatepartners'), $project['name'])); ?>">
        <i class="fa-regular fa-heart group-aria-pressed:hidden!" aria-hidden="true"></i>
        <i class="fa-solid fa-heart hidden! text-brand-red group-aria-pressed:inline-block!" aria-hidden="true"></i>
    </button>

    <button type="button" class="<?php echo esc_attr($button); ?>" data-share-url="<?php echo esc_url($project['share_url']); ?>" data-share-title="<?php echo esc_attr($project['name']); ?>"
        aria-label="<?php echo esc_attr(sprintf(__('Share %s', 'estatepartners'), $project['name'])); ?>">
        <img src="<?php echo esc_url(ep_list_icon('share.svg')); ?>" alt="" class="h-4 w-4 lg:h-3 lg:w-3">
    </button>

    <?php if ($project['type']) : ?>
        <button type="button" class="<?php echo esc_attr($button); ?> aria-pressed:bg-gold-light" data-compare-toggle="<?php echo (int) $project['id']; ?>" data-type="<?php echo esc_attr($project['type']); ?>" aria-pressed="false"
            aria-label="<?php echo esc_attr(sprintf(__('Compare %s', 'estatepartners'), $project['name'])); ?>">
            <img src="<?php echo esc_url(ep_list_icon('compare.svg')); ?>" alt="" class="h-4 w-4 lg:h-3 lg:w-3">
        </button>
    <?php endif; ?>
</div>
