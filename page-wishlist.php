<?php

/**
 * Template Name: Favorite Projects (Wishlist)
 *
 * The visitor's shortlisted projects. Their IDs are kept in the browser, so
 * assets/js/project-lists.js fills the grid after the page loads.
 *
 * @package EstatePartners
 */

if (! defined('ABSPATH')) {
    exit;
}

ep_enqueue_project_lists();
get_header();

$suggested = get_posts(array('post_type' => 'project', 'post_status' => 'publish', 'numberposts' => 6));
?>

<main id="primary" class="site-main bg-white" data-wishlist>
    <section class="pb-16 pt-10 lg:pb-28 lg:pt-14">
        <div class="<?php echo esc_attr(EP_LIST_CONTAINER); ?>">
            <header>
                <h1 class="font-prata text-[1.75rem] leading-[1.4] sm:text-[2rem] text-navy">
                    <?php esc_html_e('Shortlisted Projects', 'estatepartners'); ?>
                    <span data-wishlist-count></span>
                </h1>
                <span class="mt-3.5 block h-[3px] w-[93px] bg-gold" aria-hidden="true"></span>
            </header>

            <p class="sr-only" data-list-status aria-live="polite"></p>
            <noscript>
                <p class="mt-10 text-body"><?php esc_html_e('Please turn on JavaScript to see your shortlisted projects.', 'estatepartners'); ?></p>
            </noscript>

            <p class="py-20 text-center text-body" data-wishlist-loading hidden>
                <i class="fa-solid fa-spinner fa-spin mr-2" aria-hidden="true"></i><?php esc_html_e('Loading your projects…', 'estatepartners'); ?>
            </p>

            <div class="py-20 text-center" data-wishlist-error hidden>
                <p class="text-body"><?php esc_html_e('We could not load your shortlisted projects. Please check your connection.', 'estatepartners'); ?></p>
                <button type="button" class="btn btn-navy mt-5" data-wishlist-retry><?php esc_html_e('Try again', 'estatepartners'); ?></button>
            </div>

            <!-- Filters + shortlisted cards -->
            <div class="mt-10 grid items-start gap-6 lg:mt-14 lg:grid-cols-[18rem_minmax(0,1fr)] xl:grid-cols-[minmax(0,455fr)_minmax(0,1223fr)] xl:gap-10" data-wishlist-results hidden>
                <?php get_template_part('template-parts/project-lists/filters', null, array('target' => '#wishlist-grid')); ?>
                <div>
                    <div id="wishlist-grid" class="grid gap-6 md:grid-cols-[repeat(2,minmax(0,25.125rem))] xl:gap-x-10 xl:gap-y-14"></div>
                    <p class="py-16 text-center text-body" data-filter-empty hidden><?php esc_html_e('No shortlisted projects match your filters. Try removing a filter.', 'estatepartners'); ?></p>
                </div>
            </div>

            <!-- Empty wishlist -->
            <div class="mt-10" data-wishlist-empty hidden>
                <div class="rounded-xl border border-gold/50 bg-cream px-6 py-12 text-center">
                    <i class="fa-regular fa-heart text-4xl text-gold" aria-hidden="true"></i>
                    <h2 class="mt-4 text-xl font-semibold text-navy"><?php esc_html_e('Your shortlist is empty', 'estatepartners'); ?></h2>
                    <p class="mt-2 text-body"><?php esc_html_e('Tap the heart on a project to save it here.', 'estatepartners'); ?></p>
                    <a href="<?php echo esc_url(home_url('/all-projects/')); ?>" class="btn btn-navy mt-6"><?php esc_html_e('Browse all projects', 'estatepartners'); ?></a>
                </div>

                <?php if ($suggested) : ?>
                    <h2 class="section-title mt-14 text-center"><?php esc_html_e('Projects You May Like', 'estatepartners'); ?></h2>
                    <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                        <?php foreach ($suggested as $project) {
                            get_template_part('template-parts/project-lists/project-card', null, array('id' => $project->ID));
                        } ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
</main>

<?php
get_footer();
