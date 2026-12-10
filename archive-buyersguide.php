<?php

/**
 * Buyers Guide archive.
 *
 * @package EstatePartners
 */

if (! defined('ABSPATH')) {
	exit;
}
$guide_hero_image = trailingslashit(wp_get_upload_dir()['baseurl']) . '2026/11/buyersguide.png';
$guide_taxonomy  = 'buyers_guide_category';
$guide_title     = __('Buyers Guide', 'estatepartners');
$guide_page_title = $guide_title;
$guide_intro     = __('Clear, practical advice to help you make confident property decisions.', 'estatepartners');

get_header();
?>

<main id="primary" class="site-main font-poppins text-[#3a3a3a]">
	<section
		class="relative flex min-h-[380px] items-center justify-end bg-cover bg-center text-white before:absolute before:inset-0 before:bg-[linear-gradient(90deg,rgba(0,0,0,0)_30%,rgba(0,0,0,0.6)_100%)] max-[640px]:before:bg-black/55 before:content-[''] max-[640px]:min-h-[280px] max-[640px]:justify-center"
		style="background-image: url('<?php echo esc_url($guide_hero_image); ?>');">
		<div class="relative mr-[6%] w-[min(560px,90%)] max-[640px]:m-0">
			<h1 class="mb-2.5 font-prata text-5xl font-normal text-white max-[640px]:text-[34px]">
				<?php echo esc_html($guide_page_title); ?>
			</h1>
			<?php if ($guide_intro): ?>
				<p class="m-0 text-xl leading-[1.4]"><?php echo esc_html($guide_intro); ?></p>
			<?php endif; ?>
		</div>
	</section>

	<?php
	require get_theme_file_path('/template-parts/guide-archive.php');
	?>

	<?php get_template_part('template-parts/calculators'); ?>
</main>

<?php
get_footer();
