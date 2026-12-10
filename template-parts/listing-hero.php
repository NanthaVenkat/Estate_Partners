<?php
/**
 * Banner at the top of the project listing pages (All projects, Apartments, Villas, Plots).
 *
 * Args:
 *   title    (string) Page heading. Defaults to the page title.
 *   subtitle (string) Line under the heading.
 *   image    (string) Background URL. Defaults to the page's featured image, then the
 *                     shared banner in the Media Library.
 *
 * @package EstatePartners
 */

if (! defined('ABSPATH')) {
    exit;
}

$hero_title    = ! empty($args['title']) ? $args['title'] : get_the_title();
$hero_subtitle = isset($args['subtitle']) ? $args['subtitle'] : '';
$hero_image    = ! empty($args['image']) ? $args['image'] : get_the_post_thumbnail_url(null, 'full');

if (! $hero_image) {
    // Built from the uploads URL so it resolves on local, staging and live alike.
    $hero_image = trailingslashit(wp_get_upload_dir()['baseurl']) . '2026/11/app_projects_banner-scaled.jpg';
}
?>
<section class="relative py-16 sm:py-20 lg:py-24 bg-cream bg-cover bg-center min-h-[22rem] lg:min-h-[490px] flex items-center"
    style="background-image: url(<?php echo esc_url($hero_image); ?>);">
    <div class="absolute inset-0 bg-linear-to-r from-black/80 via-black/40 to-transparent" aria-hidden="true"></div>
    <div class="container mx-auto relative px-4 sm:px-6 lg:px-8">
        <div class="lg:max-w-xl text-white">
            <h1 class="hero-title font-prata leading-snug"><?php echo esc_html($hero_title); ?></h1>
            <?php if ($hero_subtitle) : ?>
                <p class="mt-3 text-white/90 text-lg sm:text-xl lg:text-2xl leading-snug"><?php echo esc_html($hero_subtitle); ?></p>
            <?php endif; ?>
        </div>
    </div>
</section>
