<?php

/**
 * Developer page (taxonomy: developer)
 *
 * Profile page for one developer: logo + introduction, a stats strip and the
 * developer's projects grouped by property type (Residential Apartments,
 * Residential Villas, Residential Plots). Matches the "Developers Page"
 * frames in the Estate Partners Main Figma file.
 *
 * WordPress loads this file automatically for every developer term, e.g.
 * /developer/aara-spaces/ and /developer/infinium-realty/. Projects are the
 * "project" posts assigned to that term under Projects > Developers.
 *
 * Content, in order of priority:
 *   1. ACF fields on the developer term (field group in ACF/acf-developer-taxonomy.json):
 *      developer_logo (image from the Media Library; array, ID or URL return
 *      format all work), developer_projects_subtitle, developer_stats (stat_1..4).
 *   2. The term's own Description (Projects > Developers > Edit) for the introduction.
 *   3. The $developer_defaults array below, keyed by term slug, for intro text
 *      and stats only. Logos come only from the Media Library; with no logo
 *      set, the circle shows the developer's initials instead.
 *
 * ACF is optional: every ACF call goes through ep_dev_field(), which returns
 * null when ACF is not active or throws (e.g. ACF Pro's
 * "Call to a member function init() on bool"), so the page never fatals.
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

$td = 'vnktheme-textdomain';

/* Shared class strings (same spacing as the other page templates). */
$container = 'container mx-auto px-4 sm:px-6 lg:px-8';

/* ------------------------------------------------------------------ *
 * Safe ACF access
 * ------------------------------------------------------------------ */
if (!function_exists('ep_dev_field')) {
    /**
     * get_field() for a term that never fatals.
     *
     * Returns null when ACF is not loaded or fails internally, so the template
     * falls back to term meta and defaults instead of a white screen.
     */
    function ep_dev_field($name, $term)
    {
        if (!function_exists('get_field')) {
            return null;
        }
        try {
            return get_field($name, 'term_' . (int) $term->term_id);
        } catch (\Throwable $e) {
            return null;
        }
    }
}

if (!function_exists('ep_dev_image')) {
    /**
     * Turn an ACF image value (array, attachment ID or URL) into src + alt.
     *
     * @param mixed  $value ACF image field value, or raw term meta.
     * @param string $size  Registered image size to use for IDs and arrays.
     * @return array{url:string,alt:string}
     */
    function ep_dev_image($value, $size = 'medium')
    {
        $out = array('url' => '', 'alt' => '');

        if (is_array($value)) {
            $id = !empty($value['ID']) ? (int) $value['ID'] : (!empty($value['id']) ? (int) $value['id'] : 0);
            if ($id) {
                $out['url'] = (string) wp_get_attachment_image_url($id, $size);
            }
            if ($out['url'] === '' && !empty($value['sizes'][$size])) {
                $out['url'] = (string) $value['sizes'][$size];
            }
            if ($out['url'] === '' && !empty($value['url'])) {
                $out['url'] = (string) $value['url'];
            }
            $out['alt'] = isset($value['alt']) ? (string) $value['alt'] : '';
        } elseif (is_numeric($value) && (int) $value > 0) {
            $out['url'] = (string) wp_get_attachment_image_url((int) $value, $size);
            $out['alt'] = (string) get_post_meta((int) $value, '_wp_attachment_image_alt', true);
        } elseif (is_string($value) && $value !== '' && filter_var($value, FILTER_VALIDATE_URL)) {
            $out['url'] = $value;
        }

        return $out;
    }
}

/* ------------------------------------------------------------------ *
 * Fallback content per developer (edit text here, keyed by term slug).
 * ACF values and the term description replace these when filled in.
 * ------------------------------------------------------------------ */
$developer_defaults = array(
    'aara-spaces' => array(
        'intro' => array(
            'At Aara Spaces, being the best property developers in Coimbatore, we don’t just build luxury residential plots or villas; we craft sanctuaries where elegance seamlessly meets nature. We believe true luxury lies not only in design but in the quiet moments of peace, the harmony of open skies, and the promise of space to truly breathe.',
            'Every Aara Spaces development is thoughtfully planned with a focus on location, connectivity, quality, and long-term value. From carefully chosen surroundings to well-planned layouts, every detail is designed to create a better way of living.',
        ),
        'stats' => array(
            array('value' => '8 yrs+', 'label' => 'In Coimbatore real estate'),
            array('value' => '5',      'label' => 'Completed Developments'),
            array('value' => '100%',   'label' => 'DTCP & RERA Registered'),
            array('value' => '3',      'label' => 'Focus Areas: Plots, Gated Communities, Commercial'),
        ),
    ),
    'infinium-realty' => array(
        'intro' => array(
            'At Infinium, we believe in creating vibrant and positive communities that reflect the dreams and aspirations of our clients. Our commitment to sustainability, innovation, and personalized service sets us apart in the real estate landscape. We are more than just a property development firm; we are passionate advocates of aspirational and sustainable living.',
            'What sets Infinium apart is our unwavering commitment to sustainable living. We recognize the importance of preserving our planet for future generations, and we integrate eco-friendly practices into every aspect of our operations. Vibrancy and positivity are the driving forces behind our approach.',
        ),
        'stats' => array(
            array('value' => '10 yrs+', 'label' => 'In Coimbatore real estate'),
            array('value' => '12',      'label' => 'Completed Developments'),
            array('value' => '100%',    'label' => 'DTCP & RERA Registered'),
            array('value' => '2',       'label' => 'Focus Areas: Villas and Apartments'),
        ),
    ),
);
$developer_defaults['aara']     = $developer_defaults['aara-spaces'];
$developer_defaults['infinium'] = $developer_defaults['infinium-realty'];

$defaults = isset($developer_defaults[$term->slug]) ? $developer_defaults[$term->slug] : array('intro' => array(), 'stats' => array());

/* ---------- Logo (Media Library via ACF, else raw term meta) ---------- */
$logo_value = ep_dev_field('developer_logo', $term);
if (empty($logo_value)) {
    // ACF stores the attachment ID in term meta, so this still works when ACF is off.
    $logo_value = get_term_meta($term->term_id, 'developer_logo', true);
}
$logo     = ep_dev_image($logo_value, 'medium');
$logo_url = $logo['url'];
$logo_alt = $logo['alt'] !== '' ? $logo['alt'] : sprintf(__('%s logo', $td), $term->name);

/* Initials shown in the circle when no logo is chosen yet, e.g. "AS". */
$initials = '';
foreach (preg_split('/\s+/', trim($term->name)) as $word) {
    if ($word !== '' && strlen($initials) < 2) {
        $initials .= function_exists('mb_substr') ? mb_strtoupper(mb_substr($word, 0, 1)) : strtoupper($word[0]);
    }
}

/* ---------- Introduction (term description, else defaults) ---------- */
$intro_html = trim((string) term_description($term));
if ($intro_html === '' && !empty($defaults['intro'])) {
    $intro_html = '<p>' . implode('</p><p>', array_map('esc_html', $defaults['intro'])) . '</p>';
}

/* ---------- Stats strip ---------- */
$stats     = array();
$acf_stats = ep_dev_field('developer_stats', $term);
if (is_array($acf_stats)) {
    for ($i = 1; $i <= 4; $i++) {
        $value = isset($acf_stats["stat_{$i}_value"]) ? trim((string) $acf_stats["stat_{$i}_value"]) : '';
        $label = isset($acf_stats["stat_{$i}_label"]) ? trim((string) $acf_stats["stat_{$i}_label"]) : '';
        if ($value !== '' || $label !== '') {
            $stats[] = array('value' => $value, 'label' => $label);
        }
    }
}
if (empty($stats)) {
    $stats = $defaults['stats'];
}

/* ---------- Projects, grouped by property type ---------- */
$group_labels = array(
    'apartment'  => 'Residential Apartments',
    'apartments' => 'Residential Apartments',
    'villa'      => 'Residential Villas',
    'villas'     => 'Residential Villas',
    'plot'       => 'Residential Plots',
    'plots'      => 'Residential Plots',
);
$group_order = array('Residential Apartments', 'Residential Villas', 'Residential Plots');

$projects = new WP_Query(array(
    'post_type'      => 'project',
    'posts_per_page' => -1,
    'no_found_rows'  => true,
    'tax_query'      => array(array(
        'taxonomy' => 'developer',
        'field'    => 'term_id',
        'terms'    => $term->term_id,
    )),
));

$groups = array(); // label => array of post IDs
foreach ($projects->posts as $project) {
    $types = get_the_terms($project, 'property_type');
    $label = 'Other Projects';
    if ($types && !is_wp_error($types)) {
        $slug  = strtolower($types[0]->slug);
        $label = isset($group_labels[$slug]) ? $group_labels[$slug] : $types[0]->name;
    }
    $groups[$label][] = $project;
}
uksort($groups, function ($a, $b) use ($group_order) {
    $ia = array_search($a, $group_order, true);
    $ib = array_search($b, $group_order, true);
    $ia = ($ia === false) ? 99 : $ia;
    $ib = ($ib === false) ? 99 : $ib;
    return $ia === $ib ? strcmp($a, $b) : $ia - $ib;
});

/* Subtitle under "Our Projects": ACF value, else built from the project types. */
$subtitle_value = ep_dev_field('developer_projects_subtitle', $term);
$subtitle       = is_string($subtitle_value) ? trim($subtitle_value) : '';
if ($subtitle === '') {
    $kinds = array();
    foreach (array_keys($groups) as $label) {
        if (strpos($label, 'Residential ') === 0) {
            $kinds[] = substr($label, strlen('Residential '));
        }
    }
    if (count($kinds) === 1) {
        $subtitle = sprintf('Premium Residential %s for Your Dream Home', $kinds[0]);
    } elseif (count($kinds) > 1) {
        $last     = array_pop($kinds);
        $subtitle = sprintf('Premium Residential %s and %s as Your Dream Home', implode(', ', $kinds), $last);
    }
}

$show_group_titles = count($groups) > 1;

/* Card widths: 1 / 2 / 3 per row, matching the gaps below. */
$card_col = 'w-full sm:w-[calc((100%-2rem)/2)] lg:w-[calc((100%-6rem)/3)]';
?>

<main id="primary" class="site-main">

    <!-- ======================= DEVELOPER INTRO ======================= -->
    <section class="bg-cream">
        <div class="<?php echo esc_attr($container); ?> py-14 sm:py-16 lg:py-20 xl:pt-[5.5rem] xl:pb-24">
            <div class="reveal flex flex-col md:flex-row items-center md:items-start gap-8 lg:gap-12 xl:gap-[4.5rem] max-w-[100rem] mx-auto">

                <div class="shrink-0 size-32 sm:size-40 xl:size-[11.4rem] rounded-full bg-white shadow-[5px_7px_16px_1px_rgba(134,134,134,0.16)] flex items-center justify-center overflow-hidden">
                    <?php if ($logo_url !== '') : ?>
                        <img src="<?php echo esc_url($logo_url); ?>" alt="<?php echo esc_attr($logo_alt); ?>" class="w-[66%] h-auto max-h-[60%] object-contain" loading="eager" decoding="async" />
                    <?php else : ?>
                        <span class="font-prata text-navy text-4xl sm:text-5xl xl:text-[3.5rem] leading-none" aria-hidden="true"><?php echo esc_html($initials); ?></span>
                    <?php endif; ?>
                </div>

                <div class="flex-1 min-w-0 text-center md:text-left">
                    <p class="font-poppins font-bold uppercase text-gold text-lg sm:text-xl xl:text-[1.75rem] leading-none"><?php esc_html_e('Developer', $td); ?></p>
                    <h1 class="mt-5 xl:mt-8 font-prata capitalize text-navy text-4xl sm:text-5xl xl:text-[3.5rem] leading-tight xl:leading-[3rem]"><?php echo esc_html($term->name); ?></h1>

                    <?php if ($intro_html !== '') : ?>
                        <div class="mt-6 xl:mt-11 max-w-[81rem] text-ink/80 text-base sm:text-lg xl:text-2xl leading-relaxed xl:leading-normal space-y-6 xl:space-y-7 text-left">
                            <?php echo wp_kses_post($intro_html); ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- ======================= STATS STRIP ======================= -->
    <?php if (!empty($stats)) : ?>
        <section class="bg-navy text-white">
            <div class="<?php echo esc_attr($container); ?> py-10 lg:py-12 xl:py-[3.3rem]">
                <ul class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-<?php echo (int) min(4, count($stats)); ?> gap-y-8 xl:gap-y-0">
                    <?php foreach ($stats as $i => $stat) : ?>
                        <li class="reveal flex items-center justify-center gap-4 xl:gap-5 px-4 xl:px-6 <?php echo $i > 0 ? 'xl:border-l xl:border-white/70' : ''; ?> <?php echo ($i % 2) ? 'sm:border-l sm:border-white/70' : ''; ?>">
                            <?php if ($stat['value'] !== '') : ?>
                                <span class="font-prata text-[#edd2af] text-4xl sm:text-5xl 2xl:text-6xl leading-[1.4] tracking-[-0.02em] whitespace-nowrap"><?php echo esc_html($stat['value']); ?></span>
                            <?php endif; ?>
                            <?php if ($stat['label'] !== '') : ?>
                                <span class="font-poppins font-medium text-base sm:text-lg 2xl:text-2xl leading-[1.4] tracking-[-0.02em] max-w-[16rem] 2xl:max-w-[18rem]"><?php echo esc_html($stat['label']); ?></span>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </section>
    <?php endif; ?>

    <!-- ======================= OUR PROJECTS ======================= -->
    <section class="py-16 sm:py-20 xl:pt-20 xl:pb-24">
        <div class="<?php echo esc_attr($container); ?>">

            <div class="reveal text-center max-w-3xl mx-auto">
                <h2 class="font-prata capitalize text-navy text-3xl sm:text-4xl xl:text-[2.625rem] leading-tight xl:leading-[3rem]"><?php esc_html_e('Our Projects', $td); ?></h2>
                <?php if ($subtitle !== '') : ?>
                    <p class="mt-4 text-body text-base leading-[1.5625rem]"><?php echo esc_html($subtitle); ?></p>
                <?php endif; ?>
            </div>

            <?php if (empty($groups)) : ?>
                <p class="mt-12 text-center text-body"><?php esc_html_e('No projects found for this developer yet.', $td); ?></p>
            <?php else : ?>
                <?php foreach ($groups as $label => $group_posts) : ?>
                    <div class="mt-12 xl:mt-[3.1rem]">

                        <?php if ($show_group_titles) : ?>
                            <div class="reveal border-b border-[#d9d9d9] mb-10 xl:mb-[4.5rem]">
                                <h3 class="inline-block font-prata capitalize text-navy text-2xl sm:text-3xl xl:text-[2.625rem] leading-tight xl:leading-[3rem] px-2 xl:px-8 pb-3 xl:pb-5 -mb-px border-b-2 border-gold"><?php echo esc_html($label); ?></h3>
                            </div>
                        <?php endif; ?>

                        <div class="flex flex-wrap gap-8 lg:gap-12 <?php echo $show_group_titles ? 'justify-start xl:px-[2.625rem]' : 'justify-center'; ?>">
                            <?php
                            global $post;
                            foreach ($group_posts as $post) :
                                setup_postdata($post);
                            ?>
                                <div class="<?php echo esc_attr($card_col); ?> max-w-[31.6rem]">
                                    <?php get_template_part('template-parts/template-properties-card'); ?>
                                </div>
                            <?php
                            endforeach;
                            wp_reset_postdata();
                            ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

        </div>
    </section>

</main>

<?php get_footer(); ?>
