<?php

/**
 * Location page (taxonomy: project_location)
 *
 * Landing page for one area, e.g. /location/saravanampatti/, following the
 * "Location Page" frame in the Estate Partners Main Figma file.
 *
 * Sections reuse the project landing page template parts, so the typography
 * and components match the rest of the site:
 *   - Hero + quick links                (this file, shared classes)
 *   - Why Choose                        property-landing/investment-location.php
 *   - Pros & Considerations             property-landing/ownership-vs-investment.php
 *   - Location Advantage                property-landing/location-advantage.php
 *   - Location Benefits                 property-landing/location-benefits.php
 *   - Top plots / apartments / villas   template-properties-card.php
 *   - FAQs                              property-landing/faq.php
 *
 * Those parts call get_field() without a post ID. On this page they must read
 * the location term, not the first project, so ep_location_part() points ACF
 * at the term while each part renders. Fields: ACF/acf-location-taxonomy.json
 * (same field names as the project-page groups, unique keys).
 *
 * @package EstatePartners
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

$term = get_queried_object();
if (!($term instanceof WP_Term)) {
    get_footer();
    return;
}

$td        = 'vnktheme-textdomain';
$container = 'container mx-auto px-4 sm:px-6 lg:px-8';
$name      = $term->name;
$acf_id    = 'term_' . (int) $term->term_id;

/*
 * Quick-link icons. They are the same on every location page, so they are set
 * here, not in ACF. Replace each placeholder with the icon's Media Library URL.
 */
$location_icons = array(
    'plots'      => 'https://placehold.co/84x84/f5ecdc/8f6535/png?text=Plots',
    'apartments' => 'https://placehold.co/84x84/f5ecdc/8f6535/png?text=Apts',
    'villas'     => 'https://placehold.co/84x84/f5ecdc/8f6535/png?text=Villas',
    'experts'    => 'https://placehold.co/84x84/302f5a/ffffff/png?text=Call',
);

/* ------------------------------------------------------------------ *
 * Helpers
 * ------------------------------------------------------------------ */
if (!function_exists('ep_location_part')) {
    /**
     * Render a template part with ACF reading the given term for get_field()
     * calls that pass no post ID. Calls with an explicit ID are untouched.
     */
    function ep_location_part($slug, $acf_id)
    {
        $point_at_term = function ($preload, $post_id) use ($acf_id) {
            return $post_id ? $preload : $acf_id;
        };
        add_filter('acf/pre_load_post_id', $point_at_term, 10, 2);
        get_template_part($slug);
        remove_filter('acf/pre_load_post_id', $point_at_term, 10);
    }
}

if (!function_exists('ep_location_text')) {
    /** Trimmed text field of the term, or the fallback when empty / ACF is off. */
    function ep_location_text($field, $acf_id, $fallback = '')
    {
        if (!function_exists('get_field')) {
            return $fallback;
        }
        try {
            $value = get_field($field, $acf_id);
        } catch (\Throwable $e) {
            $value = '';
        }
        $value = is_string($value) ? trim($value) : '';
        return $value !== '' ? $value : $fallback;
    }
}

/* ------------------------------------------------------------------ *
 * Hero
 * ------------------------------------------------------------------ */
$eyebrow   = ep_location_text('loc_eyebrow', $acf_id);
$heading   = ep_location_text('loc_heading', $acf_id, $name . ', Coimbatore');
$intro     = trim((string) term_description($term));
$cta_label = ep_location_text('loc_cta_label', $acf_id, sprintf(__('Get project details in %s', $td), $name));
$cta_link  = ep_location_text('loc_cta_link', $acf_id, '#location-projects');

// Map: ACF embed (iframe code or src URL), else a map of the location by name.
$map_src = '';
$map_raw = ep_location_text('loc_map_embed', $acf_id);
if ($map_raw !== '' && preg_match('/src=["\']([^"\']+)["\']/i', $map_raw, $m)) {
    $map_raw = html_entity_decode($m[1]);
}
if ($map_raw !== '' && preg_match('#^https://(www\.)?(google\.[a-z.]+|maps\.google\.[a-z.]+)/#i', $map_raw)) {
    $map_src = $map_raw;
}
if ($map_src === '') {
    $map_src = 'https://maps.google.com/maps?q=' . rawurlencode($name . ', Coimbatore, Tamil Nadu') . '&z=13&output=embed';
}

/* ------------------------------------------------------------------ *
 * Projects in this location, grouped by property type
 * ------------------------------------------------------------------ */
$type_groups = array(
    'plots'      => array('eyebrow' => __('Residential Plots', $td),  'title' => __('Top Residential Plots In %s', $td),  'link' => home_url('/plots/'),      'posts' => array()),
    'apartments' => array('eyebrow' => __('Apartments', $td),         'title' => __('Top Apartments In %s', $td),         'link' => home_url('/apartments/'), 'posts' => array()),
    'villas'     => array('eyebrow' => __('Residential Villas', $td), 'title' => __('Top Residential Villas In %s', $td), 'link' => home_url('/villas/'),     'posts' => array()),
);
$type_alias = array('plot' => 'plots', 'apartment' => 'apartments', 'villa' => 'villas');

$projects = new WP_Query(array(
    'post_type'      => 'project',
    'post_status'    => 'publish',
    'posts_per_page' => -1,
    'no_found_rows'  => true,
    'tax_query'      => array(array(
        'taxonomy' => 'project_location',
        'field'    => 'term_id',
        'terms'    => $term->term_id,
    )),
));

foreach ($projects->posts as $project) {
    $types = get_the_terms($project, 'property_type');
    if (!$types || is_wp_error($types)) {
        continue;
    }
    $slug = strtolower($types[0]->slug);
    $slug = isset($type_alias[$slug]) ? $type_alias[$slug] : $slug;
    if (isset($type_groups[$slug])) {
        $type_groups[$slug]['posts'][] = $project;
    }
}

$has_projects = false;
foreach ($type_groups as $group) {
    if (!empty($group['posts'])) {
        $has_projects = true;
        break;
    }
}

/* Quick links: jump to the section on this page, else the listing page. */
$quick_links = array(
    array('key' => 'plots',      'title' => __('Find Plots for Sale', $td)),
    array('key' => 'apartments', 'title' => __('Apartments for Sale', $td)),
    array('key' => 'villas',     'title' => __('Find Villas for Sale', $td)),
);
?>

<main id="primary" class="site-main">

    <!-- ======================= HERO ======================= -->
    <section class="bg-cream py-12 sm:py-16">
        <div class="<?php echo esc_attr($container); ?>">
            <div class="grid lg:grid-cols-[minmax(0,1fr)_minmax(0,1.5fr)] gap-10 lg:gap-12 items-center">

                <div class="reveal">
                    <?php if ($eyebrow !== '') : ?>
                        <p class="section-eyebrow mb-3"><?php echo esc_html($eyebrow); ?></p>
                    <?php endif; ?>
                    <h1 class="hero-title font-prata text-navy leading-snug"><?php echo esc_html($heading); ?></h1>
                    <span class="block mt-5 w-28 h-px bg-gold" aria-hidden="true"></span>

                    <?php if ($intro !== '') : ?>
                        <div class="section-intro mt-5 max-w-xl space-y-4">
                            <?php echo wp_kses_post($intro); ?>
                        </div>
                    <?php endif; ?>

                    <a href="<?php echo esc_url($cta_link); ?>" class="btn btn-primary mt-8">
                        <span><?php echo esc_html($cta_label); ?></span>
                        <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>

                <div class="reveal rounded-3xl overflow-hidden border border-gold/50 bg-white h-[18rem] sm:h-auto sm:aspect-[976/527]">
                    <iframe src="<?php echo esc_url($map_src); ?>" title="<?php echo esc_attr(sprintf(__('Map of %s', $td), $name)); ?>" class="block w-full h-full border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                </div>
            </div>

            <!-- Quick links -->
            <div class="reveal mt-10 rounded-xl bg-gold/20 p-3 sm:p-4">
                <ul class="grid sm:grid-cols-2 xl:grid-cols-4 gap-3 sm:gap-4">
                    <?php foreach ($quick_links as $link) :
                        $target = !empty($type_groups[$link['key']]['posts']) ? '#location-' . $link['key'] : $type_groups[$link['key']]['link'];
                    ?>
                        <li>
                            <a href="<?php echo esc_url($target); ?>" class="group flex items-center gap-4 h-full rounded-xl bg-white p-5 transition-shadow hover:shadow-lg">
                                <img src="<?php echo esc_url($location_icons[$link['key']]); ?>" alt="" width="42" height="42" class="size-10 shrink-0 object-contain" loading="lazy" />
                                <span class="flex-1 min-w-0">
                                    <span class="block font-semibold text-gold-dark"><?php echo esc_html($link['title']); ?></span>
                                    <span class="block text-sm text-body"><?php echo esc_html(sprintf(__('in %s', $td), $name)); ?></span>
                                </span>
                                <i class="fa-solid fa-arrow-right text-gold-dark transition-transform group-hover:translate-x-1" aria-hidden="true"></i>
                            </a>
                        </li>
                    <?php endforeach; ?>
                    <li>
                        <!-- Not .js-open-enquiry-modal: that class forces the gold button sheen. The script below forwards the click. -->
                        <button type="button" data-ep-enquiry class="group flex items-center gap-4 w-full h-full rounded-xl bg-navy p-5 text-left text-white transition-colors hover:bg-navy-dark">
                            <img src="<?php echo esc_url($location_icons['experts']); ?>" alt="" width="40" height="40" class="size-10 shrink-0 object-contain" loading="lazy" />
                            <span class="flex-1 min-w-0">
                                <span class="block font-semibold"><?php esc_html_e('Connect with Our Experts', $td); ?></span>
                                <span class="block text-sm text-white/80"><?php esc_html_e('Enquire Now', $td); ?></span>
                            </span>
                        </button>
                    </li>
                </ul>
            </div>
        </div>
    </section>

    <!-- ======================= WHY CHOOSE ======================= -->
    <?php ep_location_part('template-parts/property-landing/investment-location', $acf_id); ?>

    <!-- ======================= PROS & CONSIDERATIONS ======================= -->
    <?php ep_location_part('template-parts/property-landing/ownership-vs-investment', $acf_id); ?>

    <!-- ======================= LOCATION ADVANTAGE ======================= -->
    <?php ep_location_part('template-parts/property-landing/location-advantage', $acf_id); ?>

    <!-- ======================= LOCATION BENEFITS ======================= -->
    <?php ep_location_part('template-parts/property-landing/location-benefits', $acf_id); ?>

    <!-- ======================= PROJECTS IN THIS LOCATION ======================= -->
    <div id="location-projects" class="scroll-mt-28">
        <?php if (!$has_projects) : ?>
            <section class="py-16 sm:py-20 lg:py-24">
                <div class="<?php echo esc_attr($container); ?> text-center">
                    <h2 class="reveal section-title"><?php echo esc_html(sprintf(__('Projects In %s', $td), $name)); ?></h2>
                    <p class="reveal section-intro mt-3"><?php esc_html_e('New projects in this location are coming soon. Talk to our experts for the latest options.', $td); ?></p>
                    <button type="button" class="js-open-enquiry-modal btn btn-primary mt-6"><?php esc_html_e('Enquire Now', $td); ?></button>
                </div>
            </section>
        <?php else : ?>
            <?php
            $shade = false;
            foreach ($type_groups as $key => $group) :
                if (empty($group['posts'])) {
                    continue;
                }
            ?>
                <section id="location-<?php echo esc_attr($key); ?>" class="scroll-mt-28 py-16 sm:py-20 lg:py-24 <?php echo $shade ? 'bg-cream' : ''; ?>">
                    <div class="<?php echo esc_attr($container); ?>">
                        <p class="section-eyebrow text-center mb-3"><?php echo esc_html($group['eyebrow']); ?></p>
                        <h2 class="reveal section-title text-center"><?php echo esc_html(sprintf($group['title'], $name)); ?></h2>

                        <div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-8 lg:gap-12 mt-10 sm:mt-12">
                            <?php
                            global $post;
                            foreach ($group['posts'] as $post) :
                                setup_postdata($post);
                                get_template_part('template-parts/template-properties-card');
                            endforeach;
                            wp_reset_postdata();
                            ?>
                        </div>
                    </div>
                </section>
            <?php
                $shade = !$shade;
            endforeach;
            ?>
        <?php endif; ?>
    </div>

    <!-- ======================= FAQ ======================= -->
    <?php ep_location_part('template-parts/property-landing/faq', $acf_id); ?>

    <script>
        /* The navy "Connect with Our Experts" tile opens the shared enquiry modal. */
        document.querySelectorAll('[data-ep-enquiry]').forEach(function(btn) {
            btn.addEventListener('click', function() {
                var trigger = document.querySelector('.js-open-enquiry-modal');
                if (trigger) trigger.click();
            });
        });
    </script>

</main>

<?php get_footer(); ?>
