<?php

/**
 * Wishlist (Favorite Projects) and Compare Projects: data, AJAX and assets.
 *
 * The visitor's lists live in their browser (localStorage), so guests need no account
 * and both pages stay safe to cache. The server only turns project IDs into markup.
 *
 * Templates:  page-wishlist.php, page-compare-projects.php
 * Components: template-parts/project-lists/
 * Script:     assets/js/project-lists.js
 *
 * @package EstatePartners
 */

if (! defined('ABSPATH')) {
    exit;
}

const EP_COMPARE_MAX  = 4;
const EP_WISHLIST_MAX = 60;

// Page width and side margins of the Figma frames (101px on a 1920px screen).
const EP_LIST_CONTAINER = 'mx-auto w-full max-w-[1920px] px-4 sm:px-6 lg:px-[5.26vw]';

/* -------------------------------------------------------------------------
 * Pages and assets
 * ---------------------------------------------------------------------- */

/**
 * The two pages this feature needs.
 *
 * @return array
 */
function ep_list_pages()
{
    return array(
        'wishlist' => array('title' => 'Favorite Projects', 'slug' => 'wishlist', 'template' => 'page-wishlist.php'),
        'compare'  => array('title' => 'Compare Projects', 'slug' => 'compare-projects', 'template' => 'page-compare-projects.php'),
    );
}

/**
 * Create the two pages once, the first time an editor opens wp-admin.
 * A page that already uses the slug is left alone, and a deleted page is not recreated.
 */
function ep_create_list_pages()
{
    if (wp_doing_ajax() || get_option('ep_list_pages_created') || ! current_user_can('publish_pages')) {
        return;
    }
    update_option('ep_list_pages_created', '1');

    foreach (ep_list_pages() as $page) {
        if (get_page_by_path($page['slug'])) {
            continue;
        }
        wp_insert_post(array(
            'post_type'     => 'page',
            'post_status'   => 'publish',
            'post_title'    => $page['title'],
            'post_name'     => $page['slug'],
            'page_template' => $page['template'],
        ));
    }
}
add_action('admin_init', 'ep_create_list_pages');

/**
 * URL of the wishlist or compare page.
 *
 * @param string $key 'wishlist' or 'compare'.
 * @return string
 */
function ep_list_page_url($key)
{
    static $urls = array();

    if (! isset($urls[$key])) {
        $pages = ep_list_pages();
        $found = get_posts(array(
            'post_type'   => 'page',
            'post_status' => 'publish',
            'numberposts' => 1,
            'fields'      => 'ids',
            'meta_key'    => '_wp_page_template',
            'meta_value'  => $pages[$key]['template'],
        ));
        $urls[$key] = $found ? get_permalink($found[0]) : home_url('/' . $pages[$key]['slug'] . '/');
    }

    return $urls[$key];
}

/**
 * Load the script. Called by the components that need it, so no other page is affected.
 */
function ep_enqueue_project_lists()
{
    if (wp_script_is('ep-project-lists', 'enqueued')) {
        return;
    }

    $file = '/assets/js/project-lists.js';
    wp_enqueue_script('ep-project-lists', get_template_directory_uri() . $file, array(), filemtime(get_template_directory() . $file), true);
    wp_localize_script('ep-project-lists', 'epProjectLists', array(
        'ajaxUrl'     => admin_url('admin-ajax.php'),
        'compareUrl'  => ep_list_page_url('compare'),
        'compareMax'  => EP_COMPARE_MAX,
        'wishlistMax' => EP_WISHLIST_MAX,
    ));
}

/**
 * A wishlist is personal and empty for crawlers: keep it out of search results.
 */
function ep_wishlist_robots($robots)
{
    return is_page_template('page-wishlist.php') ? wp_robots_no_robots($robots) : $robots;
}
add_filter('wp_robots', 'ep_wishlist_robots');

/**
 * Share, compare and other icons already uploaded to the Media Library (same URLs as header.php).
 *
 * @param string $file File name.
 * @return string
 */
function ep_list_icon($file)
{
    return 'https://estatepartners.in/wp-content/uploads/2026/11/' . $file;
}

/**
 * The project the current page is about: a single project, or a landing page chosen
 * as a project's "Property Page".
 *
 * @return int 0 when the page is not about one project.
 */
function ep_current_project_id()
{
    static $id = null;

    if (null !== $id) {
        return $id;
    }
    $id = 0;

    if (is_singular('project')) {
        $id = get_queried_object_id();
    } elseif (is_page() && ! is_front_page()) {
        $found = get_posts(array(
            'post_type'   => 'project',
            'post_status' => 'publish',
            'numberposts' => 1,
            'fields'      => 'ids',
            'meta_key'    => 'property_page',
            'meta_value'  => (string) get_queried_object_id(),
        ));
        $id = $found ? (int) $found[0] : 0;
    }

    return $id;
}

/**
 * Whether the floating bar offers "Compare" here: project pages, project listings and the wishlist.
 *
 * @return bool
 */
function ep_is_compare_page()
{
    return ep_current_project_id()
        || is_page_template(array(
            'page-apartments.php', 'page-villas.php', 'page-plots.php',
            'page-apartments-acf.php', 'page-villas-acf.php', 'page-plots-acf.php',
            'aprtment.php', 'villas.php', 'plots.php', 'page-project.php', 'page-wishlist.php',
        ))
        || is_tax(array('property_type', 'developer', 'project_location'))
        || is_post_type_archive('project')
        || estatepartners_is_project_search();
}

/* -------------------------------------------------------------------------
 * Project data
 * ---------------------------------------------------------------------- */

/**
 * Property types that can be compared. Only projects of one type are compared together.
 *
 * @return array
 */
function ep_compare_types()
{
    return array(
        'plots'      => array('label' => __('Plots', 'estatepartners'), 'singular' => __('Plot', 'estatepartners'), 'card' => __('Residential Plot', 'estatepartners')),
        'apartments' => array('label' => __('Apartments', 'estatepartners'), 'singular' => __('Apartment', 'estatepartners'), 'card' => __('Apartment', 'estatepartners')),
        'villas'     => array('label' => __('Villas', 'estatepartners'), 'singular' => __('Villa', 'estatepartners'), 'card' => __('Villa', 'estatepartners')),
    );
}

/**
 * Comparison type of a project, whichever singular/plural term slug it uses.
 *
 * @param int $id Project ID.
 * @return string '' when the project has none of the three types.
 */
function ep_project_type_key($id)
{
    $terms = get_the_terms($id, 'property_type');
    if (! $terms || is_wp_error($terms)) {
        return '';
    }

    $slugs = wp_list_pluck($terms, 'slug');
    foreach (array_keys(ep_compare_types()) as $key) {
        if (array_intersect($slugs, estatepartners_project_type_slugs($key))) {
            return $key;
        }
    }

    return '';
}

/**
 * Price text to rupees: "Rs 2.83 Crs Onwards" => 28300000, "21 Lakhs Per Cent" => 2100000.
 *
 * @param string $text Price without the BHK part.
 * @return int|null
 */
function ep_list_price_number($text)
{
    if (! preg_match('/(\d[\d,]*(?:\.\d+)?)\s*(crores?|crs?|lakhs?|lacs?|l|k)?(?![a-z])/i', $text, $m)) {
        return null;
    }

    $units = array('c' => 10000000, 'l' => 100000, 'k' => 1000);
    $unit  = isset($m[2]) ? strtolower(substr($m[2], 0, 1)) : '';

    return (int) round((float) str_replace(',', '', $m[1]) * (isset($units[$unit]) ? $units[$unit] : 1));
}

/**
 * Everything the cards, filters and comparison tables need about one project.
 *
 * @param int $id Project ID.
 * @return array
 */
function ep_project_data($id)
{
    static $cache = array();

    if (isset($cache[$id])) {
        return $cache[$id];
    }

    $types    = ep_compare_types();
    $type     = ep_project_type_key($id);
    $image    = get_field('property_image', $id);
    $details  = get_field('property_detail_list', $id);
    $details  = is_array($details) ? $details : array();
    $price    = trim((string) get_field('property_price', $id));
    $parsed   = ep_parse_price_text($price);
    $location = (string) get_field('property_location', $id);
    $name     = get_field('property_name', $id);

    // "4 BHK Villa | Rs 4.5 Crs Onwards" => "4 BHK Villa" and "Rs 4.5 Crs Onwards".
    $config     = '';
    $price_text = $price;
    if (preg_match('/^(.*?\bBHK\b[^\d₹|]*?)\s*[-–—:|]*\s*((?:Rs|₹|\d).*)$/isu', $price, $m)) {
        $config     = trim($m[1]);
        $price_text = trim($m[2]);
    }

    $amenities = array();
    foreach ((array) get_field('property_amenities', $id) as $amenity) {
        if ($amenity) {
            $amenities[] = wp_strip_all_tags(get_the_title($amenity));
        }
    }

    $extra = array();
    foreach (ep_compare_fields() as $key => $field) {
        $extra[$key] = 'tab' === $field['type'] ? '' : get_field('compare_' . $key, $id);
    }

    if (! $extra['inventory']) {
        $extra['inventory'] = ucwords(str_replace(array('-', '_'), ' ', (string) get_post_meta($id, 'project_status', true)));
    }

    // Facts already entered in "Property Detail List" fill the matching comparison rows.
    $detail = function ($key) use ($details) {
        return ! empty($details[$key]) ? trim(wp_strip_all_tags($details[$key])) : '';
    };
    $approval = $detail('size_title') . ' ' . $detail('size');
    if (! $extra['configuration'] && false !== stripos($detail('size'), 'BHK')) {
        $extra['configuration'] = $detail('size');
    }
    if (! $extra['total_area'] && preg_match('/\d/', $detail('areas'))) {
        $extra['total_area'] = $detail('areas');
    }
    if (! $extra['total_units'] && preg_match('/units|plots/i', $detail('units_title') ? $detail('units_title') : 'Units')) {
        $extra['total_units'] = $detail('units');
    }
    foreach (array('rera', 'dtcp') as $key) {
        if (! $extra[$key] && false !== stripos($approval, $key) && false !== stripos($approval, 'approved')) {
            $extra[$key] = __('Approved', 'estatepartners');
        }
    }
    $per_cent = false !== stripos($price, 'per cent');
    if ($per_cent && ! $extra['price_cent']) {
        $extra['price_cent'] = $price;
    }

    // BHK sizes named in the configuration ("2, 3 & 4 BHK") or in the price ("4 BHK - Rs ...").
    $bhk = $parsed['bhk'];
    if (preg_match_all('/\d+(?:\.\d+)?/', (string) $extra['configuration'], $m)) {
        $bhk = array_values(array_unique(array_merge($bhk, $m[0])));
        sort($bhk, SORT_NUMERIC);
    }

    $amenities = array_values(array_unique(array_filter($amenities)));
    $phone     = preg_replace('/[^\d+]/', '', (string) get_field('contact_number', $id));

    // One value for the "Status / Handover" filter: "Ready to move", "2027", ...
    $handover = $extra['handover'] ? $extra['handover'] : $extra['status'];
    if (false !== stripos((string) $extra['status'], 'ready')) {
        $handover = $extra['status'];
    }

    $page_link = (string) get_field('property_page', $id);

    $cache[$id] = array_merge($extra, array(
        'id'              => $id,
        'name'            => $name ? $name : get_the_title($id),
        'type'            => $type,
        'type_label'      => $type ? $types[$type]['singular'] : '',
        'type_card'       => $type ? $types[$type]['card'] : '',
        'location'        => $location,
        'area'            => ep_card_area($location),
        'image'           => ! empty($image['sizes']['medium_large']) ? $image['sizes']['medium_large'] : (! empty($image['url']) ? $image['url'] : ''),
        'thumb'           => ! empty($image['sizes']['thumbnail']) ? $image['sizes']['thumbnail'] : (! empty($image['url']) ? $image['url'] : ''),
        'verified'        => (bool) get_field('verified_button', $id),
        'price'           => $price,
        'price_config'    => $config,
        'price_text'      => $price_text,
        'price_total'     => $per_cent ? '' : $price_text,
        'price_number'    => ep_list_price_number($price_text),
        'bhk'             => $bhk,
        'configuration'   => $extra['configuration'] ? $extra['configuration'] : ($bhk ? implode(', ', $bhk) . ' BHK' : ''),
        'phone'           => $phone ? $phone : '+917092958830', // same number as header.php
        'page_link'       => $page_link,
        'share_url'       => $page_link ? $page_link : get_permalink($id),
        'details'         => $details,
        'amenity_names'   => $amenities,
        'amenity_summary' => $amenities ? $amenities : (preg_match('/amenit/i', $detail('amenities_title')) ? $detail('amenities') : ''),
        'handover_filter' => (string) $handover,
    ));

    return $cache[$id];
}

/**
 * Clean a list of IDs down to published projects, in the order given.
 *
 * @param mixed  $raw   Array or comma-separated string.
 * @param int    $limit Maximum number of IDs.
 * @param string $type  Keep only this comparison type ('' = any).
 * @return int[]
 */
function ep_valid_project_ids($raw, $limit, $type = '')
{
    $raw = is_array($raw) ? $raw : explode(',', (string) $raw);
    $raw = array_slice(array_values(array_unique(array_filter(array_map('absint', array_filter($raw, 'is_scalar'))))), 0, EP_WISHLIST_MAX);
    if (! $raw) {
        return array();
    }

    $ids = get_posts(array(
        'post_type'   => 'project',
        'post_status' => 'publish',
        'post__in'    => $raw,
        'orderby'     => 'post__in',
        'numberposts' => count($raw),
    ));
    $ids = wp_list_pluck($ids, 'ID');

    if ($type) {
        $ids = array_filter($ids, function ($id) use ($type) {
            return ep_project_type_key($id) === $type;
        });
    }

    return array_slice(array_values($ids), 0, $limit);
}

/**
 * All published projects of one comparison type.
 *
 * @param string $type Comparison type.
 * @return int[]
 */
function ep_project_ids_by_type($type)
{
    $posts = get_posts(array(
        'post_type'   => 'project',
        'post_status' => 'publish',
        'numberposts' => -1,
        'tax_query'   => array(array(
            'taxonomy' => 'property_type',
            'field'    => 'slug',
            'terms'    => estatepartners_project_type_slugs($type),
        )),
    ));

    return wp_list_pluck($posts, 'ID');
}

/* -------------------------------------------------------------------------
 * Comparison fields and tables
 * ---------------------------------------------------------------------- */

/**
 * Extra project fields used by the comparison. They appear in the project editor in a
 * "Project - Comparison Details" box. A field left empty is never guessed on the site.
 *
 * @return array
 */
function ep_compare_fields()
{
    $yes_no = array('Yes' => 'Yes', 'No' => 'No');

    return array(
        'tab_overview'       => array('label' => 'Overview', 'type' => 'tab'),
        'inventory'          => array('label' => 'Inventory Status', 'type' => 'text', 'placeholder' => 'Available'),
        'status'             => array('label' => 'Construction Status', 'type' => 'text', 'placeholder' => 'Ready to move / Ready to construct / Under construction'),
        'handover'           => array('label' => 'Handover', 'type' => 'text', 'placeholder' => 'Immediate / 2027'),
        'total_area'         => array('label' => 'Total Area', 'type' => 'text', 'placeholder' => '5.27 Acres'),
        'total_units'        => array('label' => 'Total Units / Plots', 'type' => 'text', 'placeholder' => '56 Plots'),
        'brochure'           => array('label' => 'Brochure (PDF)', 'type' => 'file', 'return_format' => 'url', 'mime_types' => 'pdf'),

        'tab_plots'          => array('label' => 'Plots', 'type' => 'tab'),
        'plot_size'          => array('label' => 'Plot Size Range', 'type' => 'text', 'placeholder' => '2.5 - 5.5 Cents'),
        'road_width'         => array('label' => 'Road Width', 'type' => 'text', 'placeholder' => '9.0 m Wide Road'),
        'price_cent'         => array('label' => 'Price / Cent', 'type' => 'text'),
        'dtcp'               => array('label' => 'DTCP', 'type' => 'text', 'placeholder' => 'Approved'),
        'water'              => array('label' => 'Water', 'type' => 'select', 'choices' => $yes_no),
        'electricity'        => array('label' => 'Electricity', 'type' => 'select', 'choices' => $yes_no),
        'drainage'           => array('label' => 'Drainage', 'type' => 'select', 'choices' => $yes_no),
        'compound_wall'      => array('label' => 'Compound Wall', 'type' => 'select', 'choices' => $yes_no),
        'security'           => array('label' => 'Security', 'type' => 'select', 'choices' => $yes_no),

        'tab_homes'          => array('label' => 'Apartments & Villas', 'type' => 'tab'),
        'configuration'      => array('label' => 'Configuration', 'type' => 'text', 'placeholder' => '2, 3, 4 BHK', 'instructions' => 'Leave empty to use the BHK sizes from Property Price.'),
        'towers'             => array('label' => 'Towers', 'type' => 'text'),
        'land_area'          => array('label' => 'Land Area', 'type' => 'text'),
        'saleable_area'      => array('label' => 'Saleable Area', 'type' => 'text'),
        'carpet_area'        => array('label' => 'Carpet Area', 'type' => 'text'),
        'super_builtup_area' => array('label' => 'Super Built-up Area', 'type' => 'text'),
        'price_sqft'         => array('label' => 'Price / Sq. Ft.', 'type' => 'text'),
        'parking'            => array('label' => 'Parking', 'type' => 'select', 'choices' => $yes_no),

        'tab_legal'          => array('label' => 'Legal, Loan & Location', 'type' => 'tab'),
        'rera'               => array('label' => 'RERA', 'type' => 'text', 'placeholder' => 'Approved'),
        'loan'               => array('label' => 'Loan Availability', 'type' => 'select', 'choices' => $yes_no),
        'airport'            => array('label' => 'Coimbatore Airport', 'type' => 'text', 'placeholder' => '5.5 km, 10 mins'),
        'railway'            => array('label' => 'Railway Station', 'type' => 'text', 'placeholder' => '12.2 km, 30 mins'),
        'bus_stop'           => array('label' => 'Nearest Bus Stop', 'type' => 'text', 'placeholder' => '2 km, 4 mins'),
    );
}

/**
 * Register the box above in the project editor.
 */
function ep_register_compare_fields()
{
    if (! function_exists('acf_add_local_field_group')) {
        return;
    }

    $fields = array();
    foreach (ep_compare_fields() as $key => $field) {
        $field['key']  = 'field_ep_compare_' . $key;
        $field['name'] = 'tab' === $field['type'] ? '' : 'compare_' . $key;
        if ('select' === $field['type']) {
            $field['allow_null']    = 1;
            $field['default_value'] = false;
        }
        if ('tab' !== $field['type']) {
            $field['wrapper'] = array('width' => '50');
        }
        $fields[] = $field;
    }

    acf_add_local_field_group(array(
        'key'        => 'group_ep_compare',
        'title'      => 'Project - Comparison Details',
        'fields'     => $fields,
        'menu_order' => 20,
        'location'   => array(array(array('param' => 'post_type', 'operator' => '==', 'value' => 'project'))),
    ));
}
add_action('acf/init', 'ep_register_compare_fields');

/**
 * Tables shown for a type: title, intro, and rows of ep_project_data() key => label.
 *
 * @param string $type Comparison type.
 * @return array
 */
function ep_compare_sections($type)
{
    $location = array(
        'title' => __('Location & Connectivity', 'estatepartners'),
        'intro' => __('Get an overview of location and connectivity details in one place.', 'estatepartners'),
        'rows'  => array('airport' => 'Coimbatore Airport', 'railway' => 'Railway Station', 'bus_stop' => 'Nearest Bus Stop'),
    );
    $overview = array(
        'title' => __('Project Overview', 'estatepartners'),
        'intro' => __('Get a fast overview of the most important project facts in one place.', 'estatepartners'),
        'rows'  => array('name' => 'Project Name', 'type_label' => 'Property Type', 'area' => 'Location'),
    );

    if ('plots' === $type) {
        $overview['rows'] += array('inventory' => 'Inventory Status', 'handover' => 'Handover');

        return array(
            $overview,
            array(
                'title' => __('Plot & Project Details', 'estatepartners'),
                'intro' => __('Get an overview of plot and project details in one place.', 'estatepartners'),
                'rows'  => array('total_area' => 'Total Area', 'total_units' => 'Total No of Plots', 'plot_size' => 'Plot Size Range', 'road_width' => 'Road Width'),
            ),
            array(
                'title' => __('Pricing & Finance', 'estatepartners'),
                'intro' => __('Get an overview of pricing and finance details in one place.', 'estatepartners'),
                'rows'  => array('price_total' => 'Price', 'price_cent' => 'Price / Cent', 'loan' => 'Loan Availability'),
            ),
            array(
                'title' => __('Approvals & Legal', 'estatepartners'),
                'intro' => __('Get an overview of approvals and legal details in one place.', 'estatepartners'),
                'rows'  => array('rera' => 'RERA', 'dtcp' => 'DTCP'),
            ),
            array(
                'title' => __('Infrastructure & Facilities', 'estatepartners'),
                'intro' => __('Get a fast overview of infrastructure and project facilities in one place.', 'estatepartners'),
                'rows'  => array('water' => 'Water', 'electricity' => 'Electricity', 'drainage' => 'Drainage', 'compound_wall' => 'Compound Wall', 'security' => 'Security', 'amenity_summary' => 'Amenities'),
            ),
            $location,
        );
    }

    $overview['rows'] += array('configuration' => 'Configuration', 'inventory' => 'Inventory Status', 'status' => 'Status', 'handover' => 'Handover');

    return array(
        $overview,
        array(
            'title' => __('Project Details', 'estatepartners'),
            'intro' => __('Get a fast overview of project details in one place.', 'estatepartners'),
            'rows'  => array('total_area' => 'Total Area', 'total_units' => 'Total Units', 'towers' => 'Towers', 'land_area' => 'Land Area', 'rera' => 'RERA'),
        ),
        array(
            'title' => __('Unit & Pricing', 'estatepartners'),
            'intro' => __('Get an overview of unit and pricing details in one place.', 'estatepartners'),
            'rows'  => array('saleable_area' => 'Saleable Area', 'carpet_area' => 'Carpet Area', 'super_builtup_area' => 'Super Built-up Area', 'price_sqft' => 'Price / Sq. Ft.', 'price_total' => 'Price', 'loan' => 'Loan Availability'),
        ),
        array(
            'title' => __('Facilities', 'estatepartners'),
            'intro' => __('Get an overview of parking and amenities in one place.', 'estatepartners'),
            'rows'  => array('parking' => 'Parking', 'amenity_summary' => 'Amenities'),
        ),
        $location,
    );
}

/* -------------------------------------------------------------------------
 * AJAX: read-only public listings, so no nonce (same as ep_ajax_load_projects)
 * ---------------------------------------------------------------------- */

/**
 * Wishlist cards for the given IDs. "ids" in the reply drops projects that no longer exist.
 */
function ep_ajax_wishlist()
{
    $ids = ep_valid_project_ids(isset($_GET['ids']) ? sanitize_text_field(wp_unslash($_GET['ids'])) : '', EP_WISHLIST_MAX);

    ob_start();
    foreach ($ids as $id) {
        get_template_part('template-parts/project-lists/project-card', null, array('id' => $id));
    }
    wp_send_json_success(array('ids' => $ids, 'html' => ob_get_clean()));
}
add_action('wp_ajax_ep_wishlist', 'ep_ajax_wishlist');
add_action('wp_ajax_nopriv_ep_wishlist', 'ep_ajax_wishlist');

/**
 * Selected type and projects, from ?compare_type=plots&compare_ids=12,34.
 *
 * @return array
 */
function ep_compare_request()
{
    $type = isset($_GET['compare_type']) ? sanitize_key(wp_unslash($_GET['compare_type'])) : '';
    $type = array_key_exists($type, ep_compare_types()) ? $type : 'plots';
    $ids  = isset($_GET['compare_ids']) ? sanitize_text_field(wp_unslash($_GET['compare_ids'])) : '';

    return array('type' => $type, 'ids' => ep_valid_project_ids($ids, EP_COMPARE_MAX, $type));
}

/**
 * The comparison board: slots, tables and project picker.
 */
function ep_ajax_compare()
{
    $request = ep_compare_request();

    ob_start();
    get_template_part('template-parts/project-lists/compare-board', null, $request);
    wp_send_json_success($request + array('html' => ob_get_clean()));
}
add_action('wp_ajax_ep_compare', 'ep_ajax_compare');
add_action('wp_ajax_nopriv_ep_compare', 'ep_ajax_compare');

/**
 * The "Compare Projects" bar opened from project cards and the floating button.
 */
function ep_ajax_compare_tray()
{
    $request = ep_compare_request();

    ob_start();
    get_template_part('template-parts/project-lists/compare-tray', null, $request);
    wp_send_json_success($request + array('html' => ob_get_clean()));
}
add_action('wp_ajax_ep_compare_tray', 'ep_ajax_compare_tray');
add_action('wp_ajax_nopriv_ep_compare_tray', 'ep_ajax_compare_tray');
