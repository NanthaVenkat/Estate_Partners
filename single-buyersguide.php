<?php

/**
 * Single template for Buyers Guide posts.
 *
 * @package EstatePartners
 */

if (! defined('ABSPATH')) {
	exit;
}

get_header();
?>

<main id="primary" class="site-main bg-white">
	<?php while (have_posts()) : the_post(); ?>
		<article <?php post_class('py-10 sm:py-16'); ?>>
			<div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
				<nav class="mb-8 text-sm text-[#6B6B6B]" aria-label="<?php esc_attr_e('Breadcrumb', 'estatepartners'); ?>">
					<a href="<?php echo esc_url(home_url('/')); ?>" class="hover:text-gold"><?php esc_html_e('Home', 'estatepartners'); ?></a>
					<span class="mx-2" aria-hidden="true">/</span>
					<a href="<?php echo esc_url(get_post_type_archive_link('buyersguide')); ?>" class="hover:text-gold"><?php esc_html_e('Buyers Guide', 'estatepartners'); ?></a>
				</nav>

				<?php
				$terms = get_the_terms(get_the_ID(), 'buyers_guide_category');
				if ($terms && ! is_wp_error($terms)) :
				?>
					<p class="mb-3 text-xs font-semibold uppercase tracking-[0.16em] text-gold">
						<?php
						$term_links = array();
						foreach ($terms as $term) {
							$term_link = get_term_link($term);
							if (! is_wp_error($term_link)) {
								$term_links[] = sprintf(
									'<a class="hover:text-[#302F5A]" href="%1$s">%2$s</a>',
									esc_url($term_link),
									esc_html($term->name)
								);
							}
						}
						echo implode(' · ', $term_links); // phpcs:ignore WordPress.Security.EscapeOutput
						?>
					</p>
				<?php endif; ?>

				<h1 class="font-prata text-3xl leading-tight text-[#302F5A] sm:text-4xl lg:text-5xl"><?php the_title(); ?></h1>
				<div class="mt-5 mb-5 flex flex-wrap items-center gap-x-4 gap-y-2 text-sm text-[#6B6B6B]">
					<span><?php the_author(); ?></span>
					<time datetime="<?php echo esc_attr(get_the_date(DATE_W3C)); ?>"><?php echo esc_html(get_the_date()); ?></time>
				</div>

				<div class="grid items-start gap-10 lg:grid-cols-[minmax(0,1fr)_20rem] lg:gap-12">
					<div class="min-w-0">
						<?php if (has_post_thumbnail()) : ?>
							<figure class="mt-8 overflow-hidden rounded-2xl">
								<?php the_post_thumbnail('large', array('class' => 'h-auto max-h-[35rem] w-full object-cover')); ?>
							</figure>
						<?php endif; ?>

						<div class="mt-8 text-base leading-[1.8] text-[#444] [&>*+*]:mt-5 [&_h2]:font-prata [&_h2]:text-[1.75rem] [&_h2]:leading-[1.3] [&_h2]:text-[#302F5A] [&_h3]:font-prata [&_h3]:text-[1.4rem] [&_h3]:leading-[1.3] [&_h3]:text-[#302F5A] [&_h4]:font-prata [&_h4]:leading-[1.3] [&_h4]:text-[#302F5A] [&_a]:text-[#b3814e] [&_a]:underline [&_a]:underline-offset-2 [&_ul]:list-disc [&_ul]:pl-6 [&_ol]:list-decimal [&_ol]:pl-6 [&_blockquote]:border-l-[3px] [&_blockquote]:border-[#b3814e] [&_blockquote]:pl-4 [&_blockquote]:text-[#302F5A] [&_img]:h-auto [&_img]:max-w-full [&_img]:rounded-xl [&_table]:block [&_table]:max-w-full [&_table]:overflow-x-auto">
							<?php the_content(); ?>
						</div>

						<?php
						wp_link_pages(
							array(
								'before' => '<nav class="mt-8 flex gap-2 text-sm" aria-label="' . esc_attr__('Post pages', 'estatepartners') . '">',
								'after'  => '</nav>',
							)
						);
						?>

						<div class="mt-10 border-t border-ink-line pt-6">
							<a href="<?php echo esc_url(get_post_type_archive_link('buyersguide')); ?>" class="inline-flex items-center gap-2 text-sm font-semibold text-gold hover:text-[#302F5A]">
								<i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
								<?php esc_html_e('Back to Buyers Guide', 'estatepartners'); ?>
							</a>
						</div>
					</div>

					<aside aria-label="<?php esc_attr_e('Recent Buyers Guide articles', 'estatepartners'); ?>">
						<div class="rounded-2xl border border-gold/30 bg-[#FCF7F3] p-6">
							<h2 class="font-prata text-xl text-[#302F5A]"><?php esc_html_e('Recent Buyers Guide Articles', 'estatepartners'); ?></h2>
							<?php
							$recent = new WP_Query(
								array(
									'post_type'           => 'buyersguide',
									'post_status'         => 'publish',
									'posts_per_page'      => 5,
									'post__not_in'        => array(get_the_ID()),
									'ignore_sticky_posts' => true,
								)
							);
							?>

							<?php if ($recent->have_posts()) : ?>
								<ul class="mt-5 space-y-5">
									<?php while ($recent->have_posts()) : $recent->the_post(); ?>
										<li>
											<a href="<?php the_permalink(); ?>" class="group flex items-center gap-4">
												<span class="h-16 w-20 shrink-0 overflow-hidden rounded-lg bg-gold/10">
													<?php if (has_post_thumbnail()) : ?>
														<?php the_post_thumbnail('thumbnail', array('class' => 'h-full w-full object-cover', 'loading' => 'lazy')); ?>
													<?php endif; ?>
												</span>
												<span>
													<span class="block text-sm font-semibold leading-snug text-[#302F5A] group-hover:text-gold"><?php the_title(); ?></span>
													<time class="mt-1 block text-xs text-[#6B6B6B]" datetime="<?php echo esc_attr(get_the_date(DATE_W3C)); ?>"><?php echo esc_html(get_the_date()); ?></time>
												</span>
											</a>
										</li>
									<?php endwhile; ?>
								</ul>
							<?php else : ?>
								<p class="mt-4 text-sm text-[#6B6B6B]"><?php esc_html_e('No other Buyers Guide articles yet.', 'estatepartners'); ?></p>
							<?php endif; ?>
							<?php wp_reset_postdata(); ?>
						</div>
					</aside>
				</div>
			</div>
		</article>
	<?php endwhile; ?>
</main>

<?php
get_footer();
