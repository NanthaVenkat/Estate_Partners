<?php

/**
 * Template Name: Villas Landing Page
 * Villa project landing page: Infinium Central 16, Ramanathapuram.
 *
 * Name / location / price / phone are pulled from the project's ACF fields when filled.
 * Images go in /assets/images/villa/ (file names used below are placeholders).
 *
 * @package EstatePartners
 */

if (! defined('ABSPATH')) {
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
                <li><a href="#why" data-tab class="px-4 py-2 rounded-full border border-ink-line hover:border-gold">Why Infinium Altitude</a></li>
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

    <!-- ============ Video SECTION START ============ -->
    <section id="testimonial-videos" class="bg-brand-cream py-12 sm:py-16">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">

            <div class="text-center">
                <p class="text-gold font-semibold uppercase tracking-wide text-xs">Testimonial Videos</p>
                <h2 class="font-prata text-2xl sm:text-3xl lg:text-4xl text-[#302F5A] mt-2">Trusted By Families Across Coimbatore</h2>
            </div>

            <div class="swiper testimonials-video-swiper mt-8 sm:mt-10">
                <div class="swiper-wrapper">

                    <!-- Slide 1 -->
                    <div class="swiper-slide rounded-2xl overflow-hidden">
                        <iframe width="560" height="315" src="https://www.youtube.com/embed/Fdfytk0EofE?si=qzg9-KnIaoiFL231" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                    </div>

                    <!-- Slide 2 -->
                    <div class="swiper-slide rounded-2xl overflow-hidden">
                        <iframe width="560" height="315" src="https://www.youtube.com/embed/vrYe80LRfzY?si=u8U1sKWo26O3p61f" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                    </div>

                </div>
                <!-- Dots (static, sits under the slides) -->
                <div class="video-pagination mt-8 flex justify-center gap-2"></div>
            </div>

        </div>
    </section>

    <!-- Master Plan (ACF) -->
    <?php get_template_part('template-parts/property-landing/master-plan'); ?>

    <!-- ======================= Floor Plan ======================= -->
    <section id="about" class="py-16 sm:py-20  bg-[#FCF7F3] lg:py-24 scroll-mt-24">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-6xl">
            <h2 class="font-prata text-2xl sm:text-3xl text-[#302F5A] text-center uppercase">Floor Layout Plans</h2>

            <!-- LEVEL 1: villa pills -->
            <div role="tablist" data-tabs aria-label="Villa" class="mt-8 flex overflow-auto gap-3 sm:gap-5 overflow-x-auto py-2 [scrollbar-width:none]">
                <button type="button" role="tab" id="tab-villa-1" aria-controls="villa-1" aria-selected="true" class="shrink-0 rounded-full border border-gray-200 bg-white shadow-sm px-8 sm:px-10 py-2.5 text-sm font-medium text-[#302F5A] transition-colors aria-selected:bg-[#302F5A] aria-selected:text-white aria-selected:border-[#302F5A]">Villa 1</button>
                <button type="button" role="tab" id="tab-villa-2" aria-controls="villa-2" aria-selected="false" class="shrink-0 rounded-full border border-gray-200 bg-white shadow-sm px-8 sm:px-10 py-2.5 text-sm font-medium text-[#302F5A] transition-colors aria-selected:bg-[#302F5A] aria-selected:text-white aria-selected:border-[#302F5A]">Villa 2</button>
                <button type="button" role="tab" id="tab-villa-3" aria-controls="villa-3" aria-selected="false" class="shrink-0 rounded-full border border-gray-200 bg-white shadow-sm px-8 sm:px-10 py-2.5 text-sm font-medium text-[#302F5A] transition-colors aria-selected:bg-[#302F5A] aria-selected:text-white aria-selected:border-[#302F5A]">Villa 3</button>
                <button type="button" role="tab" id="tab-villa-4" aria-controls="villa-4" aria-selected="false" class="shrink-0 rounded-full border border-gray-200 bg-white shadow-sm px-8 sm:px-10 py-2.5 text-sm font-medium text-[#302F5A] transition-colors aria-selected:bg-[#302F5A] aria-selected:text-white aria-selected:border-[#302F5A]">Villa 4</button>
                <button type="button" role="tab" id="tab-villa-5" aria-controls="villa-5" aria-selected="false" class="shrink-0 rounded-full border border-gray-200 bg-white shadow-sm px-8 sm:px-10 py-2.5 text-sm font-medium text-[#302F5A] transition-colors aria-selected:bg-[#302F5A] aria-selected:text-white aria-selected:border-[#302F5A]">Villa 5</button>
                <button type="button" role="tab" id="tab-villa-6" aria-controls="villa-6" aria-selected="false" class="shrink-0 rounded-full border border-gray-200 bg-white shadow-sm px-8 sm:px-10 py-2.5 text-sm font-medium text-[#302F5A] transition-colors aria-selected:bg-[#302F5A] aria-selected:text-white aria-selected:border-[#302F5A]">Villa 6</button>
                <button type="button" role="tab" id="tab-villa-7" aria-controls="villa-7" aria-selected="false" class="shrink-0 rounded-full border border-gray-200 bg-white shadow-sm px-8 sm:px-10 py-2.5 text-sm font-medium text-[#302F5A] transition-colors aria-selected:bg-[#302F5A] aria-selected:text-white aria-selected:border-[#302F5A]">Villa 7</button>
                <button type="button" role="tab" id="tab-villa-9" aria-controls="villa-9" aria-selected="false" class="shrink-0 rounded-full border border-gray-200 bg-white shadow-sm px-8 sm:px-10 py-2.5 text-sm font-medium text-[#302F5A] transition-colors aria-selected:bg-[#302F5A] aria-selected:text-white aria-selected:border-[#302F5A]">Villa 9-19</button>
            </div>

            <div role="tabpanel" id="villa-1" aria-labelledby="tab-villa-1" hidden>
                <!-- LEVEL 2: sizes for Villa 1 -->
                <div role="tablist" data-tabs aria-label="Villa 1 sizes" class="mt-6 flex overflow-x-auto border-b border-gray-300 [scrollbar-width:none]">
                    <button type="button" role="tab" id="tab-villa-1-1" aria-controls="villa-1-1" aria-selected="true" class="flex-1 min-w-[10.625rem] px-3 py-3 text-xs text-[#444444] border-b-2 border-transparent -mb-px transition-colors aria-selected:border-gold aria-selected:text-[#302F5A] aria-selected:font-semibold">Villa 1</button>
                </div>

                <div role="tabpanel" id="villa-1-1" aria-labelledby="tab-villa-1-1" class="relative mt-5 bg-[#faf6f1] p-3 sm:p-6 rounded-sm">
                    <img src="http://estatepartners.in/wp-content/uploads/2026/11/infinium-central-16-9.jpeg" alt="Villa 1 floor plan, 2537 sq.ft" class="mx-auto w-full max-w-4xl h-auto" loading="lazy" />
                </div>
            </div>

            <div role="tabpanel" id="villa-2" aria-labelledby="tab-villa-2" hidden>
                <!-- LEVEL 2: sizes for Villa 2 -->
                <div role="tablist" data-tabs aria-label="Villa 2 sizes" class="mt-6 flex overflow-x-auto border-b border-gray-300 [scrollbar-width:none]">
                    <button type="button" role="tab" id="tab-villa-2-1" aria-controls="villa-2-1" aria-selected="true" class="flex-1 min-w-[10.625rem] px-3 py-3 text-xs text-[#444444] border-b-2 border-transparent -mb-px transition-colors aria-selected:border-gold aria-selected:text-[#302F5A] aria-selected:font-semibold">Villa 2</button>
                </div>

                <div role="tabpanel" id="villa-2-1" aria-labelledby="tab-villa-2-1" class="relative mt-5 bg-[#faf6f1] p-3 sm:p-6 rounded-sm">
                    <img src="http://estatepartners.in/wp-content/uploads/2026/11/infinium-central-16-8.jpeg" alt="Villa 2 floor plan, 2964 sq.ft" class="mx-auto w-full max-w-4xl h-auto" loading="lazy" />
                </div>
            </div>

            <div role="tabpanel" id="villa-3" aria-labelledby="tab-villa-3">
                <!-- LEVEL 2: sizes for Villa 3 -->
                <div role="tablist" data-tabs aria-label="Villa 3 sizes" class="mt-6 flex overflow-x-auto border-b border-gray-300 [scrollbar-width:none]">
                    <button type="button" role="tab" id="tab-villa-3-1" aria-controls="villa-3-1" aria-selected="true" class="flex-1 min-w-[10.625rem] px-3 py-3 text-xs text-[#444444] border-b-2 border-transparent -mb-px transition-colors aria-selected:border-gold aria-selected:text-[#302F5A] aria-selected:font-semibold">Villa 3</button>
                </div>

                <div role="tabpanel" id="villa-3-1" aria-labelledby="tab-villa-3-1" class="relative mt-5 bg-[#faf6f1] p-3 sm:p-6 rounded-sm">
                    <img src="http://estatepartners.in/wp-content/uploads/2026/11/infinium-central-16-7.jpeg" alt="Villa 3 floor plan, 2537 sq.ft" class="mx-auto w-full max-w-4xl h-auto" loading="lazy" />
                </div>
            </div>

            <div role="tabpanel" id="villa-4" aria-labelledby="tab-villa-4" hidden>
                <!-- LEVEL 2: sizes for Villa 4 -->
                <div role="tablist" data-tabs aria-label="Villa 4 sizes" class="mt-6 flex overflow-x-auto border-b border-gray-300 [scrollbar-width:none]">
                    <button type="button" role="tab" id="tab-villa-4-1" aria-controls="villa-4-1" aria-selected="true" class="flex-1 min-w-[10.625rem] px-3 py-3 text-xs text-[#444444] border-b-2 border-transparent -mb-px transition-colors aria-selected:border-gold aria-selected:text-[#302F5A] aria-selected:font-semibold">Villa 4</button>
                </div>

                <div role="tabpanel" id="villa-4-1" aria-labelledby="tab-villa-4-1" class="relative mt-5 bg-[#faf6f1] p-3 sm:p-6 rounded-sm">
                    <img src="http://estatepartners.in/wp-content/uploads/2026/11/infinium-central-16-6.jpeg" alt="Villa 4 floor plan, 3850 sq.ft" class="mx-auto w-full max-w-4xl h-auto" loading="lazy" />
                </div>
            </div>

            <div role="tabpanel" id="villa-5" aria-labelledby="tab-villa-5" hidden>
                <!-- LEVEL 2: sizes for Villa 5 -->
                <div role="tablist" data-tabs aria-label="Villa 5 sizes" class="mt-6 flex overflow-x-auto border-b border-gray-300 [scrollbar-width:none]">
                    <button type="button" role="tab" id="tab-villa-5-1" aria-controls="villa-5-1" aria-selected="true" class="flex-1 min-w-[10.625rem] px-3 py-3 text-xs text-[#444444] border-b-2 border-transparent -mb-px transition-colors aria-selected:border-gold aria-selected:text-[#302F5A] aria-selected:font-semibold">Villa 5</button>
                </div>

                <div role="tabpanel" id="villa-5-1" aria-labelledby="tab-villa-5-1" class="relative mt-5 bg-[#faf6f1] p-3 sm:p-6 rounded-sm">
                    <img src="http://estatepartners.in/wp-content/uploads/2026/11/infinium-central-16-5.jpeg" alt="Villa 5 floor plan, 3961 sq.ft" class="mx-auto w-full max-w-4xl h-auto" loading="lazy" />
                </div>
            </div>

            <div role="tabpanel" id="villa-6" aria-labelledby="tab-villa-6" hidden>
                <!-- LEVEL 2: sizes for Villa 5 -->
                <div role="tablist" data-tabs aria-label="Villa 5 sizes" class="mt-6 flex overflow-x-auto border-b border-gray-300 [scrollbar-width:none]">
                    <button type="button" role="tab" id="tab-villa-6-1" aria-controls="villa-6-1" aria-selected="true" class="flex-1 min-w-[10.625rem] px-3 py-3 text-xs text-[#444444] border-b-2 border-transparent -mb-px transition-colors aria-selected:border-gold aria-selected:text-[#302F5A] aria-selected:font-semibold">Villa 5</button>
                </div>

                <div role="tabpanel" id="villa-6-1" aria-labelledby="tab-villa-6-1" class="relative mt-5 bg-[#faf6f1] p-3 sm:p-6 rounded-sm">
                    <img src="hhttp://estatepartners.in/wp-content/uploads/2026/11/infinium-central-16-4.jpeg" alt="Villa 5 floor plan, 3961 sq.ft" class="mx-auto w-full max-w-4xl h-auto" loading="lazy" />
                </div>
            </div>

            <div role="tabpanel" id="villa-7" aria-labelledby="tab-villa-7" hidden>
                <!-- LEVEL 2: sizes for Villa 5 -->
                <div role="tablist" data-tabs aria-label="Villa 5 sizes" class="mt-6 flex overflow-x-auto border-b border-gray-300 [scrollbar-width:none]">
                    <button type="button" role="tab" id="tab-villa-7-1" aria-controls="villa-7-1" aria-selected="true" class="flex-1 min-w-[10.625rem] px-3 py-3 text-xs text-[#444444] border-b-2 border-transparent -mb-px transition-colors aria-selected:border-gold aria-selected:text-[#302F5A] aria-selected:font-semibold">Villa 5</button>
                </div>

                <div role="tabpanel" id="villa-7-1" aria-labelledby="tab-villa-7-1" class="relative mt-5 bg-[#faf6f1] p-3 sm:p-6 rounded-sm">
                    <img src="http://estatepartners.in/wp-content/uploads/2026/11/infinium-central-16-3.jpeg" alt="Villa 5 floor plan, 3961 sq.ft" class="mx-auto w-full max-w-4xl h-auto" loading="lazy" />
                </div>
            </div>

            <div role="tabpanel" id="villa-9" aria-labelledby="tab-villa-9" hidden>
                <!-- LEVEL 2: sizes for Villa 5 -->
                <div role="tablist" data-tabs aria-label="Villa 5 sizes" class="mt-6 flex overflow-x-auto border-b border-gray-300 [scrollbar-width:none]">
                    <button type="button" role="tab" id="tab-villa-9-1" aria-controls="villa-9-1" aria-selected="true" class="flex-1 min-w-[10.625rem] px-3 py-3 text-xs text-[#444444] border-b-2 border-transparent -mb-px transition-colors aria-selected:border-gold aria-selected:text-[#302F5A] aria-selected:font-semibold">Villa 5</button>
                </div>

                <div role="tabpanel" id="villa-9-1" aria-labelledby="tab-villa-9-1" class="relative mt-5 bg-[#faf6f1] p-3 sm:p-6 rounded-sm">
                    <img src="http://estatepartners.in/wp-content/uploads/2026/11/infinium-central-16-2.jpeg" alt="Villa 5 floor plan, 3961 sq.ft" class="mx-auto w-full max-w-4xl h-auto" loading="lazy" />
                </div>
            </div>
        </div>
    </section>
    <!-- ============ SECTION END ============ -->

    <!-- Villa Specifications (villas-specific accordion) -->
    <section class="py-16 sm:py-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-5xl">
            <div class="text-center">
                <p class="text-gold font-bold uppercase tracking-[0.18em] text-sm mb-3">Propertyss</p>
                <h2 class="font-prata text-3xl sm:text-4xl text-[#302F5A] mt-2 mb-6">Villa Specifications</h2>

                <!-- Main Outer Container -->
                <div class="w-full max-w-5xl mx-auto bg-white rounded-lg shadow-sm overflow-hidden border border-[#B3814E80]">

                    <!-- Header Bar (Accordion Trigger) -->
                    <button
                        id="accordionHeader"
                        type="button"
                        class="w-full bg-navyHeader bg-[#28284c] text-white py-3.5 px-6 flex items-center justify-between cursor-pointer transition-colors focus:outline-none"
                        aria-expanded="true"
                        aria-controls="specificationsBody">
                        <span class="w-4"></span> <!-- Spacer to balance layout -->
                        <span class="text-base sm:text-lg font-bold tracking-wide">Specifications</span>
                        <i id="chevronIcon" class="fa-solid fa-caret-down text-base chevron-icon"></i>
                    </button>

                    <!-- Collapsible Body Content -->
                    <div id="specificationsBody" class="accordion-content p-3 sm:p-4 bg-white">

                        <!-- Bordered Wrapper around Table Sections -->
                        <div class="border border-[#B3814E80] rounded-md overflow-hidden text-sm sm:text-base">

                            <!-- ================= SECTION 1: STRUCTURE ================= -->
                            <div class="bg-[#FCF7F3] py-2.5 px-4 text-center font-bold text-[#302F5A] tracking-wider text-xs sm:text-sm border-b border-[#B3814E80] uppercase">
                                STRUCTURE
                            </div>

                            <div class="divide-y divide-tableBorder border-b border-[#B3814E80]">
                                <!-- Row 1 -->
                                <div class="grid grid-cols-1 md:grid-cols-12 border-[#B3814E80]">
                                    <div class="md:col-span-4 p-2.5 sm:p-3 text-right font-bold text-[#302F5A] md:border-r border-[#B3814E80] flex items-center justify-end bg-white">
                                        Floors
                                    </div>
                                    <div class="md:col-span-8 p-2.5 sm:p-3 text-gray-700 bg-white flex items-center">
                                        Ground + 1st Floor (2nd Floor in Villa 6 & 7)
                                    </div>
                                </div>

                                <!-- Row 2 -->
                                <div class="grid grid-cols-1 md:grid-cols-12 border-[#B3814E80]">
                                    <div class="md:col-span-4 p-2.5 sm:p-3 text-right font-bold text-[#302F5A] md:border-r border-[#B3814E80] flex items-center justify-end bg-white">
                                        Structure system
                                    </div>
                                    <div class="md:col-span-8 p-2.5 sm:p-3 text-gray-700 bg-white flex items-center">
                                        RCC Framed Structure - Earthquake resistant (seismic compliant - Zone 3)
                                    </div>
                                </div>

                                <!-- Row 3 -->
                                <div class="grid grid-cols-1 md:grid-cols-12 border-[#B3814E80]">
                                    <div class="md:col-span-4 p-2.5 sm:p-3 text-right font-bold text-[#302F5A] md:border-r border-[#B3814E80] flex items-center justify-end bg-white">
                                        Masonry
                                    </div>
                                    <div class="md:col-span-8 p-2.5 sm:p-3 text-gray-700 bg-white flex items-center">
                                        200mm external walls & 100mm internal walls
                                    </div>
                                </div>

                                <!-- Row 4 -->
                                <div class="grid grid-cols-1 md:grid-cols-12 border-[#B3814E80]">
                                    <div class="md:col-span-4 p-2.5 sm:p-3 text-right font-bold text-[#302F5A] md:border-r border-[#B3814E80] flex items-center justify-end bg-white">
                                        Floor to Floor Height
                                    </div>
                                    <div class="md:col-span-8 p-2.5 sm:p-3 text-gray-700 bg-white flex items-center">
                                        3250 mm (incl. slab)
                                    </div>
                                </div>

                                <!-- Row 5 -->
                                <div class="grid grid-cols-1 md:grid-cols-12 border-[#B3814E80]">
                                    <div class="md:col-span-4 p-2.5 sm:p-3 text-right font-bold text-[#302F5A] md:border-r border-[#B3814E80] flex items-center justify-end bg-white">
                                        ATT
                                    </div>
                                    <div class="md:col-span-8 p-2.5 sm:p-3 text-gray-700 bg-white flex items-center">
                                        Anti-termite treatment will be provided
                                    </div>
                                </div>
                            </div>

                            <!-- ================= SECTION 2: FLOOR FINISHES ================= -->
                            <div class="bg-[#FCF7F3] py-2.5 px-4 text-center font-bold text-[#302F5A] tracking-wider text-xs sm:text-sm border-b border-[#B3814E80] uppercase">
                                FLOOR FINISHES
                            </div>

                            <div class="divide-y divide-tableBorder border-b border-[#B3814E80]">
                                <!-- Row 1 -->
                                <div class="grid grid-cols-1 md:grid-cols-12 border-[#B3814E80]">
                                    <div class="md:col-span-4 p-2.5 sm:p-3 text-right font-bold text-[#302F5A] md:border-r border-[#B3814E80] flex items-center justify-end bg-white">
                                        Living / Dining
                                    </div>
                                    <div class="md:col-span-8 p-2.5 sm:p-3 text-gray-700 bg-white flex items-center">
                                        Premium range 1800mm x 1200mm vitrified tiles
                                    </div>
                                </div>

                                <!-- Row 2 -->
                                <div class="grid grid-cols-1 md:grid-cols-12 border-[#B3814E80]">
                                    <div class="md:col-span-4 p-2.5 sm:p-3 text-right font-bold text-[#302F5A] md:border-r border-[#B3814E80] flex items-center justify-end bg-white">
                                        Bedrooms & Kitchen
                                    </div>
                                    <div class="md:col-span-8 p-2.5 sm:p-3 text-gray-700 bg-white flex items-center">
                                        Premium range 1200mm x 600mm vitrified tiles
                                    </div>
                                </div>

                                <!-- Row 3 -->
                                <div class="grid grid-cols-1 md:grid-cols-12 border-[#B3814E80]">
                                    <div class="md:col-span-4 p-2.5 sm:p-3 text-right font-bold text-[#302F5A] md:border-r border-[#B3814E80] flex items-center justify-end bg-white">
                                        Outdoor Deck Area
                                    </div>
                                    <div class="md:col-span-8 p-2.5 sm:p-3 text-gray-700 bg-white flex items-center">
                                        Wood finish deck tiles
                                    </div>
                                </div>

                                <!-- Row 4 -->
                                <div class="grid grid-cols-1 md:grid-cols-12 border-[#B3814E80]">
                                    <div class="md:col-span-4 p-2.5 sm:p-3 text-right font-bold text-[#302F5A] md:border-r border-[#B3814E80] flex items-center justify-end bg-white">
                                        Balconies, Toilets & Utility
                                    </div>
                                    <div class="md:col-span-8 p-2.5 sm:p-3 text-gray-700 bg-white flex items-center">
                                        Anti-skid tiles
                                    </div>
                                </div>

                                <!-- Row 5 -->
                                <div class="grid grid-cols-1 md:grid-cols-12 border-[#B3814E80]">
                                    <div class="md:col-span-4 p-2.5 sm:p-3 text-right font-bold text-[#302F5A] md:border-r border-[#B3814E80] flex items-center justify-end bg-white">
                                        Car Park
                                    </div>
                                    <div class="md:col-span-8 p-2.5 sm:p-3 text-gray-700 bg-white flex items-center">
                                        Durable parking tiles
                                    </div>
                                </div>

                                <!-- Row 6 -->
                                <div class="grid grid-cols-1 md:grid-cols-12 border-[#B3814E80]">
                                    <div class="md:col-span-4 p-2.5 sm:p-3 text-right font-bold text-[#302F5A] md:border-r border-[#B3814E80] flex items-center justify-end bg-white">
                                        Open Terrace
                                    </div>
                                    <div class="md:col-span-8 p-2.5 sm:p-3 text-gray-700 bg-white flex items-center">
                                        Weather resistant pressed clay tiles
                                    </div>
                                </div>
                            </div>

                            <!-- ================= SECTION 3: WALL & CEILING FINISHES ================= -->
                            <div class="bg-[#FCF7F3] py-2.5 px-4 text-center font-bold text-[#302F5A] tracking-wider text-xs sm:text-sm border-b border-[#B3814E80] uppercase">
                                WALL & CEILING FINISHES
                            </div>

                            <div class="divide-y divide-tableBorder">
                                <!-- Row 1 -->
                                <div class="grid grid-cols-1 md:grid-cols-12 border-[#B3814E80]">
                                    <div class="md:col-span-4 p-2.5 sm:p-3 text-right font-bold text-[#302F5A] md:border-r border-[#B3814E80] flex items-center justify-end bg-white">
                                        Internal Walls & Ceilings
                                    </div>
                                    <div class="md:col-span-8 p-2.5 sm:p-3 text-gray-700 bg-white flex items-center">
                                        2 coats of putty, 1 coat of primer & 2 coats of premium emulsion paint
                                    </div>
                                </div>

                                <!-- Row 2 -->
                                <div class="grid grid-cols-1 md:grid-cols-12 border-[#B3814E80]">
                                    <div class="md:col-span-4 p-2.5 sm:p-3 text-right font-bold text-[#302F5A] md:border-r border-[#B3814E80] flex items-center justify-end bg-white">
                                        Exterior & Elevation
                                    </div>
                                    <div class="md:col-span-8 p-2.5 sm:p-3 text-gray-700 bg-white flex items-center">
                                        Weather resistant texture finish
                                    </div>
                                </div>

                                <!-- Row 3 -->
                                <div class="grid grid-cols-1 md:grid-cols-12 border-[#B3814E80]">
                                    <div class="md:col-span-4 p-2.5 sm:p-3 text-right font-bold text-[#302F5A] md:border-r border-[#B3814E80] flex items-center justify-end bg-white">
                                        Bathrooms
                                    </div>
                                    <div class="md:col-span-8 p-2.5 sm:p-3 text-gray-700 bg-white flex items-center">
                                        Wall dado – upto 2100mm from FFLh
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center">
                <h2 class="font-prata text-3xl sm:text-4xl text-[#302F5A] mt-2 mb-6">Configuration</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm border border-ink-line rounded-xl overflow-hidden">
                        <thead class="bg-[#302F5A] text-white">
                            <tr>
                                <th class="px-4 py-3">BHK</th>
                                <th class="px-4 py-3">UNIT TYPE</th>
                                <th class="px-4 py-3">LAND AREA</th>
                                <th class="px-4 py-3">SUPER BUILT - UP AREA</th>
                                <th class="px-4 py-3">Price</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="border-t border-ink-line bg-brand-cream">
                                <td class="px-4 py-3">4 BHK</td>
                                <td class="px-4 py-3">Villa</td>
                                <td class="px-4 py-3">7.4 to 9.4 Cents</td>
                                <td class="px-4 py-3">3600 sq.ft to 4300 sq.ft</td>
                                <td class="px-4 py-3">Rs.1.5 Crs Onwards*</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <!-- Location Benefits (ACF) -->
    <?php get_template_part('template-parts/property-landing/location-benefits'); ?>

    <!-- Process / Buyers Journey (ACF) -->
    <?php get_template_part('template-parts/property-landing/buyer-journey'); ?>

    <!-- Villa Ownership vs Investment (ACF) -->
    <?php get_template_part('template-parts/property-landing/ownership-vs-investment'); ?>

    <!-- ======================= LAYOUT / FLOOR PLANS ======================= -->
    <!-- <section id="layout" class="py-16 sm:py-20 scroll-mt-28">
        ...
    </section> -->

    <!-- Need Guidance / Latest Villa Price (ACF) -->
    <?php get_template_part('template-parts/property-landing/buyer-guidance'); ?>

    <!-- Testimonials -->
    <?php get_template_part('template-parts/template-testimonials'); ?>

    <!-- Site Visit -->
    <section id="about" class="pt-16 sm:pt-20 lg:pt-24 scroll-mt-24">
        <div class="container relative mx-auto rounded-2xl overflow-hidden p-12 bg-cover bg-center"
            style="background-image: url('https://estatepartners.in/wp-content/uploads/2026/11/infinium-central-site-banner.jpg');">
            <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/40 to-transparent"></div>

            <div class="relative grid lg:grid-cols-2 gap-6 z-10">
                <div class="text-white">
                    <p class="font-bold uppercase tracking-[0.18em] text-sm mb-3">site visit</p>
                    <h2 class="font-prata text-3xl sm:text-4xl leading-tight">See It. Walk It. <br class="hidden sm:inline-block">Infinium Central 16</h2>
                </div>

                <div id="enquire" class="bg-white rounded-xl shadow-xl p-6 sm:p-8 scroll-mt-28 max-w-lg lg:ml-auto">
                    <p id="site-visit" class="font-bold text-gold uppercase tracking-[0.18em] text-sm mb-3 text-center">SCHEDULE A</p>
                    <h2 class="font-prata text-2xl text-[#302F5A] text-center">Free Site Visit to Infinium Altitude</h2>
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
                    <img src="https://estatepartners.in/wp-content/uploads/2026/10/apartment-page-13.png" alt="Property agreement signing with Estate Partners guidance" class="w-full min-h-[26.25rem] sm:min-h-[32.5rem]" loading="lazy" />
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

    <!-- Need Guidance / Ready to Find Your Villa -->
    <section id="about" class="py-16 sm:py-20 lg:py-24 scroll-mt-24">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">

            <div class="reveal relative h-full">
                <div class="reveal relative rounded-2xl overflow-hidden h-full min-h-[26.25rem] bg-cover bg-center" style="background-image: url('https://estatepartners.in/wp-content/uploads/2026/10/apartment-page-5.png');">
                    <!-- <img src="https://estatepartners.in/wp-content/uploads/2026/10/apartment-page-5.png" alt="Property agreement signing with Estate Partners guidance" class="w-full h-full min-h-[26.25rem] object-cover" loading="lazy" /> -->
                </div>
            </div>

            <div class="grid lg:grid-cols-3 bg-[#FCF7F3] p-6 sm:p-12 rounded-3xl border border-[#B3814E80] gap-6">
                <h2 class="text-gold font-prata text-xl lg:text-2xl font-semibold text-center col-span-2 md:col-span-3">Ready to Find Your Villa?</h2>
                <p class="max-w-4xl mx-auto text-[#444444] leading-relaxed col-span-3">Get the Latest Price, Availability & Project Details</p>

                <div class="col-span-3">
                    <?php echo do_shortcode('[wpforms id="41"]'); ?>
                </div>
                <div class="col-span-3 grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-2 2xl:grid-cols-3 gap-4 text-base">
                    <a href="#site-visit" class="p-2 xl:py-3 xl:px-4 border border-[#B3814E] rounded-md flex items-center gap-3">
                        <i class="fa-solid fa-phone text-xl xl:text-2xl text-[#302F5A] border p-3 rounded-full"></i>
                        Get Free Consultation
                    </a>
                    <a href="http://estatepartners.in/wp-content/uploads/2026/11/Infinium-Central-16-EP.pdf" class="p-2 xl:py-3 xl:px-4 border border-[#B3814E] rounded-md flex items-center gap-3">
                        <i class="fa-brands fa-whatsapp text-xl xl:text-2xl text-[#302F5A] border p-3 rounded-full"></i>
                        WhatsApp
                    </a>
                    <a href="https://wa.me/917092958830" class="p-2 xl:py-3 xl:px-4 border border-[#B3814E] rounded-md flex items-center gap-3">
                        <i class="fa-regular fa-calendar-check text-xl xl:text-2xl text-[#302F5A] border p-3 rounded-full"></i>
                        Book Site Visit
                    </a>
                </div>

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
                    <h2 class="font-prata text-3xl text-[#302F5A]">Infinium Realty</h2>
                </div>
                <p class="text-xs leading-relaxed">Infinium Realty focuses on developing premium residential properties in Coimbatore, with projects designed around location, planning, and long-term usability. Infinium Altitude reflects this approach, combining modern architecture with a comprehensive amenity offering across a well-connected Sathy Road location.</p>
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
                            'terms'    => 'villas',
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
                            <a href="#plots"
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
                            <a href="#apartments"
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
                            <a href="#villas"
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
                            <a href="#plots"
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
                            <a href="#apartments"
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
                            <a href="#villas"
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
                            <a href="#plots"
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
                            <a href="#apartments"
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
                            <a href="#villas"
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

</main>

<!-- Floating WhatsApp -->
<?php get_template_part('template-parts/property-landing/floating-whatsapp'); ?>

<!-- Page scripts (gallery swiper, tabs, FAQ toggle, accordion, etc.) -->
<?php get_template_part('template-parts/property-landing/scripts'); ?>

<?php get_footer(); ?>
