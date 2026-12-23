<?php

/**
 * "Compare" in the floating bar (header.php). Opens the Compare Projects bar; on a page
 * about one project, that project is added first.
 *
 * @package EstatePartners
 */

if (! defined('ABSPATH')) {
    exit;
}

if (! ep_is_compare_page()) {
    return;
}

ep_enqueue_project_lists();

$project_id = ep_current_project_id();
$type       = $project_id ? ep_project_type_key($project_id) : '';
?>
<button type="button" class="p-3 rounded-l-lg bg-white shadow-lg hover:bg-gold hover:text-white transition-all cursor-pointer" data-compare-tray-open<?php echo $type ? ' data-project="' . (int) $project_id . '" data-type="' . esc_attr($type) . '"' : ''; ?> aria-label="<?php esc_attr_e('Compare projects', 'estatepartners'); ?>">
    <img src="<?php echo esc_url(ep_list_icon('compare.svg')); ?>" alt="" class="w-4 h-4">
</button>
