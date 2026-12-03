<?php

/**
 * Template Name: Plots Landing Page
 * Apartment project landing page: Aara Enclave, Ganapathy.
 *
 * Name / location / price / phone are pulled from the project's ACF fields when filled.
 * Images go in /assets/images/apartment/ (file names used below are placeholders).
 *
 * @package EstatePartners
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
/* Shared class strings (same typography/spacing as the About section on the home page). */
$td   = 'vnktheme-textdomain';
$container = 'container mx-auto px-4 sm:px-6 lg:px-8';
$section   = 'py-16 sm:py-20 lg:py-24';
$h2        = 'font-prata text-[#302F5A] text-3xl sm:text-4xl leading-tight';
$address = 'Villankurichi Rd, B.R. Puram Industrial Estate, Coimbatore, Tamil Nadu 641014';

?>
<style>
    /* Smooth accordion animation transitions */
    .accordion-content {
        transition: max-height 0.35s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.25s ease-in-out;
        max-height: 125rem;
        opacity: 1;
        overflow: hidden;
    }

    .accordion-content.collapsed {
        max-height: 0;
        opacity: 0;
    }

    .chevron-icon {
        transition: transform 0.3s ease;
    }

    .chevron-icon.rotated {
        transform: rotate(180deg);
    }
</style>

<main>

    <!-- Hero & Feature Strip (ACF) -->
    <?php get_template_part('template-parts/property-landing/hero'); ?>

    <!-- Sticky tabs -->
    <!-- <nav class="sticky top-0 z-40 bg-white border-b border-ink-line shadow-sm">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 overflow-x-auto">
            <ul class="flex gap-2 py-3 text-sm font-medium whitespace-nowrap">
                <li><a href="#overview" data-tab class="px-4 py-2 rounded-full border border-gold bg-gold text-white hover:border-gold">Project Overview</a></li>
                <li><a href="#why" data-tab class="px-4 py-2 rounded-full border border-ink-line hover:border-gold">Why Aara enclave</a></li>
                <li><a href="#layout" data-tab class="px-4 py-2 rounded-full border border-ink-line hover:border-gold">Layout</a></li>
                <li><a href="#amenities" data-tab class="px-4 py-2 rounded-full border border-ink-line hover:border-gold">Amenities</a></li>
                <li><a href="#gallery" data-tab class="px-4 py-2 rounded-full border border-ink-line hover:border-gold">Gallery</a></li>
                <li><a href="#invest" data-tab class="px-4 py-2 rounded-full border border-ink-line hover:border-gold">Why Invest in Ganapathy?</a></li>
            </ul>
        </div>
    </nav> -->

    <!-- Overview (ACF) -->
    <?php get_template_part('template-parts/property-landing/overview'); ?>

    <!-- About (ACF) -->
    <?php get_template_part('template-parts/property-landing/about'); ?>

    <!-- Why Invest / Investment Location (ACF) -->
    <?php get_template_part('template-parts/property-landing/investment-location'); ?>

    <!-- Location Advantage (ACF) -->
    <?php get_template_part('template-parts/property-landing/location-advantage'); ?>

    <!-- Need Guidance / Who Is It For (ACF) -->
    <?php get_template_part('template-parts/property-landing/project-guidance'); ?>

    <!-- Why Choose (ACF) -->
    <?php get_template_part('template-parts/property-landing/why-choose'); ?>

    <!-- Amenities (ACF) -->
    <?php get_template_part('template-parts/property-landing/amenities'); ?>

    <!-- Gallery (ACF) -->
    <?php get_template_part('template-parts/property-landing/gallery'); ?>

    <!-- Master Plan (ACF) -->
    <?php get_template_part('template-parts/property-landing/master-plan'); ?>

    <!-- Price tables (plots-specific) -->
    <section class="py-16 sm:py-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-5xl mt-10 grid gap-8">

                <div class="text-center">
                    <h2 class="font-prata text-3xl sm:text-4xl text-[#302F5A] mt-2 mb-6">Pricing</h2>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm border border-ink-line rounded-xl overflow-hidden">
                            <thead class="bg-[#302F5A] text-white">
                                <tr>
                                    <th class="px-4 py-3">PHASE</th>
                                    <th class="px-4 py-3">CENT</th>
                                    <th class="px-4 py-3">PRICE</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="border-t border-ink-line bg-brand-cream">
                                    <td class="px-4 py-3">Phase - 1</td>
                                    <td class="px-4 py-3">1 Cent</td>
                                    <td class="px-4 py-3">Rs.26L Onwards*</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Location Benefits (ACF) -->
    <?php get_template_part('template-parts/property-landing/location-benefits'); ?>

    <!-- Process / Buyers Process (ACF) -->
    <?php get_template_part('template-parts/property-landing/buyer-journey'); ?>

    <!-- Home vs Investment (ACF) -->
    <?php get_template_part('template-parts/property-landing/ownership-vs-investment'); ?>

    <!-- ======================= LAYOUT / FLOOR PLANS ======================= -->
    <!-- <section id="layout" class="py-16 sm:py-20 scroll-mt-28">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <p class="text-gold font-semibold uppercase tracking-wide text-sm">Floor Plans</p>
                <h2 class="font-prata text-3xl sm:text-4xl text-[#302F5A] mt-2">Choose Your Layout</h2>
            </div>

            Tower tabs
            <div class="mt-8 flex flex-wrap justify-center gap-3">
                <button type="button" class="fp-type px-5 py-2 rounded-full text-sm font-medium bg-gold text-white" data-fp-type="executive">Executive Tower</button>
                <button type="button" class="fp-type px-5 py-2 rounded-full text-sm font-medium bg-white text-[#302F5A] border border-ink-line" data-fp-type="signature">Signature Tower</button>
            </div>

            Executive Tower
            <div class="fp-panel mt-10" data-fp-panel="executive">
                <div class="flex flex-wrap gap-3 mb-6">
                    <button type="button" class="fp-plan px-4 py-2 rounded-md text-sm font-medium bg-gold text-white" data-fp-plan="<?php echo esc_url($apartment_img_url . 'plan-1.jpg'); ?>">2 BHK – 2537 sq.ft</button>
                    <button type="button" class="fp-plan px-4 py-2 rounded-md text-sm font-medium bg-white text-[#302F5A] border border-ink-line" data-fp-plan="<?php echo esc_url($apartment_img_url . 'plan-2.jpg'); ?>">3 BHK – 3764 sq.ft</button>
                    <button type="button" class="fp-plan px-4 py-2 rounded-md text-sm font-medium bg-white text-[#302F5A] border border-ink-line" data-fp-plan="<?php echo esc_url($apartment_img_url . 'plan-3.jpg'); ?>">3 BHK – 2964 sq.ft</button>
                </div>
                <img src="<?php echo esc_url($apartment_img_url . 'plan-1.jpg'); ?>" alt="Floor plan" class="fp-image w-full max-w-3xl mx-auto rounded-2xl border border-ink-line" />
            </div>

            Signature Tower
            <div class="fp-panel mt-10 hidden" data-fp-panel="signature">
                <div class="flex flex-wrap gap-3 mb-6">
                    <button type="button" class="fp-plan px-4 py-2 rounded-md text-sm font-medium bg-gold text-white" data-fp-plan="<?php echo esc_url($apartment_img_url . 'plan-4.jpg'); ?>">3.5 BHK – 3850 sq.ft</button>
                    <button type="button" class="fp-plan px-4 py-2 rounded-md text-sm font-medium bg-white text-[#302F5A] border border-ink-line" data-fp-plan="<?php echo esc_url($apartment_img_url . 'plan-5.jpg'); ?>">4 BHK – 3961 sq.ft</button>
                </div>
                <img src="<?php echo esc_url($apartment_img_url . 'plan-4.jpg'); ?>" alt="Floor plan" class="fp-image w-full max-w-3xl mx-auto rounded-2xl border border-ink-line" />
            </div>
        </div>
    </section> -->

    <!-- Need Guidance / Latest Plot Price (ACF) -->
    <?php get_template_part('template-parts/property-landing/buyer-guidance'); ?>

    <!-- Testimonials -->
    <?php get_template_part('template-parts/template-testimonials'); ?>

    <!-- Site Visit -->
    <section id="about" class="pt-16 sm:pt-20 lg:pt-24 scroll-mt-24">
        <div class="container relative mx-auto rounded-2xl overflow-hidden p-12 bg-cover bg-center"
            style="background-image: url('https://estatepartners.in/wp-content/uploads/2026/11/aaraspace.png');">
            <!-- <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/40 to-transparent"></div> -->

            <div class="relative grid lg:grid-cols-2 gap-6 z-10">
                <div class="text-gold">
                    <p class="font-bold uppercase tracking-[0.18em] text-sm mb-3">site visit</p>
                    <h2 class="font-prata text-3xl sm:text-4xl leading-tight"><span class="text-[#302F5A]">See It. Walk It. </span><br class="hidden sm:inline-block">Imagine Your Home.</h2>
                </div>

                <div id="enquire" class="bg-white rounded-xl shadow-xl p-6 sm:p-8 scroll-mt-28 max-w-lg lg:ml-auto">
                    <p id="site-visit" class="font-bold text-gold uppercase tracking-[0.18em] text-sm mb-3 text-center">SCHEDULE A</p>
                    <h2 class="font-prata text-2xl text-[#302F5A] text-center">Free Site Visit to Aara Enclave</h2>
                    <?php echo do_shortcode('[wpforms id="300"]'); ?>
                    <p class="flex items-center gap-6 p-4 rounded-xl border border-[#B3814E80] bg-[#FCF7F3] text-[#404042]"><i class="fa-solid fa-taxi text-gold text-3xl"></i> Free cab assistance available — subject to availability.</p>
                </div>
            </div>

        </div>
    </section>

    <!-- About / NRI Assistance -->
    <section id="about" class="py-16 sm:py-20 lg:py-24 scroll-mt-24">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">

            <div class="reveal sm:text-lg text-[#444444]">
                <p class="text-gold font-bold uppercase tracking-[0.18em] text-sm mb-3">assistance</p>
                <h2 class="font-prata text-[#302F5A] text-3xl sm:text-4xl leading-tight">NRI Assistance</h2>
                <p class="mt-5 leading-relaxed">For NRIs looking to invest back home, Adissia offers a seamless and structured land buying experience. From remote assistance to verified legal documentation and guided processes, every detail is handled with care.</p>
                <p class="mt-4 leading-relaxed">This ensures your investment in Coimbatore is secure, transparent,
                    and easy to manage, no matter where you are.</p>
                <button
                    type="button"
                    class="js-open-enquiry-modal mt-8 inline-flex items-center gap-2 bg-gold hover:bg-gold text-white font-semibold px-7 py-3.5 rounded-lg transition-colors">
                    <span>Explore More </span>
                    <i class="fa-solid fa-arrow-right text-sm"></i>
                </button>
            </div>

            <div class="reveal relative">
                <div class="rounded-2xl overflow-hidden">
                    <img src="https://estatepartners.in/wp-content/uploads/2026/11/aara-enclave-5.png" alt="Property agreement signing with Estate Partners guidance" class="w-full min-h-[26.25rem] sm:min-h-[32.5rem]" loading="lazy" />
                </div>
                <!-- <div class="absolute -bottom-6 left-5 sm:left-8 bg-ink text-white rounded-2xl px-6 py-5 shadow-xl flex items-center gap-4">
                    <span class="w-12 h-12 rounded-full bg-gold inline-flex items-center justify-center text-xl shrink-0"><i class="fa-solid fa-headset"></i></span>
                    <span>
                        <span class="block font-prata text-2xl leading-none">24/7</span>
                        <span class="block text-xs text-white/70 mt-1 tracking-wide">Buyer support, always</span>
                    </span>
                </div> -->
            </div>
        </div>
    </section>

    <!-- Developer -->
    <section class="bg-brand-cream py-16 sm:py-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-[auto_1fr_1.3fr] gap-6 items-center pb-8 border-b border-ink-line">
                <span class="w-20 h-20 rounded-full bg-white shadow inline-flex items-center justify-center overflow-hidden">
                    <img src="https://estatepartners.in/wp-content/uploads/2026/11/Aara_Enclave_Logo.png" alt="Aara enclave" class="w-14" loading="lazy" />
                </span>
                <div>
                    <p class="text-gold font-semibold uppercase text-xs tracking-wide mb-3">Developer</p>
                    <h2 class="font-prata text-3xl text-[#302F5A]">Aara Enclave</h2>
                </div>
                <p class="text-sm leading-relaxed">Aara enclave focuses on developing residential and commercial properties in Coimbatore, with projects designed around location, planning and long-term usability.</p>
            </div>

            <div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-12 lg:gap-18 mt-12">
                <h2 class="font-semibold text-center sm:col-span-2 xl:col-span-3 text-3xl text-[#302F5A]">OTHER PROJECTS</h2>
                <?php
                $properties = new WP_Query(array(
                    'post_type' => 'project',
                    'posts_per_page' => 3,
                    'tax_query'      => array(
                        array(
                            'taxonomy' => 'property_type',
                            'field'    => 'slug',
                            'terms'    => 'plots',
                        ),
                    ),
                ));

                if ($properties->have_posts()) :
                    while ($properties->have_posts()) : $properties->the_post();
                        get_template_part('template-parts/template-properties-card');
                    endwhile;
                    wp_reset_postdata();
                endif;
                ?>
            </div>
        </div>
    </section>

    <!-- Similar Projects -->
    <?php get_template_part('template-parts/section-similar-projects', null, array('type' => 'plots', 'developer' => 'aara-space')); ?>

    <!-- Nearby Projects -->
    <section id="nearby-projects" class="bg-[#302F5A] py-12 sm:py-16">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">

            <div class="text-center text-white">
                <p class="text-xs font-bold uppercase tracking-wide">For you</p>
                <h2 class="font-prata text-3xl sm:text-4xl mt-2">Nearby Projects</h2>
            </div>

            <div class="mt-8 sm:mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">

                <!-- Card: Ganapathy -->
                <article class="rounded-lg bg-[#fbf6f1] border border-gray-200 overflow-hidden">
                    <header class="flex items-center gap-4 px-5 py-5 border-b border-gold/20">
                        <span
                            class="w-11 h-11 shrink-0 rounded-full bg-white inline-flex items-center justify-center text-gold"><i
                                class="fa-solid fa-location-dot"></i></span>
                        <h3 class="text-lg font-semibold text-gold">Ganapathy, Coimbatore</h3>
                    </header>
                    <ul class="m-4 sm:m-5 rounded-lg bg-white border border-gold/30 divide-y divide-gray-200">
                        <li>
                            <a href="javascript:void(0)"
                                class="group flex items-center justify-between gap-4 px-4 py-3 hover:bg-[#fbf6f1] transition-colors">
                                <span>
                                    <span class="block text-base font-semibold text-gold">15 New Plots</span>
                                    <span class="block text-sm text-[#131313] mt-0.5">in Ganapathy, Coimbatore</span>
                                </span>
                                <span
                                    class="w-6 h-6 shrink-0 rounded-full bg-[#302F5A] text-white text-[0.625rem] inline-flex items-center justify-center group-hover:bg-gold transition-colors"><i
                                        class="fa-solid fa-arrow-right"></i></span>
                            </a>
                        </li>
                        <li>
                            <a href="javascript:void(0)"
                                class="group flex items-center justify-between gap-4 px-4 py-3 hover:bg-[#fbf6f1] transition-colors">
                                <span>
                                    <span class="block text-base font-semibold text-gold">2 Apartments for Sale</span>
                                    <span class="block text-sm text-[#131313] mt-0.5">in Ganapathy, Coimbatore</span>
                                </span>
                                <span
                                    class="w-6 h-6 shrink-0 rounded-full bg-[#302F5A] text-white text-[0.625rem] inline-flex items-center justify-center group-hover:bg-gold transition-colors"><i
                                        class="fa-solid fa-arrow-right"></i></span>
                            </a>
                        </li>
                        <li>
                            <a href="javascript:void(0)"
                                class="group flex items-center justify-between gap-4 px-4 py-3 hover:bg-[#fbf6f1] transition-colors">
                                <span>
                                    <span class="block text-base font-semibold text-gold">2 Villas for Sale</span>
                                    <span class="block text-sm text-[#131313] mt-0.5">in Ganapathy, Coimbatore</span>
                                </span>
                                <span
                                    class="w-6 h-6 shrink-0 rounded-full bg-[#302F5A] text-white text-[0.625rem] inline-flex items-center justify-center group-hover:bg-gold transition-colors"><i
                                        class="fa-solid fa-arrow-right"></i></span>
                            </a>
                        </li>
                    </ul>
                </article>

                <!-- Card: Vadavalli -->
                <article class="rounded-lg bg-[#fbf6f1] border border-gray-200 overflow-hidden">
                    <header class="flex items-center gap-4 px-5 py-5 border-b border-gold/20">
                        <span
                            class="w-11 h-11 shrink-0 rounded-full bg-white inline-flex items-center justify-center text-gold"><i
                                class="fa-solid fa-location-dot"></i></span>
                        <h3 class="text-lg font-semibold text-gold">Vadavalli, Coimbatore</h3>
                    </header>
                    <ul class="m-4 sm:m-5 rounded-lg bg-white border border-gold/30 divide-y divide-gray-200">
                        <li>
                            <a href="javascript:void(0)"
                                class="group flex items-center justify-between gap-4 px-4 py-3 hover:bg-[#fbf6f1] transition-colors">
                                <span>
                                    <span class="block text-base font-semibold text-gold">15 New Plots</span>
                                    <span class="block text-sm text-[#131313] mt-0.5">in Vadavalli, Coimbatore</span>
                                </span>
                                <span
                                    class="w-6 h-6 shrink-0 rounded-full bg-[#302F5A] text-white text-[0.625rem] inline-flex items-center justify-center group-hover:bg-gold transition-colors"><i
                                        class="fa-solid fa-arrow-right"></i></span>
                            </a>
                        </li>
                        <li>
                            <a href="javascript:void(0)"
                                class="group flex items-center justify-between gap-4 px-4 py-3 hover:bg-[#fbf6f1] transition-colors">
                                <span>
                                    <span class="block text-base font-semibold text-gold">2 Apartments for Sale</span>
                                    <span class="block text-sm text-[#131313] mt-0.5">in Vadavalli, Coimbatore</span>
                                </span>
                                <span
                                    class="w-6 h-6 shrink-0 rounded-full bg-[#302F5A] text-white text-[0.625rem] inline-flex items-center justify-center group-hover:bg-gold transition-colors"><i
                                        class="fa-solid fa-arrow-right"></i></span>
                            </a>
                        </li>
                        <li>
                            <a href="javascript:void(0)"
                                class="group flex items-center justify-between gap-4 px-4 py-3 hover:bg-[#fbf6f1] transition-colors">
                                <span>
                                    <span class="block text-base font-semibold text-gold">2 Villas for Sale</span>
                                    <span class="block text-sm text-[#131313] mt-0.5">in Vadavalli, Coimbatore</span>
                                </span>
                                <span
                                    class="w-6 h-6 shrink-0 rounded-full bg-[#302F5A] text-white text-[0.625rem] inline-flex items-center justify-center group-hover:bg-gold transition-colors"><i
                                        class="fa-solid fa-arrow-right"></i></span>
                            </a>
                        </li>
                    </ul>
                </article>

                <!-- Card: Thudiyalur -->
                <article class="rounded-lg bg-[#fbf6f1] border border-gray-200 overflow-hidden">
                    <header class="flex items-center gap-4 px-5 py-5 border-b border-gold/20">
                        <span
                            class="w-11 h-11 shrink-0 rounded-full bg-white inline-flex items-center justify-center text-gold"><i
                                class="fa-solid fa-location-dot"></i></span>
                        <h3 class="text-lg font-semibold text-gold">Thudiyalur, Coimbatore</h3>
                    </header>
                    <ul class="m-4 sm:m-5 rounded-lg bg-white border border-gold/30 divide-y divide-gray-200">
                        <li>
                            <a href="javascript:void(0)"
                                class="group flex items-center justify-between gap-4 px-4 py-3 hover:bg-[#fbf6f1] transition-colors">
                                <span>
                                    <span class="block text-base font-semibold text-gold">15 New Plots</span>
                                    <span class="block text-sm text-[#131313] mt-0.5">in Thudiyalur, Coimbatore</span>
                                </span>
                                <span
                                    class="w-6 h-6 shrink-0 rounded-full bg-[#302F5A] text-white text-[0.625rem] inline-flex items-center justify-center group-hover:bg-gold transition-colors"><i
                                        class="fa-solid fa-arrow-right"></i></span>
                            </a>
                        </li>
                        <li>
                            <a href="javascript:void(0)"
                                class="group flex items-center justify-between gap-4 px-4 py-3 hover:bg-[#fbf6f1] transition-colors">
                                <span>
                                    <span class="block text-base font-semibold text-gold">2 Apartments for Sale</span>
                                    <span class="block text-sm text-[#131313] mt-0.5">in Thudiyalur, Coimbatore</span>
                                </span>
                                <span
                                    class="w-6 h-6 shrink-0 rounded-full bg-[#302F5A] text-white text-[0.625rem] inline-flex items-center justify-center group-hover:bg-gold transition-colors"><i
                                        class="fa-solid fa-arrow-right"></i></span>
                            </a>
                        </li>
                        <li>
                            <a href="javascript:void(0)"
                                class="group flex items-center justify-between gap-4 px-4 py-3 hover:bg-[#fbf6f1] transition-colors">
                                <span>
                                    <span class="block text-base font-semibold text-gold">2 Villas for Sale</span>
                                    <span class="block text-sm text-[#131313] mt-0.5">in Thudiyalur, Coimbatore</span>
                                </span>
                                <span
                                    class="w-6 h-6 shrink-0 rounded-full bg-[#302F5A] text-white text-[0.625rem] inline-flex items-center justify-center group-hover:bg-gold transition-colors"><i
                                        class="fa-solid fa-arrow-right"></i></span>
                            </a>
                        </li>
                    </ul>
                </article>

            </div>
        </div>
    </section>

    <!-- Calculator -->
    <?php get_template_part('template-parts/calculators'); ?>

    <!-- Supported By -->
    <section id="about" class="pb-16 sm:pb-20 lg:pb-24 scroll-mt-24">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 ">

            <div class="reveal text-center mb-6 sm:text-lg text-[#444444]">
                <p class="text-gold font-bold uppercase tracking-[0.18em] text-sm mb-3">finanace</p>
                <h2 class="font-prata text-[#302F5A] text-3xl sm:text-4xl leading-tight">Supported By</h2>
            </div>

            <div class="flex flex-wrap justify-center gap-6">
                <img src="https://estatepartners.in/wp-content/uploads/2026/10/apartment-page-4-scaled.png" alt="" class="h-16 mx-auto">
                <img src="https://estatepartners.in/wp-content/uploads/2026/10/apartment-page-9.png  " alt="" class="h-16 mx-auto">
                <img src="https://estatepartners.in/wp-content/uploads/2026/10/apartment-page-12.png" alt="" class="h-16 mx-auto">
            </div>

        </div>
    </section>

    <!-- FAQ -->
    <section class="bg-brand-cream py-16 sm:py-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-3xl">
            <h2 class="font-prata text-3xl sm:text-4xl text-[#302F5A] text-center">FAQs</h2>
            <div class="mt-8 divide-y divide-gold/30 border-b border-gold/30">
                <details class="py-4" open>
                    <summary class="cursor-pointer list-none flex items-center justify-between gap-4 text-sm sm:text-base font-medium text-[#222]">
                        <span>1. Where can I find land for sale in Kalapatti, Coimbatore?</span>
                        <span class="text-gold shrink-0"><i class="fa-solid fa-plus faq-plus"></i><i class="fa-solid fa-minus faq-minus hidden"></i></span>
                    </summary>
                    <p class="mt-3 text-sm pl-5">If you're looking for land for sale in Kalapatti, Coimbatore, Aara Enclave is a premium residential layout located behind NGP College, just 10 minutes from Coimbatore International Airport. Spread across 5.27 acres with 56 well-planned plots, it is one of the trusted destinations for buyers seeking plots in Kalapatti with excellent connectivity and future growth potential.</p>
                </details>
                <details class="py-4">
                    <summary class="cursor-pointer list-none flex items-center justify-between gap-4 text-sm sm:text-base font-medium text-[#222]">
                        <span>2. Is Aara Enclave DTCP and RERA approved?</span>
                        <span class="text-gold shrink-0"><i class="fa-solid fa-plus faq-plus"></i><i class="fa-solid fa-minus faq-minus hidden"></i></span>
                    </summary>
                    <p class="mt-3 text-sm pl-5">Yes. Aara Enclave is a DTCP and RERA-approved residential project offering DTCP approved plots in Kalapatti, Coimbatore. The development spans 5.27 acres and features 100% Vaastu-compliant plots with clear legal titles, making it a secure choice for homebuyers and investors.</p>
                </details>
                <details class="py-4">
                    <summary class="cursor-pointer list-none flex items-center justify-between gap-4 text-sm sm:text-base font-medium text-[#222]">
                        <span>3. What amenities are available at Aara Enclave?</span>
                        <span class="text-gold shrink-0"><i class="fa-solid fa-plus faq-plus"></i><i class="fa-solid fa-minus faq-minus hidden"></i></span>
                    </summary>
                    <p class="mt-3 text-sm pl-5">Aara Enclave offers premium amenities, including solar street lights, corporation water, underground drainage, a compound wall, 24×7 security, CCTV surveillance, grand arch entrances, 33-ft black-top roads, underground electrical cabling, avenue plantation, a children's playground, and a turf area. These features make it one of the preferred gated community plots in Coimbatore for families and investors.</p>
                </details>
                <details class="py-4">
                    <summary class="cursor-pointer list-none flex items-center justify-between gap-4 text-sm sm:text-base font-medium text-[#222]">
                        <span>4. Is Aara Enclave close to IT parks in Coimbatore?</span>
                        <span class="text-gold shrink-0"><i class="fa-solid fa-plus faq-plus"></i><i class="fa-solid fa-minus faq-minus hidden"></i></span>
                    </summary>
                    <p class="mt-3 text-sm pl-5">Yes. Aara Enclave enjoys excellent connectivity to major IT hubs. Global Tech Park is just 3 km away, while TIDEL Park and KCT Tech Park are 5.2 km away. SVB Tech Park is 4.8 km away, and ELCOT IT Park is only 5.6 km from the project, making these plots in Kalapatti an ideal choice for IT professionals.</p>
                </details>
                <details class="py-4">
                    <summary class="cursor-pointer list-none flex items-center justify-between gap-4 text-sm sm:text-base font-medium text-[#222]">
                        <span>5. How far is Aara Enclave from Coimbatore International Airport?</span>
                        <span class="text-gold shrink-0"><i class="fa-solid fa-plus faq-plus"></i><i class="fa-solid fa-minus faq-minus hidden"></i></span>
                    </summary>
                    <p class="mt-3 text-sm pl-5">Aara Enclave is located just 5.5 km from Coimbatore International Airport, Sitra, which is approximately a 10-minute drive. This prime location makes it one of the most convenient options for land for sale in Kalapatti, Coimbatore.</p>
                </details>
                <details class="py-4">
                    <summary class="cursor-pointer list-none flex items-center justify-between gap-4 text-sm sm:text-base font-medium text-[#222]">
                        <span>6. Is Kalapatti a good area to buy residential land in Coimbatore?</span>
                        <span class="text-gold shrink-0"><i class="fa-solid fa-plus faq-plus"></i><i class="fa-solid fa-minus faq-minus hidden"></i></span>
                    </summary>
                    <p class="mt-3 text-sm pl-5">Yes. Kalapatti is one of Coimbatore's fastest-growing residential and investment destinations. Its proximity to IT parks, educational institutions like NGP College, hospitals, and Coimbatore International Airport has increased demand for land for sale in Kalapatti, Coimbatore. Buyers looking for plots in Kalapatti benefit from strong appreciation potential and excellent infrastructure.</p>
                </details>
                <details class="py-4">
                    <summary class="cursor-pointer list-none flex items-center justify-between gap-4 text-sm sm:text-base font-medium text-[#222]">
                        <span>7. What are the best DTCP approved plots in Kalapatti, Coimbatore?</span>
                        <span class="text-gold shrink-0"><i class="fa-solid fa-plus faq-plus"></i><i class="fa-solid fa-minus faq-minus hidden"></i></span>
                    </summary>
                    <p class="mt-3 text-sm pl-5">Aara Enclave is one of the leading DTCP approved plots in Kalapatti, Coimbatore. The project is also RERA-approved and offers clear legal titles, a thoughtfully planned 5.27-acre layout, 33-ft roads, 24×7 security, premium infrastructure, and excellent connectivity to Coimbatore Airport and major IT corridors. It is also recognized as one of the best gated community plots in Coimbatore.</p>
                </details>
                <details class="py-4">
                    <summary class="cursor-pointer list-none flex items-center justify-between gap-4 text-sm sm:text-base font-medium text-[#222]">
                        <span>8. Can NRIs buy land at Aara Enclave?</span>
                        <span class="text-gold shrink-0"><i class="fa-solid fa-plus faq-plus"></i><i class="fa-solid fa-minus faq-minus hidden"></i></span>
                    </summary>
                    <p class="mt-3 text-sm pl-5">Yes. NRIs can confidently invest in land for sale in Kalapatti, Coimbatore at Aara Enclave. Our team provides complete documentation assistance, power of attorney guidance, and remote transaction support, making the buying process smooth and hassle-free.</p>
                </details>
                <details class="py-4">
                    <summary class="cursor-pointer list-none flex items-center justify-between gap-4 text-sm sm:text-base font-medium text-[#222]">
                        <span>9. Is a bank loan available for plots at Aara Enclave?</span>
                        <span class="text-gold shrink-0"><i class="fa-solid fa-plus faq-plus"></i><i class="fa-solid fa-minus faq-minus hidden"></i></span>
                    </summary>
                    <p class="mt-3 text-sm pl-5">Yes. Since Aara Enclave offers DTCP approved plots in Kalapatti, Coimbatore with clear legal documentation, leading banks and financial institutions can provide plot loans, subject to the buyer's eligibility and the lender's approval.</p>
                </details>
            </div>
        </div>
    </section>

</main>

<!-- Floating WhatsApp -->
<a href="https://wa.me/917092958830" aria-label="Chat on WhatsApp" class="fixed bottom-5 right-5 z-50 w-14 h-14 rounded-full bg-green-500 text-white text-3xl inline-flex items-center justify-center shadow-lg">
    <i class="fa-brands fa-whatsapp"></i>
</a>

<!-- Floating WhatsApp -->
<?php get_template_part('template-parts/property-landing/floating-whatsapp'); ?>

<!-- Page scripts (gallery swiper, tabs, FAQ toggle, accordion, etc.) -->
<?php get_template_part('template-parts/property-landing/scripts'); ?>

<?php get_footer(); ?>
