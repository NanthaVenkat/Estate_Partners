<?php

/**
 * A project chosen for comparison. Args: project (from ep_project_data()).
 *
 * @package EstatePartners
 */

if (! defined('ABSPATH')) {
    exit;
}

$project = $args['project'];
$facts   = array(
    array('fa-building', __('Project Type', 'estatepartners'), $project['type_card']),
    array('fa-helmet-safety', __('Status', 'estatepartners'), $project['status']),
);
?>
<article class="relative flex flex-col overflow-hidden rounded-xl border border-gold/50 bg-cream">
    <button type="button" data-compare-remove="<?php echo (int) $project['id']; ?>" class="absolute right-3 top-3 z-10 flex h-8 w-8 items-center justify-center rounded-full bg-white text-navy shadow transition-colors hover:bg-navy hover:text-white cursor-pointer"
        aria-label="<?php echo esc_attr(sprintf(__('Remove %s from comparison', 'estatepartners'), $project['name'])); ?>">
        <i class="fa-solid fa-xmark" aria-hidden="true"></i>
    </button>

    <div class="aspect-[336/262] bg-gold-pale">
        <?php if ($project['image']) : ?>
            <img src="<?php echo esc_url($project['image']); ?>" alt="<?php echo esc_attr($project['name']); ?>" class="h-full w-full object-cover">
        <?php endif; ?>
    </div>

    <div class="flex flex-1 flex-col p-3 sm:p-5 xl:px-7">
        <h3 class="text-base sm:text-xl font-semibold leading-snug text-gold-dark">
            <?php if ($project['page_link']) : ?>
                <a href="<?php echo esc_url($project['page_link']); ?>" class="hover:underline"><?php echo esc_html($project['name']); ?></a>
            <?php else : ?>
                <?php echo esc_html($project['name']); ?>
            <?php endif; ?>
        </h3>
        <p class="text-sm text-[#404042]"><?php echo esc_html($project['location']); ?></p>

        <ul class="mt-4 space-y-2.5 text-xs text-[#404042]">
            <?php foreach ($facts as $fact) :
                if (! $fact[2]) {
                    continue;
                } ?>
                <li class="flex items-center gap-2.5">
                    <i class="fa-solid <?php echo esc_attr($fact[0]); ?> w-5 text-center text-base text-navy" aria-hidden="true"></i>
                    <span><strong class="font-semibold text-navy"><?php echo esc_html($fact[1]); ?>:</strong> <?php echo esc_html($fact[2]); ?></span>
                </li>
            <?php endforeach; ?>
        </ul>

        <div class="mt-auto pt-5">
            <button type="button" class="w-full rounded-lg bg-navy px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-navy-dark cursor-pointer" data-enquire><?php esc_html_e('Enquire Now', 'estatepartners'); ?></button>
        </div>
    </div>
</article>
