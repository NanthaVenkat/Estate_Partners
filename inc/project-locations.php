<?php

/**
 * Keeps the "Locations" of a project (project_location taxonomy) in step with its
 * "Property Location" field, so every area with a project has a page such as
 * /location/kalapatti/ that lists all of its projects.
 *
 * Page template: taxonomy-project_location.php
 * Homepage list: template-parts/project-locations.php
 *
 * @package EstatePartners
 */

if (! defined('ABSPATH')) {
    exit;
}

/**
 * The Location for an area name, matched by slug and then by name.
 *
 * @param string $area Area name, e.g. "Kalapatti".
 * @return WP_Term|false
 */
function ep_get_location_term($area)
{
    $term = get_term_by('slug', sanitize_title($area), 'project_location');

    return $term ? $term : get_term_by('name', $area, 'project_location');
}

/**
 * Assign a project to the Location named in its "Property Location", creating it if needed.
 * Locations ticked by hand stay. When the area changes, the one set here earlier is replaced.
 *
 * @param int|string $post_id Post being saved (ACF also passes "options", "term_12", ...).
 */
function ep_sync_project_location($post_id)
{
    if (! is_numeric($post_id) || 'project' !== get_post_type($post_id) || wp_is_post_revision($post_id)) {
        return;
    }

    $post_id  = (int) $post_id;
    $area     = ep_card_area(get_post_meta($post_id, 'property_location', true));
    $previous = (int) get_post_meta($post_id, '_ep_location_term', true);
    $current  = 0;

    if ('' !== $area) {
        $term = ep_get_location_term($area);
        if ($term) {
            $current = (int) $term->term_id;
        } elseif ('publish' === get_post_status($post_id)) {
            $created = wp_insert_term($area, 'project_location');
            $current = is_wp_error($created) ? 0 : (int) $created['term_id'];
        }
    }

    if ($previous && $previous !== $current) {
        wp_remove_object_terms($post_id, $previous, 'project_location');
        delete_post_meta($post_id, '_ep_location_term');
    }
    if ($current && ! has_term($current, 'project_location', $post_id)) {
        wp_set_object_terms($post_id, $current, 'project_location', true);
        update_post_meta($post_id, '_ep_location_term', $current);
    }
}
add_action('acf/save_post', 'ep_sync_project_location', 20); // after ACF has saved the fields

/**
 * Drafts and scheduled projects get their Location when they go live.
 */
function ep_sync_location_on_publish($new_status, $old_status, $post)
{
    if ('publish' === $new_status && 'publish' !== $old_status) {
        ep_sync_project_location($post->ID);
    }
}
add_action('transition_post_status', 'ep_sync_location_on_publish', 20, 3);

/**
 * Do the same once for the projects that already exist, the first time an editor opens wp-admin.
 */
function ep_sync_existing_locations()
{
    if (wp_doing_ajax() || get_option('ep_locations_synced') || ! current_user_can('manage_categories')) {
        return;
    }
    update_option('ep_locations_synced', '1');

    $ids = get_posts(array(
        'post_type'   => 'project',
        'post_status' => 'publish',
        'numberposts' => -1,
        'fields'      => 'ids',
    ));
    array_map('ep_sync_project_location', $ids);
}
add_action('admin_init', 'ep_sync_existing_locations');
