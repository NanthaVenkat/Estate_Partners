<?php

/**
 * "Explore Properties by Location": one tile per area that has a published project.
 *
 * Areas come from each project's "Property Location" ("Kalapatti, Coimbatore" => "Kalapatti"),
 * so a tile appears with the first project in an area and goes away with the last one.
 * A tile opens the area's landing page, e.g. /location/kalapatti/ (see inc/project-locations.php).
 * If that page does not exist yet, it opens the project search for the area.
 *
 *   get_template_part('template-parts/project-locations');
 *
 * @package EstatePartners
 */

if (! defined('ABSPATH')) {
    exit;
}

$projects = get_posts(array(
    'post_type'   => 'project',
    'post_status' => 'publish',
    'numberposts' => -1,
));

$locations = array();
foreach ($projects as $project) {
    $area = ep_card_area(get_post_meta($project->ID, 'property_location', true));
    if ('' !== $area) {
        $locations[sanitize_title($area)] = $area;
    }
}

if (! $locations) {
    return;
}
natcasesort($locations);
?>
<section id="locations" class="pb-16 sm:pb-20 lg:pb-24 bg-white scroll-mt-24">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12 reveal">
            <p class="section-eyebrow mb-3">Explore Properties by Location</p>
            <h2 class="section-title">Find the right property in the right neighbourhood</h2>
            <p class="mt-4 max-w-4xl mx-auto text-navy leading-relaxed">Explore residential projects across some of Coimbatore's most sought-after and fast-developing locations.</p>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-3 2xl:grid-cols-4 gap-3 sm:gap-6 text-gold-dark text-sm sm:text-lg">
            <?php foreach ($locations as $area) :
                $term = ep_get_location_term($area);
                $url  = $term && $term->count ? get_term_link($term) : add_query_arg(
                    array('s' => '', 'post_type' => 'project', 'location' => rawurlencode($area)),
                    home_url('/')
                ); ?>
                <a href="<?php echo esc_url($url); ?>" class="border border-[#9D520E25] p-3 sm:p-4 rounded-2xl bg-cream flex items-center gap-2 sm:gap-4 hover:border-gold transition-colors">
                    <img src="https://estatepartners.in/wp-content/uploads/2026/10/Location_icon.svg" alt="" class="w-8 h-8 sm:w-10 sm:h-10 shrink-0">
                    <span class="font-medium leading-tight min-w-0 break-words"><?php echo esc_html($area); ?></span>
                    <i class="fa-solid fa-arrow-right ml-auto hidden sm:inline" aria-hidden="true"></i>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
