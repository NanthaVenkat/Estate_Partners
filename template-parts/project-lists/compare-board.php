<?php

/**
 * The comparison: heading, project slots, tables, brochures and the project picker.
 * Printed on page load and again by AJAX whenever the selection changes.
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

$type       = $args['type'];
$types      = ep_compare_types();
$projects   = array_map('ep_project_data', $args['ids']);
$candidates = array_values(array_diff(ep_project_ids_by_type($type), $args['ids']));
$free       = EP_COMPARE_MAX - count($projects);

$heading = $projects
    ? sprintf(__('Compare: %s', 'estatepartners'), implode(' vs ', wp_list_pluck($projects, 'name')))
    : sprintf(__('Choose %s to compare', 'estatepartners'), strtolower($types[$type]['label']));
?>
<h2 class="font-prata text-2xl leading-snug text-navy outline-none sm:text-3xl xl:text-4xl" tabindex="-1" data-compare-heading><?php echo esc_html($heading); ?></h2>

<div class="mt-8 grid grid-cols-2 gap-3 sm:gap-5 xl:grid-cols-[minmax(0,17fr)_repeat(4,minmax(0,20fr))]">
    <?php
    get_template_part('template-parts/project-lists/compare-steps');

    foreach ($projects as $project) {
        get_template_part('template-parts/project-lists/compare-card', null, array('project' => $project));
    }
    for ($slot = 0; $slot < $free; $slot++) {
        get_template_part('template-parts/project-lists/compare-slot', null, array(
            'suggestions' => array_slice($candidates, $slot * 2, 2),
            'can_add'     => (bool) $candidates,
            'first'       => 0 === $slot,
        ));
    }
    ?>
</div>

<?php
if ($projects) {
    foreach (ep_compare_sections($type) as $section) {
        get_template_part('template-parts/project-lists/compare-table', null, $section + array('projects' => $projects));
    }
    get_template_part('template-parts/project-lists/compare-brochures', null, array('projects' => $projects));
}

if ($free && $candidates) {
    get_template_part('template-parts/project-lists/compare-picker', null, array(
        'label' => $types[$type]['label'],
        'ids'   => $candidates,
        'free'  => $free,
    ));
}
