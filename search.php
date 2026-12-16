<?php
/**
 * Search results template.
 *
 * @package EstatePartners
 */

if (! defined('ABSPATH')) {
    exit;
}

get_header();

$is_project_search = function_exists('estatepartners_is_project_search') && estatepartners_is_project_search();
?>

<main id="primary" class="site-main bg-white">
    <section class="py-12 sm:py-16">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <header class="mb-8">
                <p class="section-eyebrow">
                    <?php esc_html_e('Search', 'estatepartners'); ?>
                </p>
                <h1 class="mt-2 font-prata text-3xl text-navy sm:text-4xl">
                    <?php
                    if ($is_project_search && '' === get_search_query()) {
                        esc_html_e('Properties matching your search', 'estatepartners');
                    } else {
                        printf(
                            esc_html__('Search results for: %s', 'estatepartners'),
                            '<span class="text-gold">' . esc_html(get_search_query()) . '</span>'
                        );
                    }
                    ?>
                </h1>
                <?php if ($is_project_search) : ?>
                    <p class="mt-3 text-sm text-muted">
                        <?php
                        global $wp_query;
                        printf(
                            esc_html(_n('%s property found', '%s properties found', (int) $wp_query->found_posts, 'estatepartners')),
                            esc_html(number_format_i18n((int) $wp_query->found_posts))
                        );
                        ?>
                    </p>
                <?php endif; ?>
            </header>

            <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>" class="mb-10 flex max-w-2xl flex-col gap-3 sm:flex-row">
                <?php if ($is_project_search) : ?>
                    <input type="hidden" name="post_type" value="project" />
                    <?php foreach (array('property_type', 'location', 'bhk', 'project_status') as $filter_key) :
                        $filter_value = isset($_GET[$filter_key]) ? sanitize_text_field(wp_unslash($_GET[$filter_key])) : '';
                        if ('' === $filter_value) {
                            continue;
                        } ?>
                        <input type="hidden" name="<?php echo esc_attr($filter_key); ?>" value="<?php echo esc_attr($filter_value); ?>" />
                    <?php endforeach; ?>
                <?php endif; ?>
                <label for="search-results-query" class="sr-only"><?php esc_html_e('Search', 'estatepartners'); ?></label>
                <input id="search-results-query" type="search" name="s" value="<?php echo esc_attr(get_search_query()); ?>" class="min-w-0 flex-1 rounded-lg border border-ink-line px-4 py-3 text-sm text-navy focus:border-gold focus:outline-none focus:ring-2 focus:ring-gold/30" />
                <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-navy px-6 py-3 font-semibold text-white transition-colors hover:bg-gold">
                    <i class="fa-solid fa-magnifying-glass text-sm" aria-hidden="true"></i>
                    <?php esc_html_e('Search', 'estatepartners'); ?>
                </button>
            </form>

            <?php if ($is_project_search && have_posts()) : ?>
                <div class="project-pannel-wrr grid sm:grid-cols-2 lg:grid-cols-3 2xl:grid-cols-4 gap-6">
                    <?php while (have_posts()) : the_post();
                        get_template_part('template-parts/template-properties-card');
                    endwhile; ?>
                </div>

                <div class="mt-10 flex justify-center text-sm text-navy">
                    <?php
                    the_posts_pagination(
                        array(
                            'prev_text' => __('Previous', 'estatepartners'),
                            'next_text' => __('Next', 'estatepartners'),
                            'aria_label' => __('Search results pagination', 'estatepartners'),
                        )
                    );
                    ?>
                </div>
            <?php elseif (have_posts()) : ?>
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    <?php while (have_posts()) : the_post(); ?>
                        <article <?php post_class('overflow-hidden rounded-xl border border-[#B3814E40] bg-cream shadow-sm transition-shadow hover:shadow-md'); ?>>
                            <?php if (has_post_thumbnail()) : ?>
                                <a href="<?php the_permalink(); ?>" class="block overflow-hidden bg-navy">
                                    <?php the_post_thumbnail('large', array('class' => 'w-full object-cover')); ?>
                                </a>
                            <?php endif; ?>
                            <div class="p-5">
                                <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-gold-dark">
                                    <?php
                                    $post_type = get_post_type();
                                    $result_type = 'page' === $post_type ? __('Page', 'estatepartners') : ('project' === $post_type ? __('Project', 'estatepartners') : __('Article', 'estatepartners'));
                                    echo esc_html($result_type);
                                    ?>
                                </p>
                                <h2 class="font-prata text-xl leading-snug text-navy">
                                    <a href="<?php the_permalink(); ?>" class="hover:text-gold"><?php the_title(); ?></a>
                                </h2>
                                <div class="mt-3 text-sm leading-relaxed text-body">
                                    <?php the_excerpt(); ?>
                                </div>
                                <a href="<?php the_permalink(); ?>" class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-gold hover:text-navy">
                                    <?php esc_html_e('Read more', 'estatepartners'); ?>
                                    <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i>
                                </a>
                            </div>
                        </article>
                    <?php endwhile; ?>
                </div>

                <div class="mt-10 flex justify-center text-sm text-navy">
                    <?php
                    the_posts_pagination(
                        array(
                            'prev_text' => __('Previous', 'estatepartners'),
                            'next_text' => __('Next', 'estatepartners'),
                            'aria_label' => __('Search results pagination', 'estatepartners'),
                        )
                    );
                    ?>
                </div>
            <?php else : ?>
                <p class="rounded-xl border border-ink-line bg-cream px-5 py-8 text-center text-sm text-muted">
                    <?php esc_html_e('No results found. Try a different search term.', 'estatepartners'); ?>
                </p>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php get_footer(); ?>