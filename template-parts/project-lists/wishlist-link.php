<?php

/**
 * Heart icon with the number of shortlisted projects, linking to the wishlist page.
 * Used in header.php.
 *
 *   get_template_part('template-parts/project-lists/wishlist-link');
 *
 * @package EstatePartners
 */

if (! defined('ABSPATH')) {
    exit;
}

ep_enqueue_project_lists();
?>
<a href="<?php echo esc_url(ep_list_page_url('wishlist')); ?>" class="relative inline-flex h-11 w-10 shrink-0 max-[359px]:hidden lg:w-9 items-center justify-center text-2xl text-brand-red" aria-label="<?php esc_attr_e('Shortlisted projects', 'estatepartners'); ?>">
    <i class="fa-regular fa-heart" aria-hidden="true"></i>
    <span class="absolute right-0 top-0.5 flex h-[1.125rem] min-w-[1.125rem] items-center justify-center rounded-full bg-brand-red px-1 text-[0.625rem] font-semibold leading-none text-white" data-wishlist-badge hidden></span>
</a>
