<?php

/**
 * Shared archive layout for the NRI Guidance and Buyers Guide post types.
 *
 * @package EstatePartners
 */

if (! defined('ABSPATH')) {
	exit;
}

$guide_hero_image = get_theme_file_uri('/assets/images/19_pexels_curtis_adams_7027791.png');
$guide_arrow_svg  = '<svg width="8" height="12" viewBox="0 0 8 12" fill="none" aria-hidden="true"><path d="M1.5 1.5L6 6l-4.5 4.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>';
$guide_terms      = get_terms(
	array(
		'taxonomy'   => $guide_taxonomy,
		'hide_empty' => false,
	)
);
$guide_current_term = is_tax($guide_taxonomy) ? get_queried_object() : null;
$guide_page_title   = $guide_current_term instanceof WP_Term
	? $guide_current_term->name
	: $guide_title;

get_header();
?>

<main id="primary" class="site-main font-poppins text-[#3a3a3a]">
	<section
		class="relative flex min-h-[380px] items-center justify-end bg-cover bg-center text-white before:absolute before:inset-0 before:bg-[linear-gradient(90deg,rgba(0,0,0,0)_30%,rgba(0,0,0,0.6)_100%)] before:content-[''] max-[640px]:min-h-[280px] max-[640px]:justify-center"
		style="background-image: url('<?php echo esc_url($guide_hero_image); ?>');">
		<div class="relative mr-[6%] w-[min(560px,90%)] max-[640px]:m-0">
			<h1 class="mb-2.5 font-prata text-5xl font-normal text-white max-[640px]:text-[34px]">
				<?php echo esc_html($guide_page_title); ?>
			</h1>
			<p class="m-0 text-xl leading-[1.4]"><?php echo esc_html($guide_intro); ?></p>
		</div>
	</section>

	<div class="mx-auto my-[42px] grid max-w-[1440px] grid-cols-[350px_minmax(0,1fr)] gap-[30px] px-8 max-[1024px]:grid-cols-1">
		<aside>
			<div class="rounded-[18px] bg-[#2e2a5e] px-9 pt-9 pb-10 text-white">
				<div class="mb-[26px] flex items-center gap-[22px]">
					<span class="grid size-[62px] shrink-0 place-items-center rounded-xl bg-white text-[#b5864d]">
						<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><rect x="5" y="3" width="14" height="18" rx="2"/><path d="M9 8h6M9 12h6M9 16h3"/></svg>
					</span>
					<div>
						<h2 class="mb-2 text-2xl font-semibold text-white"><?php echo esc_html($guide_title); ?></h2>
						<span class="block h-0.5 w-[52px] bg-[#b5864d]"></span>
					</div>
				</div>

				<?php if (! empty($guide_terms) && ! is_wp_error($guide_terms)) : ?>
					<ul class="-mx-3 m-0 list-none p-0">
						<?php foreach ($guide_terms as $guide_term) : ?>
							<?php $guide_term_link = get_term_link($guide_term); ?>
							<?php if (! is_wp_error($guide_term_link)) : ?>
								<li class="border-b border-white/20 last:border-0">
									<a
										href="<?php echo esc_url($guide_term_link); ?>"
										class="flex items-center justify-between rounded-lg px-[14px] py-[18px] text-sm font-semibold text-white no-underline transition-colors hover:bg-white hover:text-[#b5864d] <?php echo ($guide_current_term instanceof WP_Term && (int) $guide_current_term->term_id === (int) $guide_term->term_id) ? 'bg-white !text-[#b5864d]' : ''; ?>"
										<?php echo ($guide_current_term instanceof WP_Term && (int) $guide_current_term->term_id === (int) $guide_term->term_id) ? 'aria-current="page"' : ''; ?>>
										<span><?php echo esc_html($guide_term->name); ?></span>
										<span aria-hidden="true"><?php echo $guide_arrow_svg; // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
									</a>
								</li>
							<?php endif; ?>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>

			<div class="mt-7 rounded-[18px] border border-[#ecd9c6] bg-[#fbf6f1] px-4 pt-7 pb-4">
				<h2 class="mb-[22px] text-center font-prata text-2xl font-normal text-[#2e2a5e]">
					<?php esc_html_e('Talk to our Experts for Guidance', 'estatepartners'); ?>
				</h2>
				<div class="rounded-[10px] border border-[#ecd9c6] bg-white p-4">
					<?php echo do_shortcode('[wpforms id="41"]'); ?>
				</div>
			</div>
		</aside>

		<section class="flex flex-col gap-[18px]" aria-label="<?php echo esc_attr($guide_title); ?>">
			<?php if (have_posts()) : ?>
				<?php while (have_posts()) : the_post(); ?>
					<?php
					$guide_excerpt = has_excerpt()
						? get_the_excerpt()
						: wp_trim_words(wp_strip_all_tags(get_the_content()), 32);
					?>
					<article <?php post_class('grid grid-cols-[200px_minmax(0,1fr)_40px] items-center gap-7 rounded-lg border border-[#ecd9c6] bg-[#fbf6f1] p-[14px_40px_14px_14px] max-[640px]:grid-cols-1 max-[640px]:p-[14px]'); ?>>
						<a href="<?php the_permalink(); ?>" class="block h-[135px] overflow-hidden rounded-md bg-[#e8e1d9] max-[640px]:h-[180px]">
							<?php if (has_post_thumbnail()) : ?>
								<?php the_post_thumbnail('medium_large', array('class' => 'block h-full w-full object-cover')); ?>
							<?php else : ?>
								<span class="grid h-full w-full place-items-center text-4xl text-[#2e2a5e]" aria-hidden="true">
									<i class="fa-solid fa-book-open"></i>
								</span>
							<?php endif; ?>
						</a>

						<div class="min-w-0">
							<span class="inline-flex items-center gap-2 text-[11px] font-semibold uppercase text-[#b5864d]">
								<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></svg>
								<time datetime="<?php echo esc_attr(get_the_date(DATE_W3C)); ?>"><?php echo esc_html(get_the_date('M d, Y')); ?></time>
							</span>
							<h2 class="mt-[10px] mb-2 text-lg font-semibold">
								<a href="<?php the_permalink(); ?>" class="text-[#2e2a5e] no-underline hover:text-[#b5864d]"><?php the_title(); ?></a>
							</h2>
							<p class="m-0 line-clamp-3 text-[13px] leading-[1.5]"><?php echo esc_html($guide_excerpt); ?></p>
						</div>

						<a href="<?php the_permalink(); ?>" class="grid size-10 place-items-center justify-self-end rounded-full bg-[#2e2a5e] text-white max-[640px]:justify-self-end" aria-label="<?php echo esc_attr(get_the_title()); ?>">
							<?php echo $guide_arrow_svg; // phpcs:ignore WordPress.Security.EscapeOutput ?>
						</a>
					</article>
				<?php endwhile; ?>

				<?php
				$guide_pagination = paginate_links(
					array(
						'mid_size'  => 2,
						'prev_text' => __('Previous', 'estatepartners'),
						'next_text' => __('Next', 'estatepartners'),
						'type'      => 'list',
					)
				);
				if ($guide_pagination) :
				?>
					<nav
						class="mt-4 text-xs [&_ul]:flex [&_ul]:justify-end [&_ul]:gap-3 [&_a]:inline-flex [&_a]:min-h-8 [&_a]:min-w-8 [&_a]:items-center [&_a]:justify-center [&_a]:rounded [&_a]:border [&_a]:border-[#ecd9c6] [&_a]:px-2 [&_a]:text-[#888] [&_a:hover]:border-[#b5864d] [&_a:hover]:text-[#b5864d] [&_.current]:rounded [&_.current]:bg-[#2e2a5e] [&_.current]:px-2 [&_.current]:py-1 [&_.current]:text-white"
						aria-label="<?php esc_attr_e('Guide pagination', 'estatepartners'); ?>">
						<?php echo wp_kses_post($guide_pagination); ?>
					</nav>
				<?php endif; ?>
			<?php else : ?>
				<p class="rounded-lg border border-[#ecd9c6] bg-[#fbf6f1] px-5 py-8 text-center text-sm text-[#3a3a3a]">
					<?php esc_html_e('No guides found yet.', 'estatepartners'); ?>
				</p>
			<?php endif; ?>
		</section>
	</div>

	<?php get_template_part('template-parts/calculators'); ?>
</main>

<?php
get_footer();
