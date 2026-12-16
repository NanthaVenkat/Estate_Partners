<?php

/**
 * Template Name: Villas Landing Page ACF
 * Villa project landing page built from ACF.
 *
 * Every shared section is a reusable template-parts/property-landing/ component. ACF
 * sections render nothing until their fields are filled in. The site visit, NRI,
 * contact, developer and nearby-projects sections are still villa-specific markup
 * (same as page-villas.php), like the plots ACF template.
 *
 * @package EstatePartners
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

// Accordion CSS used by the Specifications section.
get_template_part('template-parts/property-landing/styles');
?>

<main>

    <!-- Hero & Feature Strip (ACF) -->
    <?php get_template_part('template-parts/property-landing/hero'); ?>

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

    <!-- Video Testimonials (ACF) -->
    <?php get_template_part('template-parts/property-landing/video-testimonials'); ?>

    <!-- Master Plan (ACF) -->
    <?php get_template_part('template-parts/property-landing/master-plan'); ?>

    <!-- Floor Plans: villa > plans (ACF) -->
    <?php get_template_part('template-parts/property-landing/floor-plans-acf'); ?>

    <!-- Villa Specifications accordion (ACF) -->
    <?php get_template_part('template-parts/property-landing/specifications-acf'); ?>

    <!-- Configuration / price table (ACF) -->
    <?php get_template_part('template-parts/property-landing/pricing-table'); ?>

    <!-- Location Benefits (ACF) -->
    <?php get_template_part('template-parts/property-landing/location-benefits'); ?>

    <!-- Process / Buyers Journey (ACF) -->
    <?php get_template_part('template-parts/property-landing/buyer-journey'); ?>

    <!-- Villa Ownership vs Investment (ACF) -->
    <?php get_template_part('template-parts/property-landing/ownership-vs-investment'); ?>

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
                    <p id="site-visit" class="font-bold text-gold-dark uppercase tracking-[0.18em] text-sm mb-3 text-center">SCHEDULE A</p>
                    <h2 class="font-prata text-2xl text-navy text-center">Free Site Visit to Infinium Altitude</h2>
                    <?php echo do_shortcode('[wpforms id="300"]'); ?>
                    <p class="flex items-center gap-6 p-4 rounded-xl border border-[#B3814E80] bg-cream text-[#404042]"><i class="fa-solid fa-taxi text-gold text-3xl"></i> Free cab assistance available — subject to availability.</p>
                </div>
            </div>

        </div>
    </section>

    <!-- About / NRI Assistance -->
    <section id="about" class="py-16 sm:py-20 lg:py-24 scroll-mt-24">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">

            <div class="reveal sm:text-lg text-body">
                <p class="section-eyebrow mb-3">assistance</p>
                <h2 class="section-title">NRI Assistance</h2>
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

            <div class="grid lg:grid-cols-3 bg-cream p-6 sm:p-12 rounded-3xl border border-[#B3814E80] gap-6">
                <h2 class="text-gold font-prata text-xl lg:text-2xl font-semibold text-center col-span-2 md:col-span-3">Ready to Find Your Villa?</h2>
                <p class="max-w-4xl mx-auto text-body leading-relaxed col-span-3">Get the Latest Price, Availability & Project Details</p>

                <div class="col-span-3">
                    <?php echo do_shortcode('[wpforms id="41"]'); ?>
                </div>
                <div class="col-span-3 grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-2 2xl:grid-cols-3 gap-4 text-base">
                    <a href="#site-visit" class="p-2 xl:py-3 xl:px-4 border border-[#B3814E] rounded-md flex items-center gap-3">
                        <i class="fa-solid fa-phone text-xl xl:text-2xl text-navy border p-3 rounded-full"></i>
                        Get Free Consultation
                    </a>
                    <a href="http://estatepartners.in/wp-content/uploads/2026/11/Infinium-Central-16-EP.pdf" class="p-2 xl:py-3 xl:px-4 border border-[#B3814E] rounded-md flex items-center gap-3">
                        <i class="fa-brands fa-whatsapp text-xl xl:text-2xl text-navy border p-3 rounded-full"></i>
                        WhatsApp
                    </a>
                    <a href="https://wa.me/917092958830" class="p-2 xl:py-3 xl:px-4 border border-[#B3814E] rounded-md flex items-center gap-3">
                        <i class="fa-regular fa-calendar-check text-xl xl:text-2xl text-navy border p-3 rounded-full"></i>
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
                    <p class="section-eyebrow mb-3">Developer</p>
                    <h2 class="font-prata text-3xl text-navy">Infinium Realty</h2>
                </div>
                <p class="text-xs leading-relaxed">Infinium Realty focuses on developing premium residential properties in Coimbatore, with projects designed around location, planning, and long-term usability. Infinium Altitude reflects this approach, combining modern architecture with a comprehensive amenity offering across a well-connected Sathy Road location.</p>
            </div>

            <div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-12 lg:gap-18 mt-12">
                <h2 class="font-semibold text-center sm:col-span-2 xl:col-span-3 text-3xl text-navy">OTHER PROJECTS</h2>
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
    <?php get_template_part('template-parts/section-similar-projects', null, array('type' => 'villas')); ?>

    <!-- Nearby Projects -->
    <section id="nearby-projects" class="bg-navy py-12 sm:py-16">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">

            <div class="text-center text-white">
                <p class="text-xs font-bold uppercase tracking-wide">For you</p>
                <h2 class="font-prata text-3xl sm:text-4xl mt-2">Nearby Projects</h2>
            </div>

            <div class="mt-8 sm:mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">

                <!-- Card: Ganapathy -->
                <article class="rounded-lg bg-cream border border-gray-200 overflow-hidden">
                    <header class="flex items-center gap-4 px-5 py-5 border-b border-gold/20">
                        <span
                            class="w-11 h-11 shrink-0 rounded-full bg-white inline-flex items-center justify-center text-gold"><i
                                class="fa-solid fa-location-dot"></i></span>
                        <h3 class="text-lg font-semibold text-gold-dark">Ganapathy, Coimbatore</h3>
                    </header>
                    <ul class="m-4 sm:m-5 rounded-lg bg-white border border-gold/30 divide-y divide-gray-200">
                        <li>
                            <a href="#plots"
                                class="group flex items-center justify-between gap-4 px-4 py-3 hover:bg-cream transition-colors">
                                <span>
                                    <span class="block text-base font-semibold text-gold">15 New Plots</span>
                                    <span class="block text-sm text-[#131313] mt-0.5">in Ganapathy, Coimbatore</span>
                                </span>
                                <span
                                    class="w-6 h-6 shrink-0 rounded-full bg-navy text-white text-xs inline-flex items-center justify-center group-hover:bg-gold transition-colors"><i
                                        class="fa-solid fa-arrow-right"></i></span>
                            </a>
                        </li>
                        <li>
                            <a href="#apartments"
                                class="group flex items-center justify-between gap-4 px-4 py-3 hover:bg-cream transition-colors">
                                <span>
                                    <span class="block text-base font-semibold text-gold">2 Apartments for Sale</span>
                                    <span class="block text-sm text-[#131313] mt-0.5">in Ganapathy, Coimbatore</span>
                                </span>
                                <span
                                    class="w-6 h-6 shrink-0 rounded-full bg-navy text-white text-xs inline-flex items-center justify-center group-hover:bg-gold transition-colors"><i
                                        class="fa-solid fa-arrow-right"></i></span>
                            </a>
                        </li>
                        <li>
                            <a href="#villas"
                                class="group flex items-center justify-between gap-4 px-4 py-3 hover:bg-cream transition-colors">
                                <span>
                                    <span class="block text-base font-semibold text-gold">2 Villas for Sale</span>
                                    <span class="block text-sm text-[#131313] mt-0.5">in Ganapathy, Coimbatore</span>
                                </span>
                                <span
                                    class="w-6 h-6 shrink-0 rounded-full bg-navy text-white text-xs inline-flex items-center justify-center group-hover:bg-gold transition-colors"><i
                                        class="fa-solid fa-arrow-right"></i></span>
                            </a>
                        </li>
                    </ul>
                </article>

                <!-- Card: Vadavalli -->
                <article class="rounded-lg bg-cream border border-gray-200 overflow-hidden">
                    <header class="flex items-center gap-4 px-5 py-5 border-b border-gold/20">
                        <span
                            class="w-11 h-11 shrink-0 rounded-full bg-white inline-flex items-center justify-center text-gold"><i
                                class="fa-solid fa-location-dot"></i></span>
                        <h3 class="text-lg font-semibold text-gold-dark">Vadavalli, Coimbatore</h3>
                    </header>
                    <ul class="m-4 sm:m-5 rounded-lg bg-white border border-gold/30 divide-y divide-gray-200">
                        <li>
                            <a href="#plots"
                                class="group flex items-center justify-between gap-4 px-4 py-3 hover:bg-cream transition-colors">
                                <span>
                                    <span class="block text-base font-semibold text-gold">15 New Plots</span>
                                    <span class="block text-sm text-[#131313] mt-0.5">in Vadavalli, Coimbatore</span>
                                </span>
                                <span
                                    class="w-6 h-6 shrink-0 rounded-full bg-navy text-white text-xs inline-flex items-center justify-center group-hover:bg-gold transition-colors"><i
                                        class="fa-solid fa-arrow-right"></i></span>
                            </a>
                        </li>
                        <li>
                            <a href="#apartments"
                                class="group flex items-center justify-between gap-4 px-4 py-3 hover:bg-cream transition-colors">
                                <span>
                                    <span class="block text-base font-semibold text-gold">2 Apartments for Sale</span>
                                    <span class="block text-sm text-[#131313] mt-0.5">in Vadavalli, Coimbatore</span>
                                </span>
                                <span
                                    class="w-6 h-6 shrink-0 rounded-full bg-navy text-white text-xs inline-flex items-center justify-center group-hover:bg-gold transition-colors"><i
                                        class="fa-solid fa-arrow-right"></i></span>
                            </a>
                        </li>
                        <li>
                            <a href="#villas"
                                class="group flex items-center justify-between gap-4 px-4 py-3 hover:bg-cream transition-colors">
                                <span>
                                    <span class="block text-base font-semibold text-gold">2 Villas for Sale</span>
                                    <span class="block text-sm text-[#131313] mt-0.5">in Vadavalli, Coimbatore</span>
                                </span>
                                <span
                                    class="w-6 h-6 shrink-0 rounded-full bg-navy text-white text-xs inline-flex items-center justify-center group-hover:bg-gold transition-colors"><i
                                        class="fa-solid fa-arrow-right"></i></span>
                            </a>
                        </li>
                    </ul>
                </article>

                <!-- Card: Thudiyalur -->
                <article class="rounded-lg bg-cream border border-gray-200 overflow-hidden">
                    <header class="flex items-center gap-4 px-5 py-5 border-b border-gold/20">
                        <span
                            class="w-11 h-11 shrink-0 rounded-full bg-white inline-flex items-center justify-center text-gold"><i
                                class="fa-solid fa-location-dot"></i></span>
                        <h3 class="text-lg font-semibold text-gold-dark">Thudiyalur, Coimbatore</h3>
                    </header>
                    <ul class="m-4 sm:m-5 rounded-lg bg-white border border-gold/30 divide-y divide-gray-200">
                        <li>
                            <a href="#plots"
                                class="group flex items-center justify-between gap-4 px-4 py-3 hover:bg-cream transition-colors">
                                <span>
                                    <span class="block text-base font-semibold text-gold">15 New Plots</span>
                                    <span class="block text-sm text-[#131313] mt-0.5">in Thudiyalur, Coimbatore</span>
                                </span>
                                <span
                                    class="w-6 h-6 shrink-0 rounded-full bg-navy text-white text-xs inline-flex items-center justify-center group-hover:bg-gold transition-colors"><i
                                        class="fa-solid fa-arrow-right"></i></span>
                            </a>
                        </li>
                        <li>
                            <a href="#apartments"
                                class="group flex items-center justify-between gap-4 px-4 py-3 hover:bg-cream transition-colors">
                                <span>
                                    <span class="block text-base font-semibold text-gold">2 Apartments for Sale</span>
                                    <span class="block text-sm text-[#131313] mt-0.5">in Thudiyalur, Coimbatore</span>
                                </span>
                                <span
                                    class="w-6 h-6 shrink-0 rounded-full bg-navy text-white text-xs inline-flex items-center justify-center group-hover:bg-gold transition-colors"><i
                                        class="fa-solid fa-arrow-right"></i></span>
                            </a>
                        </li>
                        <li>
                            <a href="#villas"
                                class="group flex items-center justify-between gap-4 px-4 py-3 hover:bg-cream transition-colors">
                                <span>
                                    <span class="block text-base font-semibold text-gold">2 Villas for Sale</span>
                                    <span class="block text-sm text-[#131313] mt-0.5">in Thudiyalur, Coimbatore</span>
                                </span>
                                <span
                                    class="w-6 h-6 shrink-0 rounded-full bg-navy text-white text-xs inline-flex items-center justify-center group-hover:bg-gold transition-colors"><i
                                        class="fa-solid fa-arrow-right"></i></span>
                            </a>
                        </li>
                    </ul>
                </article>

            </div>
        </div>
    </section>

    <!-- FAQ (ACF) -->
    <?php get_template_part('template-parts/property-landing/faq'); ?>

</main>

<!-- Page scripts (gallery swiper, tabs, FAQ toggle, accordion, etc.) -->
<?php get_template_part('template-parts/property-landing/scripts'); ?>

<?php get_footer(); ?>
