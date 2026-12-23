<?php

/**
 * Project card with wishlist, share and compare buttons.
 *
 * Args:
 *   id (int) Project ID. Defaults to the project in the loop.
 *
 * The data-* attributes are read by template-parts/project-lists/filters.php.
 *
 * @package EstatePartners
 */

if (! defined('ABSPATH')) {
    exit;
}

$project = ep_project_data(! empty($args['id']) ? (int) $args['id'] : get_the_ID());
$button  = 'inline-flex h-10 items-center justify-center gap-2.5 whitespace-nowrap rounded border border-navy px-2 text-sm leading-none lg:h-[2.1875rem] font-medium text-navy transition-colors hover:bg-navy hover:text-white cursor-pointer';

// Fact, default label, icon. The icons follow the Figma card.
$facts = array(
    array('size', __('Size', 'estatepartners'), 'areas-1.svg'),
    array('amenities', __('Amenities', 'estatepartners'), 'areas-4.svg'),
    array('areas', __('Areas', 'estatepartners'), 'areas-3.svg'),
    array('units', __('Units', 'estatepartners'), 'areas-4.svg'),
);
?>
<article class="flex h-full flex-col rounded-xl border border-gold/50 bg-cream"
    data-project-card="<?php echo (int) $project['id']; ?>"
    data-bhk="<?php echo esc_attr(implode('|', $project['bhk'])); ?>"
    data-price="<?php echo esc_attr($project['price_number']); ?>"
    data-location="<?php echo esc_attr($project['area']); ?>"
    data-amenities="<?php echo esc_attr(implode('|', $project['amenity_names'])); ?>"
    data-handover="<?php echo esc_attr($project['handover_filter']); ?>">

    <div class="relative aspect-[402/258] overflow-hidden rounded-t-xl bg-gold-pale">
        <?php if ($project['image']) : ?>
            <img src="<?php echo esc_url($project['image']); ?>" alt="<?php echo esc_attr($project['name']); ?>" class="h-full w-full object-cover" loading="lazy">
        <?php endif; ?>

        <?php if ($project['verified']) : ?>
            <span class="absolute left-[1.375rem] top-4 inline-flex h-7 items-center gap-1.5 rounded-full bg-[#008000] pl-[0.4375rem] pr-3 text-[0.625rem] font-medium leading-none text-white">
                <i class="fa-solid fa-circle-check text-[1.0625rem]" aria-hidden="true"></i><?php esc_html_e('Verified', 'estatepartners'); ?>
            </span>
        <?php endif; ?>

        <?php get_template_part('template-parts/project-lists/card-actions', null, array('id' => $project['id'])); ?>
    </div>

    <div class="flex flex-1 flex-col px-5 pb-6 pt-4 sm:px-6 2xl:px-8">
        <h3 class="text-[1.375rem] font-semibold leading-[1.4] text-gold"><?php echo esc_html($project['name']); ?></h3>
        <?php if ($project['area']) : ?>
            <p class="leading-[1.4] text-[#404042]"><?php echo esc_html($project['area']); ?></p>
        <?php endif; ?>

        <ul class="mt-4.5 grid grid-cols-[8fr_7fr] gap-x-2 gap-y-4.5 text-[0.8125rem] leading-[1.35]">
            <?php foreach ($facts as $fact) :
                if (empty($project['details'][$fact[0]])) {
                    continue;
                }
                $label = ! empty($project['details'][$fact[0] . '_title']) ? $project['details'][$fact[0] . '_title'] : $fact[1];
                $icon  = false !== stripos($label . $project['details'][$fact[0]], 'cctv') ? 'areas-2.svg' : $fact[2]; ?>
                <li class="flex items-center gap-2.5">
                    <img src="<?php echo esc_url('https://estatepartners.in/wp-content/uploads/2026/10/' . $icon); ?>" alt="" width="30" height="30" class="shrink-0" loading="lazy">
                    <div class="min-w-0">
                        <p class="font-semibold text-navy"><?php echo esc_html($label); ?></p>
                        <p class="font-medium text-[#404042]"><?php echo wp_kses_post($project['details'][$fact[0]]); ?></p>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>

        <div class="mt-auto pt-5">
            <?php if ($project['price_text']) : ?>
                <p class="flex min-h-[2.8125rem] items-center justify-center gap-4 rounded-lg bg-navy px-3 py-2 text-center text-[0.9375rem] 2xl:text-base font-semibold text-white">
                    <?php if ($project['price_config']) : ?>
                        <span class="shrink-0 border-r border-white/70 pr-4 font-extrabold"><?php echo esc_html($project['price_config']); ?></span>
                    <?php endif; ?>
                    <span><?php echo esc_html($project['price_text']); ?></span>
                </p>
            <?php endif; ?>

            <div class="mt-4 flex gap-3 *:flex-1 2xl:gap-9">
                <?php if ($project['phone']) : ?>
                    <a href="tel:<?php echo esc_attr($project['phone']); ?>" class="<?php echo esc_attr($button); ?>"><?php esc_html_e('Call Us', 'estatepartners'); ?> <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i></a>
                <?php endif; ?>
                <?php if ($project['page_link']) : ?>
                    <a href="<?php echo esc_url($project['page_link']); ?>" class="<?php echo esc_attr($button); ?>"><?php esc_html_e('Know More', 'estatepartners'); ?> <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i></a>
                <?php else : ?>
                    <button type="button" class="<?php echo esc_attr($button); ?>" data-enquire><?php esc_html_e('Enquire Now', 'estatepartners'); ?></button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</article>
