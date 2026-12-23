<?php

/**
 * template-parts/template-properties-card.php
 * Same design as before. The only change: <article> now carries data-* attributes the filter reads.
 */

// Get ACF fields
$image       = get_field('property_image');
$name        = get_field('property_name');
$location    = get_field('property_location');
$details     = get_field('property_detail_list'); // Group field
$price       = get_field('property_price');
$number      = get_field('contact_number');
$verified    = get_field('verified_button');
$page_link   = get_field('property_page');
$amenity_list = get_field('property_amenities');

// Get subfields from group
$total_units_title = !empty($details['units_title']) ? $details['units_title'] : 'Units';
$total_size_title  = !empty($details['size_title']) ? $details['size_title'] : 'Size';
$area_acres_title  = !empty($details['areas_title']) ? $details['areas_title'] : 'Areas';
$amenities_title   = !empty($details['amenities_title']) ? $details['amenities_title'] : 'Amenities';
$total_units       = !empty($details['units']) ? $details['units'] : '__';
$total_size        = !empty($details['size']) ? $details['size'] : '__';
$area_acres        = !empty($details['areas']) ? $details['areas'] : '__';
$amenities         = !empty($details['amenities']) ? $details['amenities'] : '__';

// Taxonomy terms for data target
$terms = get_the_terms(get_the_id(), 'property_type');

$target_class = '';
if ($terms && !is_wp_error($terms)) {
    $target_class = strtolower($terms[0]->slug);
}

// Check if it is any of the specific archive/listing templates
$is_target_template = (
    is_page_template('page-apartments.php') ||
    is_page_template('page-villas.php') ||
    is_page_template('page-plots.php')
);

/* ---------- Filter data (read by project-filters.js) ---------- */
$parsed     = ep_parse_price_text($price);
$area       = ep_card_area($location);
$cents      = ($target_class === 'plots' && !empty($details['size'])) ? ep_parse_cents($details['size']) : null;
$amenity_list = is_array($amenity_list) ? $amenity_list : ($amenity_list ? array($amenity_list) : array());
$amenity_names = array();

foreach ($amenity_list as $amenity) {
    if (is_numeric($amenity)) {
        $amenity = get_post((int) $amenity);
    }

    if ($amenity instanceof WP_Post) {
        $amenity_names[] = get_the_title($amenity);
    } elseif (is_string($amenity)) {
        $amenity_names[] = $amenity;
    }
}

$amenity_names = array_unique(array_filter(array_map('wp_strip_all_tags', $amenity_names)));
$amen_attr = implode('|', $amenity_names);
?>

<article class="project-pannel h-full relative bg-white rounded-2xl hover:border-gold/60 transition-colors shadow-lg not-[.hidden]:flex flex-col"
    data-target="<?php echo esc_attr($target_class); ?>"
    data-location="<?php echo esc_attr(sanitize_title($area)); ?>"
    data-location-label="<?php echo esc_attr($area); ?>"
    data-bhk="<?php echo esc_attr(implode(',', $parsed['bhk'])); ?>"
    data-price="<?php echo esc_attr($parsed['price'] !== null ? $parsed['price'] : ''); ?>"
    data-cents-min="<?php echo esc_attr($cents ? $cents['min'] : ''); ?>"
    data-cents-max="<?php echo esc_attr($cents ? $cents['max'] : ''); ?>"
    data-amenities="<?php echo esc_attr($amen_attr); ?>">

    <!-- Prime Location Badge -->
    <?php if ($is_target_template): ?>
        <div class="-left-4 absolute top-45 z-10">
            <p class="rounded-e-lg rounded-tl-lg py-2 px-4 bg-navy text-white font-semibold">Prime location</p>
            <div class="-top-0.5 left-0.5 relative w-0 h-0 border-l-[0.625rem] border-l-transparent border-t-[0.625rem] border-t-[#1B1B32] border-r-[0.625rem] border-r-transparent -rotate-135">
            </div>
        </div>
    <?php endif; ?>

    <div class="relative overflow-hidden rounded-t-2xl <?php echo $is_target_template ? 'h-68' : 'h-52' ?>">
        <?php if ($image) : ?>
            <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($name); ?>" class="w-full h-full object-cover" loading="lazy" />
        <?php endif; ?>

        <?php if ($verified) : ?>
            <span class="absolute top-4 left-4 inline-flex items-center gap-1 bg-green-600 text-white font-medium py-1 pl-1 pr-2.5 rounded-full text-xs">
                <i class="fa-solid fa-check text-green-600 bg-white rounded-full p-1"></i> Verified
            </span>
        <?php endif; ?>

        <?php get_template_part('template-parts/project-lists/card-actions'); ?>
    </div>

    <div class="p-5 sm:p-6 flex-1 flex flex-col">
        <div class="flex items-center justify-between gap-6">
            <div>
                <h3 class="text-2xl font-semibold text-gold-dark"><?php echo esc_html($name); ?></h3>
                <p class="text-navy mt-1">
                    <i class="fa-solid fa-location-dot mr-1.5"></i><?php echo esc_html($location); ?>
                </p>
            </div>

            <?php if ($is_target_template): ?>
                <a href="<?php echo esc_url($page_link); ?>" class="p-4 rounded-full bg-navy text-white leading-1"><i class="fa-solid fa-arrow-right"></i></a>
            <?php endif; ?>
        </div>

        <?php if (!$is_target_template): ?>
            <ul class="mt-4 grid grid-cols-2 gap-4 text-xs font-medium text-navy">
                <?php if ($total_size) : ?>
                    <li class="flex items-center gap-2">
                        <img src="https://estatepartners.in/wp-content/uploads/2026/10/areas-1.svg" alt="">
                        <div>
                            <p class="font-semibold"><?php echo esc_html($total_size_title); ?></p>
                            <p class="text-[#404042]"><?php echo esc_html($total_size); ?></p>
                        </div>
                    </li>
                <?php endif; ?>

                <?php if ($area_acres) : ?>
                    <li class="flex items-center gap-2">
                        <img src="https://estatepartners.in/wp-content/uploads/2026/10/areas-4.svg" alt="">
                        <div>
                            <p class="font-semibold"><?php echo esc_html($area_acres_title); ?></p>
                            <p class="text-[#404042]"><?php echo esc_html($area_acres); ?></p>
                        </div>
                    </li>
                <?php endif; ?>

                <?php if ($total_units) : ?>
                    <li class="flex items-center gap-2">
                        <img src="https://estatepartners.in/wp-content/uploads/2026/10/areas-3.svg" alt="">
                        <div>
                            <p class="font-semibold"><?php echo esc_html($total_units_title); ?></p>
                            <p class="text-[#404042]"><?php echo esc_html($total_units); ?></p>
                        </div>
                    </li>
                <?php endif; ?>

                <?php if ($amenities) : ?>
                    <li class="flex items-center gap-2">
                        <img src="https://estatepartners.in/wp-content/uploads/2026/10/areas-2.svg" alt="">
                        <div>
                            <p class="font-semibold"><?php echo esc_html($amenities_title); ?></p>
                            <p class='text-[#404042]'><?php echo $amenities; ?></p>
                        </div>
                    </li>
                <?php endif; ?>

                <?php if ($price) : ?>
                    <li class="col-span-2">
                        <p class="w-full px-4 py-2.5 rounded-lg text-center text-base text-navy bg-cream border border-gold/30">
                            <span class="font-semibold"><?php echo esc_html($price); ?></span>
                        </p>
                    </li>
                <?php endif; ?>
            </ul>

            <div class="mt-auto pt-4 grid grid-cols-2 gap-3 text-sm font-medium text-navy">
                <a href="tel:<?php echo esc_attr($number); ?>" class="inline-flex items-center justify-center border border-navy text-navy text-center rounded-lg py-2.5 px-3 hover:bg-navy hover:text-white transition-colors">Call Us <i class="fa-solid fa-arrow-right text-xs ml-2"></i></a>
                <?php if (!empty($page_link)) : ?>
                    <a href="<?php echo esc_url($page_link); ?>" class="inline-flex items-center justify-center border border-navy text-navy text-center rounded-lg py-2.5 px-3 hover:bg-navy hover:text-white transition-colors">Know More <i class="fa-solid fa-arrow-right text-xs ml-2"></i></a>
                <?php else : ?>
                    <button type="button" class="js-open-enquiry-modal inline-flex items-center justify-center border border-navy text-navy text-center rounded-lg py-2.5 px-3">
                        <span>Enquire Now</span>
                        <i class="fa-regular fa-paper-plane text-xs ml-2" aria-hidden="true"></i>
                    </button>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</article>