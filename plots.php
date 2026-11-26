<?php

/**
 * Template Name: Plots Page
 *
 * About Us page: hero + stats, who we are, vision/mission/objective, what sets us apart,
 * values, journey stats, projects carousel (Swiper), why choose us carousel (Swiper),
 * process carousel (Swiper), verification, FAQ and call-to-action strip.
 *
 * Applies automatically to a page with the slug "about", or choose "About"
 * in Page Attributes > Template.
 *
 * @package EstatePartners
 */

get_header();
?>

<section class="relative py-16 sm:py-20 lg:py-24 bg-[#FCF7F3] scroll-mt-24 bg-cover bg-center min-h-[490px] flex items-center
" style="background-image: url(http://localhost/estate_partners/wp-content/uploads/2026/11/app_projects_banner-scaled.jpg);">
    <!-- overlay -->
    <div class="absolute inset-0 bg-linear-to-r from-black/80 via-black/40 to-transparent"></div>
    <div class="container mx-auto relative px-4 sm:px-6 lg:px-8 space-y-10">
        <div class="lg:max-w-xl text-white">
            <h2 class="hero-title font-prata leading-snug">Residential Plots</h2>
            <p class="text-white text-2xl lg:text-3xl mb-4">Premium Residential Plots to Build Your 
Dream Home</p>
        </div>
</section>

<section id="status" class="py-16 sm:py-20 lg:py-24 bg-white scroll-mt-24">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 space-y-10 grid lg:grid-cols-[220px_1fr] xl:grid-cols-[350px_1fr] gap-6">
        <!-- <div class="border border-[#B3814E80] rounded-xl p-4 h-full">
            <h4 class="text-lg font-semibold text-[#404042] mb-6">Filters</h4>
            <p class="text-[#404042] px-4 py-2 rounded-sm bg-[#FCF7F3] mb-4">No.of Bedrooms</p>
            <div class="project-tab-wrr flex flex-wrap gap-3 reveal" role="tablist" aria-label="Project category">
                <button type="button" class="project-tab active border border-white/30 rounded-full px-8 py-2 text-sm font-semibold tracking-wider" data-target="panel-all" role="tab" aria-selected="true">All Projects</button>
                <button type="button" class="project-tab border border-gold/30 bg-white rounded-full px-8 py-2 text-sm font-semibold tracking-wider" data-target="apartment" role="tab" aria-selected="false">Apartments</button>
                <button type="button" class="project-tab border border-gold/30 bg-white rounded-full px-8 py-2 text-sm font-semibold tracking-wider" data-target="villas" role="tab" aria-selected="false">Villas</button>
                <button type="button" class="project-tab border border-gold/30 bg-white rounded-full px-8 py-2 text-sm font-semibold tracking-wider" data-target="plots" role="tab" aria-selected="false">Plots</button>
            </div>

            <p class="text-[#404042] px-4 py-2 rounded-sm bg-[#FCF7F3] mb-4">Location</p>
            <div class="project-tab-wrr flex flex-wrap gap-3 reveal" role="tablist" aria-label="Project category">
                <button type="button" class="project-tab active border border-white/30 rounded-full px-8 py-2 text-sm font-semibold tracking-wider" data-target="kalapatti" role="tab" aria-selected="true">Kalapatti</button>
                <button type="button" class="project-tab border border-gold/30 bg-white rounded-full px-8 py-2 text-sm font-semibold tracking-wider" data-target="saravanampatti" role="tab" aria-selected="false">Saravanampatti</button>
                <button type="button" class="project-tab border border-gold/30 bg-white rounded-full px-8 py-2 text-sm font-semibold tracking-wider" data-target="ganapathy" role="tab" aria-selected="false">Ganapathy</button>
                <button type="button" class="project-tab border border-gold/30 bg-white rounded-full px-8 py-2 text-sm font-semibold tracking-wider" data-target="vadavalli" role="tab" aria-selected="false">Vadavalli</button>
            </div>
        </div> -->
        <?php
        get_template_part('template-parts/project-filters', null, array(
            'target'     => '#project-list',
            'show_cents' => true,
        ));
        ?>

        <div id="project-list" class="project-pannel-wrr grid sm:grid-cols-2 2xl:grid-cols-3 gap-6">
            <!-- Project post type -->
            <?php
            $properties = new WP_Query(array(
                'post_type'      => 'project',
                'posts_per_page' => -1,
                'tax_query'      => array(
                    array(
                        'taxonomy' => 'property_type',
                        'field'    => 'slug',
                        'terms'    => array('plot', 'plots'),
                    ),
                ),
            ));

            if ($properties->have_posts()):
                while ($properties->have_posts()): $properties->the_post();
                    get_template_part('template-parts/template-properties-card');
                endwhile;
                wp_reset_postdata();
            else:
                echo '<p class="col-span-full text-center text-gray-500 py-10">No plots projects found.</p>';
            endif;
            ?>
        </div>
    </div>
</section>

<?php
get_footer();
