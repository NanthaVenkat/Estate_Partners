<?php

/**
 * Heart in the floating bar (header.php). Shown only on a page about one project.
 *
 * @package EstatePartners
 */

if (! defined('ABSPATH')) {
    exit;
}

$project_id = ep_current_project_id();
if (! $project_id) {
    return;
}

ep_enqueue_project_lists();
?>
<button type="button" class="group p-3 rounded-l-lg bg-white shadow-lg hover:bg-gold-pale transition-all cursor-pointer" data-wishlist-toggle="<?php echo (int) $project_id; ?>" aria-pressed="false" aria-label="<?php esc_attr_e('Shortlist this project', 'estatepartners'); ?>">
    <span class="flex h-4 w-4 items-center justify-center text-base">
        <i class="fa-regular fa-heart group-aria-pressed:hidden!" aria-hidden="true"></i>
        <i class="fa-solid fa-heart hidden! text-brand-red group-aria-pressed:inline-block!" aria-hidden="true"></i>
    </span>
</button>
