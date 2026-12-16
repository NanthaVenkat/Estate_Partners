<?php

/**
 * Template Name: Home
 *
 * Contact page: hero, contact card + form, map and call-to-action strip.
 * Applies automatically to a page with the slug "contact", or choose
 * "Contact" in Page Attributes > Template.
 *
 * @package EstatePartners
 */
get_header();
$img_uri = get_template_directory_uri() . '/assets/images';
?>

<main id="home">
    <!-- ======================= HERO ======================= -->
    <section class="relative" aria-label="Hero">
        <div class="swiper hero-swiper h-[78vh] min-h-[33.75rem] max-h-[53.75rem]">
            <div class="swiper-wrapper">

                <!-- Slide 1 -->
                <div class="swiper-slide relative">
                    <img src="https://estatepartners.in/wp-content/uploads/2026/10/2_home_i_2.png" alt="Premium villa exterior in Coimbatore" class="absolute inset-0 w-full h-full object-cover" />
                    <div class="hero-overlay absolute inset-0"></div>
                    <div class="container relative h-full mx-auto px-4 sm:px-6 lg:px-8 flex items-center">
                        <div class="lg:max-w-[85%] xl:max-w-6xl text-white">
                            <p class="text-white/90 font-semibold text-base sm:text-lg mb-4">Find the Right Property in Coimbatore</p>
                            <h1 class="hero-title font-prata leading-snug text-balance">Explore verified residential projects across Coimbatore - from premium apartments and villas to residential plots.</h1>
                        </div>
                    </div>
                </div>

            </div>
            <div class="swiper-pagination !bottom-24 sm:!bottom-28"></div>
            <div class="swiper-button-prev !left-4 hidden md:flex"></div>
            <div class="swiper-button-next !right-4 hidden md:flex"></div>
        </div>

        <!-- ======================= FIND (select to find) ======================= -->
        <div id="find" class="relative z-10 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 -mt-16 sm:-mt-20">
            <div class="bg-white rounded-2xl shadow-[0_20px_60px_rgba(0,0,0,0.15)] border border-ink-line p-5 sm:p-7">
                <p class="font-prata text-xl text-navy sm:text-2xl mb-1">Find a Property That Fits Your Lifestyle</p>
                <p class="text-sm text-ink-muted mb-5">Search across locations, types and budgets.</p>
                <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                    <input type="hidden" name="s" value="" />
                    <input type="hidden" name="post_type" value="project" />
                    <label class="block">
                        <span class="text-xs font-semibold uppercase tracking-wider text-ink-muted">Location</span>
                        <select name="location" class="mt-1 w-full border border-ink-line rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-gold/60 focus:border-gold">
                            <option value="">All Coimbatore</option>
                            <option value="Kalapatti">Kalapatti</option>
                            <option value="Saravanampatti">Saravanampatti</option>
                            <option value="Vadavalli">Vadavalli</option>
                            <option value="Thudiyalur">Thudiyalur</option>
                            <option value="Peelamedu">Peelamedu</option>
                            <option value="Ganapathy">Ganapathy</option>
                            <option value="Sulur">Sulur</option>
                        </select>
                    </label>
                    <label class="block">
                        <span class="text-xs font-semibold uppercase tracking-wider text-ink-muted">Property Type</span>
                        <select name="property_type" class="mt-1 w-full border border-ink-line rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-gold/60 focus:border-gold">
                            <option value="apartment">Apartments</option>
                            <option value="villas">Villas</option>
                            <option value="plots">Residential Plots</option>
                        </select>
                    </label>
                    <label class="block">
                        <span class="text-xs font-semibold uppercase tracking-wider text-ink-muted">Configuration</span>
                        <select name="bhk" class="mt-1 w-full border border-ink-line rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-gold/60 focus:border-gold">
                            <option value="">Any</option>
                            <option value="1,2,3">1, 2 &amp; 3 BHK</option>
                            <option value="2,3,3.5,4">2, 3, 3.5 &amp; 4 BHK</option>
                            <option value="3,4">3 &amp; 4 BHK</option>
                            <option value="4,5">4 &amp; 5 BHK</option>
                            <option value="plots">Plots</option>
                        </select>
                    </label>
                    <label class="block">
                        <span class="text-xs font-semibold uppercase tracking-wider text-ink-muted">Status</span>
                        <select name="project_status" class="mt-1 w-full border border-ink-line rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-gold/60 focus:border-gold">
                            <option value="">Ongoing + Upcoming</option>
                            <option value="ongoing">Ongoing Projects</option>
                            <option value="upcoming">Upcoming Projects</option>
                        </select>
                    </label>
                    <div class="flex items-end">
                        <button type="submit" class="w-full inline-flex items-center justify-center gap-2 bg-navy hover:bg-gold text-white font-semibold px-6 py-3 rounded-lg transition-colors cursor-pointer">
                            <i class="fa-solid fa-magnifying-glass text-sm"></i> Search
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- ======================= ABOUT ======================= -->
    <section id="about" class="py-16 sm:py-20 lg:py-24 scroll-mt-24">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">
            <div class="reveal relative order-2 lg:order-1">
                <div class="rounded-2xl overflow-hidden shadow-xl">
                    <img src="https://estatepartners.in/wp-content/uploads/2026/10/4_image_259.png" alt="Property agreement signing with Estate Partners guidance" class="w-full h-[26.25rem] sm:h-[32.5rem] object-cover" loading="lazy" />
                </div>
                <!-- <div class="absolute -bottom-6 left-5 sm:left-8 bg-ink text-white rounded-2xl px-6 py-5 shadow-xl flex items-center gap-4">
                    <span class="w-12 h-12 rounded-full bg-gold inline-flex items-center justify-center text-xl shrink-0"><i class="fa-solid fa-headset"></i></span>
                    <span>
                        <span class="block font-prata text-2xl leading-none">24/7</span>
                        <span class="block text-xs text-white/70 mt-1 tracking-wide">Buyer support, always</span>
                    </span>
                </div> -->
            </div>

            <div class="reveal order-1 lg:order-2 sm:text-lg text-body">
                <p class="section-eyebrow mb-3">About Us</p>
                <h2 class="section-title">Your Trusted Real Estate Partner
                    in Coimbatore</h2>
                <p class="mt-5 leading-relaxed">Estate Partners helps you discover, compare and choose residential properties across Coimbatore with greater clarity and confidence.</p>
                <p class="mt-4 leading-relaxed">From emerging neighbourhoods to established residential destinations, we bring together apartments, villas and residential plots in one platform — with detailed project information, location insights, pricing guidance and buyer-focused support. </p>
                <p class="mt-4 leading-relaxed">Our goal is simple: make property buying in Coimbatore easier, more transparent and better informed.</p>
                <!-- <ul class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm font-medium">
                    <li class="flex items-center gap-3 bg-brand-cream border border-ink-line rounded-xl px-4 py-3"><i class="fa-solid fa-circle-check text-gold"></i> Detailed project info</li>
                    <li class="flex items-center gap-3 bg-brand-cream border border-ink-line rounded-xl px-4 py-3"><i class="fa-solid fa-circle-check text-gold"></i> Location insights</li>
                    <li class="flex items-center gap-3 bg-brand-cream border border-ink-line rounded-xl px-4 py-3"><i class="fa-solid fa-circle-check text-gold"></i> Pricing guidance</li>
                    <li class="flex items-center gap-3 bg-brand-cream border border-ink-line rounded-xl px-4 py-3"><i class="fa-solid fa-circle-check text-gold"></i> Buyer-focused support</li>
                </ul> -->
                <a href="https://estatepartners.in/about-us/" class="mt-5 inline-flex items-center justify-center px-6 w-max sm:px-10 py-2 gap-2 bg-gold-dark rounded-lg text-white text-center w-full font-semibold transition-colors">
                    <span>Know More About Estate Partners</span>
                    <i class="fa-solid fa-arrow-right text-sm"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- ======================= GUIDANCE / ENQUIRE ======================= -->
    <section id="enquire" class="py-16 sm:py-20 lg:py-24 bg-cream scroll-mt-24">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <p class="section-eyebrow mb-3">Why choose</p>
            <h2 class="section-title">Why Choose Estate Partners?</h2>

            <div class=" grid grid-cols-1 lg:grid-cols-[60%_40%] gap-8 items-stretch">
                <div class="reveal relative">
                    <div class="grid sm:grid-cols-2 rounded-2xl overflow-hidden bg-white mt-6">
                        <div class="space-y-4 p-5 order-1">
                            <img src="https://estatepartners.in/wp-content/uploads/2026/10/LocalExpertise.svg" alt="Local Expertise" class="w-16 h-16">
                            <h4 class="font-semibold text-navy text-lg">Local Expertise</h4>
                            <p class="text-muted">Focused on the Coimbatore market, with insights into neighbourhoods, connectivity, development and property opportunities.</p>
                        </div>

                        <div class="space-y-4 p-5 text-white bg-gold-dark order-2">
                            <img src="https://estatepartners.in/wp-content/uploads/2026/10/CuratedProjects.svg" alt="Curated Projects" class="w-16 h-16">
                            <h4 class="font-semibold text-lg">Curated Projects</h4>
                            <p>We list a selected set of verified projects, not every listing in the city, so every option you see has been checked first.</p>
                        </div>

                        <div class="space-y-4 p-5 text-white bg-gold-dark order-4 sm:order-3">
                            <img src="https://estatepartners.in/wp-content/uploads/2026/10/ClearProjectInformation.svg" alt="Clear Project Information" class="w-16 h-16">
                            <h4 class="font-semibold text-lg">Clear Project Information</h4>
                            <p class="">Get important details about location, configurations, pricing, amenities, approvals and project status in one place.</p>
                        </div>

                        <div class="space-y-4 p-5 order-3 sm:order-4">
                            <img src="https://estatepartners.in/wp-content/uploads/2026/10/CompareBeforeYouDecide.svg" alt="Compare Before You Decide" class="w-16 h-16">
                            <h4 class="font-semibold text-navy text-lg">Compare Before You Decide</h4>
                            <p class="text-muted">Shortlist and compare projects based on your budget, requirements, location and investment goals.</p>
                        </div>

                        <div class="space-y-4 p-5 order-5">
                            <img src="https://estatepartners.in/wp-content/uploads/2026/10/PersonalisedGuidance.svg" alt="Personalised Guidance" class="w-16 h-16">
                            <h4 class="font-semibold text-navy text-lg">Personalised Guidance</h4>
                            <p class="text-muted">Not sure what to buy? Our property advisors can help you identify options that match your needs.</p>
                        </div>

                        <div class="space-y-4 p-5 text-white bg-gold-dark order-6">
                            <img src="https://estatepartners.in/wp-content/uploads/2026/10/EndtoEndSupport.svg" alt="End-to-End Support" class="w-16 h-16">
                            <h4 class="font-semibold text-lg">End-to-End Support</h4>
                            <p class="">From your first enquiry and site visit to booking and the next steps, our team stays available to assist you.</p>
                        </div>
                    </div>
                </div>

                <div class="p-6 sm:p-8 rounded-2xl bg-white border border-[#B3814E50] h-max my-auto lg:top-20 lg:mt-24">
                    <div class="mb-6 text-center">
                        <h3 class="font-prata text-2xl sm:text-3xl leading-snug text-navy">Register For Exclusive Offers</h3>
                        <p class="mt-2 text-sm text-body">Our property expert will get in touch with you</p>
                    </div>

                    <div class="reveal bg-cream border border-[#B3814E50] rounded-2xl px-6 p-4 text-center">
                        <?php echo do_shortcode('[wpforms id="41"]'); ?>
                        <p class="text-body text-sm text-center">By submitting, you agree to our Privacy Policy.</p>

                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ======================= PROPERTY TYPES ======================= -->
    <section id="types" class="py-16 sm:py-20 lg:py-24 bg-white scroll-mt-24">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-4xl mx-auto mb-12 reveal">
                <p class="section-eyebrow mb-3">Our promises</p>
                <h2 class="section-title">Explore Better Projects with Estate Partners</h2>
                <!-- <p class="mt-4 text-navy leading-relaxed">Whether you are looking for a ready home, planning to build your own, or investing for the future, explore properties by type.</p> -->
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 lg:gap-8">
                <div class="reveal group bg-white rounded-2xl overflow-hidden border border-[#B3814E50] shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all">
                    <div class="overflow-hidden h-56 sm:h-64 lg:h-[26.25rem]">
                        <img src="https://estatepartners.in/wp-content/uploads/2026/10/28_rectangle_10323.png" alt="Apartment residences" class="w-full h-full object-cover" loading="lazy" />
                    </div>
                    <div class="p-7">
                        <div class="w-14 h-14 inline-flex items-center justify-center text-xl mb-4"><img src="https://estatepartners.in/wp-content/uploads/2026/10/ZeroBrokerage.svg" alt=""></div>
                        <h3 class="text-2xl font-semibold text-navy">Zero Brokerage</h3>
                        <p class="mt-3 text-sm text-muted leading-relaxed">100% Service, 0% Brokerage</p>
                    </div>
                </div>

                <div class="reveal group bg-white rounded-2xl overflow-hidden border border-[#B3814E50] shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all">
                    <div class="overflow-hidden h-56 sm:h-64 lg:h-[26.25rem]">
                        <img src="https://estatepartners.in/wp-content/uploads/2026/10/29_rectangle_10323.png" alt="Independent villa" class="w-full h-full object-cover" loading="lazy" />
                    </div>
                    <div class="p-7">
                        <div class="w-14 h-14 inline-flex items-center justify-center text-xl mb-4"><img src="https://estatepartners.in/wp-content/uploads/2026/10/LowestpriceGuaranteed.svg" alt=""></div>
                        <h3 class="text-2xl font-semibold text-navy">Lowest price Guaranteed</h3>
                        <p class="mt-3 text-sm text-muted leading-relaxed">Highly unlikely, but if you find a lower price anywhere, tell us and we will match it</p>
                    </div>
                </div>

                <div class="reveal group bg-white rounded-2xl overflow-hidden border border-[#B3814E50] shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all">
                    <div class="overflow-hidden h-56 sm:h-64 lg:h-[26.25rem]">
                        <img src="https://estatepartners.in/wp-content/uploads/2026/10/30_rectangle_10323.png" alt="Map showing residential plot locations" class="w-full h-full object-cover" loading="lazy" />
                    </div>
                    <div class="p-7">
                        <div class="w-14 h-14 inline-flex items-center justify-center text-xl mb-4"><img src="https://estatepartners.in/wp-content/uploads/2026/10/FullServiceSupport.svg" alt=""></div>
                        <h3 class="text-2xl font-semibold text-navy">Full Service Support</h3>
                        <p class="mt-3 text-sm text-muted leading-relaxed">Our sales personnel are accountable for every step</p>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- ======================= Locations ======================= -->
    <section id="locations" class="pb-16 sm:pb-20 lg:pb-24 bg-white scroll-mt-24">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12 reveal">
                <p class="section-eyebrow mb-3">Explore Properties by Location</p>
                <h2 class="section-title">Find the right property in the right neighbourhood</h2>
                <p class="mt-4 max-w-4xl mx-auto text-navy leading-relaxed">Explore residential projects across some of Coimbatore's most sought-after and fast-developing locations.</p>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-3 2xl:grid-cols-4 gap-3 sm:gap-6 text-gold-dark text-sm sm:text-lg">
                <a href="javascript:void(0)" class="border border-[#9D520E25] p-3 sm:p-4 rounded-2xl bg-cream flex items-center gap-2 sm:gap-4 hover:border-gold transition-colors">
                    <img src="https://estatepartners.in/wp-content/uploads/2026/10/Location_icon.svg" alt="" class="w-8 h-8 sm:w-10 sm:h-10 shrink-0">
                    <span class="font-medium leading-tight min-w-0 break-words">Kalapatti</span>
                    <i class="fa-solid fa-arrow-right ml-auto hidden sm:inline" aria-hidden="true"></i>
                </a>

                <a href="javascript:void(0)" class="border border-[#9D520E25] p-3 sm:p-4 rounded-2xl bg-cream flex items-center gap-2 sm:gap-4 hover:border-gold transition-colors">
                    <img src="https://estatepartners.in/wp-content/uploads/2026/10/Location_icon.svg" alt="" class="w-8 h-8 sm:w-10 sm:h-10 shrink-0">
                    <span class="font-medium leading-tight min-w-0 break-words">Vellalore</span>
                    <i class="fa-solid fa-arrow-right ml-auto hidden sm:inline" aria-hidden="true"></i>
                </a>

                <a href="javascript:void(0)" class="border border-[#9D520E25] p-3 sm:p-4 rounded-2xl bg-cream flex items-center gap-2 sm:gap-4 hover:border-gold transition-colors">
                    <img src="https://estatepartners.in/wp-content/uploads/2026/10/Location_icon.svg" alt="" class="w-8 h-8 sm:w-10 sm:h-10 shrink-0">
                    <span class="font-medium leading-tight min-w-0 break-words">Thudiyalur</span>
                    <i class="fa-solid fa-arrow-right ml-auto hidden sm:inline" aria-hidden="true"></i>
                </a>

                <a href="javascript:void(0)" class="border border-[#9D520E25] p-3 sm:p-4 rounded-2xl bg-cream flex items-center gap-2 sm:gap-4 hover:border-gold transition-colors">
                    <img src="https://estatepartners.in/wp-content/uploads/2026/10/Location_icon.svg" alt="" class="w-8 h-8 sm:w-10 sm:h-10 shrink-0">
                    <span class="font-medium leading-tight min-w-0 break-words">Idikarai</span>
                    <i class="fa-solid fa-arrow-right ml-auto hidden sm:inline" aria-hidden="true"></i>
                </a>

                <a href="javascript:void(0)" class="border border-[#9D520E25] p-3 sm:p-4 rounded-2xl bg-cream flex items-center gap-2 sm:gap-4 hover:border-gold transition-colors">
                    <img src="https://estatepartners.in/wp-content/uploads/2026/10/Location_icon.svg" alt="" class="w-8 h-8 sm:w-10 sm:h-10 shrink-0">
                    <span class="font-medium leading-tight min-w-0 break-words">Sulur</span>
                    <i class="fa-solid fa-arrow-right ml-auto hidden sm:inline" aria-hidden="true"></i>
                </a>

                <a href="javascript:void(0)" class="border border-[#9D520E25] p-3 sm:p-4 rounded-2xl bg-cream flex items-center gap-2 sm:gap-4 hover:border-gold transition-colors">
                    <img src="https://estatepartners.in/wp-content/uploads/2026/10/Location_icon.svg" alt="" class="w-8 h-8 sm:w-10 sm:h-10 shrink-0">
                    <span class="font-medium leading-tight min-w-0 break-words">Ganapathy</span>
                    <i class="fa-solid fa-arrow-right ml-auto hidden sm:inline" aria-hidden="true"></i>
                </a>

                <a href="javascript:void(0)" class="border border-[#9D520E25] p-3 sm:p-4 rounded-2xl bg-cream flex items-center gap-2 sm:gap-4 hover:border-gold transition-colors">
                    <img src="https://estatepartners.in/wp-content/uploads/2026/10/Location_icon.svg" alt="" class="w-8 h-8 sm:w-10 sm:h-10 shrink-0">
                    <span class="font-medium leading-tight min-w-0 break-words">Ramanathapuram</span>
                    <i class="fa-solid fa-arrow-right ml-auto hidden sm:inline" aria-hidden="true"></i>
                </a>

                <a href="javascript:void(0)" class="border border-[#9D520E25] p-3 sm:p-4 rounded-2xl bg-cream flex items-center gap-2 sm:gap-4 hover:border-gold transition-colors">
                    <img src="https://estatepartners.in/wp-content/uploads/2026/10/Location_icon.svg" alt="" class="w-8 h-8 sm:w-10 sm:h-10 shrink-0">
                    <span class="font-medium leading-tight min-w-0 break-words">Vedapatti</span>
                    <i class="fa-solid fa-arrow-right ml-auto hidden sm:inline" aria-hidden="true"></i>
                </a>

                <a href="javascript:void(0)" class="border border-[#9D520E25] p-3 sm:p-4 rounded-2xl bg-cream flex items-center gap-2 sm:gap-4 hover:border-gold transition-colors">
                    <img src="https://estatepartners.in/wp-content/uploads/2026/10/Location_icon.svg" alt="" class="w-8 h-8 sm:w-10 sm:h-10 shrink-0">
                    <span class="font-medium leading-tight min-w-0 break-words">Vadavalli</span>
                    <i class="fa-solid fa-arrow-right ml-auto hidden sm:inline" aria-hidden="true"></i>
                </a>

                <a href="javascript:void(0)" class="border border-[#9D520E25] p-3 sm:p-4 rounded-2xl bg-cream flex items-center gap-2 sm:gap-4 hover:border-gold transition-colors">
                    <img src="https://estatepartners.in/wp-content/uploads/2026/10/Location_icon.svg" alt="" class="w-8 h-8 sm:w-10 sm:h-10 shrink-0">
                    <span class="font-medium leading-tight min-w-0 break-words">Saravanampatti</span>
                    <i class="fa-solid fa-arrow-right ml-auto hidden sm:inline" aria-hidden="true"></i>
                </a>

                <a href="javascript:void(0)" class="border border-[#9D520E25] p-3 sm:p-4 rounded-2xl bg-cream flex items-center gap-2 sm:gap-4 hover:border-gold transition-colors">
                    <img src="https://estatepartners.in/wp-content/uploads/2026/10/Location_icon.svg" alt="" class="w-8 h-8 sm:w-10 sm:h-10 shrink-0">
                    <span class="font-medium leading-tight min-w-0 break-words">Hopes</span>
                    <i class="fa-solid fa-arrow-right ml-auto hidden sm:inline" aria-hidden="true"></i>
                </a>

                <a href="javascript:void(0)" class="border border-[#9D520E25] p-3 sm:p-4 rounded-2xl bg-cream flex items-center gap-2 sm:gap-4 hover:border-gold transition-colors">
                    <img src="https://estatepartners.in/wp-content/uploads/2026/10/Location_icon.svg" alt="" class="w-8 h-8 sm:w-10 sm:h-10 shrink-0">
                    <span class="font-medium leading-tight min-w-0 break-words">Perur</span>
                    <i class="fa-solid fa-arrow-right ml-auto hidden sm:inline" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- ======================= FEATURED PROJECTS ======================= -->
    <section id="projects" class="py-16 sm:py-20 lg:py-24 scroll-mt-24 bg-cream">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-6">
                <p class="section-eyebrow mb-3">Find A PROPERTY</p>
                <h2 class="section-title">Find a Property That Fits Your Lifestyle</h2>
                <p class="mt-4 max-w-4xl mx-auto text-body leading-relaxed">Whether you are looking for a ready home, planning to build your own, or investing for the future, explore properties by type.</p>
            </div>

            <div class="swiper projects-swiper reveal">
                <div class="swiper-wrapper">

                    <div class="swiper-slide project-card group bg-white rounded-2xl overflow-hidden border border-ink-line shadow-sm hover:shadow-xl transition-shadow h-auto">
                        <div class="relative overflow-hidden h-60">
                            <img src="https://estatepartners.in/wp-content/uploads/2026/10/5_2_802.png" alt="Infinium Onelife apartment residences" class="w-full h-full object-cover" loading="lazy" />
                            <span class="absolute top-4 right-4 bg-white border border-[#B3814E50] text-navy text-xs font-semibold px-3 py-1.5 rounded-full"><?php echo ep_get_type_count('apartment'); ?> Apartments</span>
                        </div>
                        <div class="p-6">
                            <h3 class="text-2xl font-semibold text-gold-dark">Apartments</h3>
                            <p class="mt-1 text-sm text-muted">From compact 1 & 2 BHK homes to spacious 3 & 4 BHK residences, discover apartments across prime Coimbatore locations.</p>
                            <div class="mt-4 flex flex-wrap gap-2 text-xs font-medium">
                                <!-- <span class="bg-[#FBE9E0] text-[#AF562B] rounded-full px-3 py-1.5">5 Trending</span>
                                <span class="bg-[#F7EDDA] text-[#C3954C] rounded-full px-3 py-1.5">3 New Launch</span>
                                <span class="bg-[#E8E8FF] text-navy rounded-full px-3 py-1.5">8 Newly Listed</span>
                                <span class="bg-[#E6F5EF] text-[#17A374] rounded-full px-3 py-1.5">4 Ready to move</span> -->
                            </div>
                            <a href="https://estatepartners.in/apartments/" class="mt-5 inline-flex items-center justify-center px-6 py-2 gap-2 bg-navy rounded-xl text-white text-center w-full font-semibold transition-colors">Explore Apartments <i class="fa-solid fa-arrow-right text-xs"></i></a>

                            <!-- <button
                                type="button"
                                class="js-open-enquiry-modal mt-5 inline-flex items-center justify-center px-6 py-2 gap-2 bg-navy rounded-xl text-white text-center w-full font-semibold transition-colors">
                                <span>Explore Apartments</span>
                                <i class="fa-solid fa-arrow-right"></i>
                            </button> -->
                        </div>
                    </div>

                    <div class="swiper-slide project-card group bg-white rounded-2xl overflow-hidden border border-ink-line shadow-sm hover:shadow-xl transition-shadow h-auto">
                        <div class="relative overflow-hidden h-60">
                            <img src="<?php echo esc_url($img_uri . '/24_2_802.png'); ?>" alt="Infinium Central 16 apartment towers with pool deck" class="w-full h-full object-cover" loading="lazy" />
                            <span class="absolute top-4 right-4 bg-white border border-[#B3814E50] text-navy text-xs font-semibold px-3 py-1.5 rounded-full"><?php echo ep_get_type_count('villas'); ?> Villas</span>
                        </div>
                        <div class="p-6">
                            <h3 class="text-2xl font-semibold text-gold-dark">Villas</h3>
                            <p class="mt-1 text-sm text-muted">Discover independent and gated-community villas designed for families looking for more space, privacy and premium living.</p>
                            <div class="mt-4 flex flex-wrap gap-2 text-xs font-medium">
                                <!-- <span class="bg-[#FBE9E0] text-[#AF562B] rounded-full px-3 py-1.5">5 Trending</span>
                                <span class="bg-[#F7EDDA] text-[#C3954C] rounded-full px-3 py-1.5">3 New Launch</span>
                                <span class="bg-[#E8E8FF] text-navy rounded-full px-3 py-1.5">8 Newly Listed</span>
                                <span class="bg-[#E6F5EF] text-[#17A374] rounded-full px-3 py-1.5">4 Ready to move</span> -->
                            </div>
                            <a href="https://estatepartners.in/villas/" class="mt-5 inline-flex items-center justify-center px-6 py-2 gap-2 bg-navy rounded-xl text-white text-center w-full font-semibold transition-colors">Explore Villas <i class="fa-solid fa-arrow-right text-xs"></i></a>
                            <!-- <button
                                type="button"
                                class="js-open-enquiry-modal mt-5 inline-flex items-center justify-center px-6 py-2 gap-2 bg-navy rounded-xl text-white text-center w-full font-semibold transition-colors">
                                <span>Explore Villas</span>
                                <i class="fa-solid fa-arrow-right"></i>
                            </button> -->
                        </div>
                    </div>

                    <div class="swiper-slide project-card group bg-white rounded-2xl overflow-hidden border border-ink-line shadow-sm hover:shadow-xl transition-shadow h-auto">
                        <div class="relative overflow-hidden h-60">
                            <img src="<?php echo esc_url($img_uri . '/7_2_802.png'); ?>" alt="Infinium Altitude premium residences" class="w-full h-full object-cover" loading="lazy" />
                            <span class="absolute top-4 right-4 bg-white border border-[#B3814E50] text-navy text-xs font-semibold px-3 py-1.5 rounded-full"><?php echo ep_get_type_count('plots'); ?> Plots</span>
                        </div>
                        <div class="p-6">
                            <h3 class="text-2xl font-semibold text-gold-dark">Residential Plots</h3>
                            <p class="mt-1 text-sm text-muted">Choose a plot today and build your home your way — or secure land as a long-term investment.
                            </p>
                            <div class="mt-4 flex flex-wrap gap-2 text-xs font-medium">
                                <!-- <span class="bg-[#FBE9E0] text-[#AF562B] rounded-full px-3 py-1.5">5 Trending</span>
                                <span class="bg-[#F7EDDA] text-[#C3954C] rounded-full px-3 py-1.5">3 New Launch</span>
                                <span class="bg-[#E8E8FF] text-navy rounded-full px-3 py-1.5">8 Newly Listed</span>
                                <span class="bg-[#E6F5EF] text-[#17A374] rounded-full px-3 py-1.5">4 Ready to move</span> -->
                            </div>
                            <a href="https://estatepartners.in/plots/" class="mt-5 inline-flex items-center justify-center px-6 py-2 gap-2 bg-navy rounded-xl text-white text-center w-full font-semibold transition-colors">Explore Plots <i class="fa-solid fa-arrow-right text-xs"></i></a>
                            <!-- <button
                                type="button"
                                class="js-open-enquiry-modal mt-5 inline-flex items-center justify-center px-6 py-2 gap-2 bg-navy rounded-xl text-white text-center w-full font-semibold transition-colors">
                                <span>Explore Plots</span>
                                <i class="fa-solid fa-arrow-right"></i>
                            </button> -->
                        </div>
                    </div>

                </div>

                <!-- Pagination & Arrows -->
                <div class="flex flex-wrap items-end justify-between gap-6 mb-10 reveal mt-4">
                    <div class="swiper-pagination"></div>
                    <div class="flex items-center gap-3 z-50">
                        <button class="projects-prev w-12 h-12 rounded-full border border-ink-line inline-flex items-center justify-center hover:bg-ink hover:text-white hover:border-ink transition-colors" aria-label="Previous projects"><i class="fa-solid fa-arrow-left"></i></button>
                        <button class="projects-next w-12 h-12 rounded-full border border-ink-line inline-flex items-center justify-center hover:bg-ink hover:text-white hover:border-ink transition-colors" aria-label="Next projects"><i class="fa-solid fa-arrow-right"></i></button>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ======================= Need Guidence ======================= -->
    <section id="guidance" class="py-16 sm:py-20 lg:py-24 scroll-mt-24">
        <div class="container mx-auto text-center mb-6">
            <p class="section-eyebrow mb-3">NEED GUIDANCE</p>
            <h2 class="section-title">Not Sure Which Property Is Right for You?</h2>
            <p class="mt-4 max-w-4xl mx-auto text-body leading-relaxed">Buying property is a major decision. You don't have to figure it out alone. Tell us what you are looking for — your preferred location,
                property type, budget and purpose — and our team can help you shortlist suitable projects in Coimbatore.</p>
        </div>
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">
            <div class="flex gap-8 flex-col">
                <div class="w-full rounded-2xl shadow-lg flex gap-6 items-center p-4">
                    <img src="https://estatepartners.in/wp-content/uploads/2026/10/need-guidence-2.svg" alt="Looking for a Home?" class="w-16">

                    <div class="space-y-2">
                        <h3 class="font-semibold text-gold-dark text-lg">Looking for a Home?</h3>
                        <p class="text-[#4D5461]">Find properties that fit your family's lifestyle and budget.</p>
                    </div>
                </div>

                <div class="w-full rounded-2xl shadow-lg flex gap-6 items-center p-4">
                    <img src="https://estatepartners.in/wp-content/uploads/2026/10/need-guidence-1.svg" alt="Looking to Invest?" class="w-16">

                    <div class="space-y-2">
                        <h3 class="font-semibold text-gold-dark text-lg">Looking to Invest?</h3>
                        <p class="text-[#4D5461]">Explore locations and projects with potential for
                            long-term value.</p>
                    </div>
                </div>

                <div class="w-full rounded-2xl shadow-lg flex gap-6 items-center p-4">
                    <img src="https://estatepartners.in/wp-content/uploads/2026/10/need-guidence-4.svg" alt="Planning for the Future?" class="w-16">

                    <div class="space-y-2">
                        <h3 class="font-semibold text-gold-dark text-lg">Planning for the Future?</h3>
                        <p class="text-[#4D5461]">Find plots and properties that can become your future
                            home or investment.</p>
                    </div>
                </div>

                <div class="w-full rounded-2xl shadow-lg flex gap-6 items-center p-4">
                    <img src="https://estatepartners.in/wp-content/uploads/2026/10/need-guidence-3.svg" alt="NRI Buyer?" class="w-16">

                    <div class="space-y-2">
                        <h3 class="font-semibold text-gold-dark text-lg">NRI Buyer?</h3>
                        <p class="text-[#4D5461]">Get local assistance in exploring and evaluating
                            Coimbatore properties remotely.</p>
                    </div>
                </div>

                <a href="tel:7092958830" class="font-semibold text-white bg-gold-dark rounded-lg flex gap-4 items-center justify-center p-4 text-lg mt-8"><i class="fa-solid fa-phone mr-2"></i>Talk to our Experts For Guidance<i class="fa-solid fa-arrow-right"></i></a>
            </div>

            <!-- <div class="reveal relative"> -->
            <div class="rounded-2xl overflow-hidden h-full min-h-[26.25rem] bg-cover bg-center" style="background-image: url('https://estatepartners.in/wp-content/uploads/2026/11/guidence.png');">
                <!-- <img src="https://estatepartners.in/wp-content/uploads/2026/11/guidence.png" alt="Property agreement signing with Estate Partners guidance" class="w-full h-full min-h-[26.25rem] object-cover" loading="lazy" /> -->
            </div>
            <!-- <div class="absolute -bottom-6 left-5 sm:left-8 bg-ink text-white rounded-2xl px-6 py-5 shadow-xl flex items-center gap-4">
                    <span class="w-12 h-12 rounded-full bg-gold inline-flex items-center justify-center text-xl shrink-0"><i class="fa-solid fa-headset"></i></span>
                    <span>
                        <span class="block font-prata text-2xl leading-none">24/7</span>
                        <span class="block text-xs text-white/70 mt-1 tracking-wide">Buyer support, always</span>
                    </span>
                </div> -->
            <!-- </div> -->

        </div>
    </section>

    <?php
    /* =====================================================================
 * PART 2 - the section in your home page template
 * ===================================================================== */
    $init_paged = max(1, get_query_var('paged'), get_query_var('page'));
    ?>
    <!-- ======================= STATUS / TIMELINE ======================= -->
    <section id="status" class="py-16 sm:py-20 lg:py-24 bg-cream scroll-mt-24">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="text-center max-w-4xl mx-auto reveal">
                <p class="section-eyebrow mb-3">explore our projects</p>
                <h2 class="section-title">Featured Residential Projects in Coimbatore</h2>
                <p class="mt-4 text-body leading-relaxed">Explore handpicked apartments, villas and residential plots across Coimbatore. Each project gives you the information you need to shortlist with
                    confidence — including location, price, configurations, amenities, approvals, floor plans, availability and possession details</p>
            </div>

            <div class="project-tab-wrr flex flex-wrap justify-center gap-3 reveal" role="tablist" aria-label="Project category">
                <button type="button" class="project-tab active border border-gold/30 bg-white rounded-full px-8 py-2 text-sm font-semibold tracking-wider" data-target="panel-all" data-type="all" role="tab" aria-selected="true">All Projects</button>
                <button type="button" class="project-tab border border-gold/30 bg-white rounded-full px-8 py-2 text-sm font-semibold tracking-wider" data-target="apartment" data-type="apartment" role="tab" aria-selected="false">Apartments</button>
                <button type="button" class="project-tab border border-gold/30 bg-white rounded-full px-8 py-2 text-sm font-semibold tracking-wider" data-target="villas" data-type="villas" role="tab" aria-selected="false">Villas</button>
                <button type="button" class="project-tab border border-gold/30 bg-white rounded-full px-8 py-2 text-sm font-semibold tracking-wider" data-target="plots" data-type="plots" role="tab" aria-selected="false">Plots</button>
            </div>

            <!-- Cards + pagination are (re)rendered inside this wrapper -->
            <div id="projects-ajax" class="transition-opacity duration-200"
                data-type="all"
                data-page="<?php echo (int) $init_paged; ?>"
                data-ajax-url="<?php echo esc_url(admin_url('admin-ajax.php')); ?>"
                data-nonce="<?php echo esc_attr(wp_create_nonce('ep_projects_nonce')); ?>">
                <?php ep_render_projects($init_paged, 'all'); ?>
            </div>
        </div>
    </section>

    <script>
        (function() {
            var box = document.getElementById('projects-ajax');
            if (!box) return;

            var tabs = document.querySelectorAll('#status .project-tab');
            var current = {
                type: box.dataset.type || 'all',
                page: parseInt(box.dataset.page, 10) || 1
            };
            var requestId = 0;
            var controller = null;

            function setTabs(type) {
                tabs.forEach(function(t) {
                    var on = (t.dataset.type || 'all') === type;
                    t.classList.toggle('active', on);
                    t.setAttribute('aria-selected', on ? 'true' : 'false');
                });
            }

            function load(type, page, keepScroll) {
                // The latest click wins: cancel any request still in flight instead of ignoring the new one.
                var id = ++requestId;
                if (controller) controller.abort();
                controller = window.AbortController ? new AbortController() : null;

                var oldError = box.querySelector('.js-projects-error');
                if (oldError) oldError.remove();
                box.style.opacity = '0.4';
                box.setAttribute('aria-busy', 'true');

                var body = new URLSearchParams();
                body.append('action', 'ep_load_projects');
                body.append('type', type);
                body.append('paged', page);

                fetch(box.dataset.ajaxUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
                        },
                        body: body.toString(),
                        credentials: 'same-origin',
                        signal: controller ? controller.signal : undefined
                    })
                    .then(function(r) {
                        if (!r.ok) throw new Error('HTTP ' + r.status);
                        return r.json();
                    })
                    .then(function(res) {
                        if (id !== requestId) return; // a newer request replaced this one
                        if (!res || !res.success || !res.data) throw new Error('Request failed');
                        box.innerHTML = res.data.html;
                        var nav = box.querySelector('.pagination[data-current]');
                        current = {
                            type: type,
                            page: nav ? parseInt(nav.dataset.current, 10) || page : page
                        };
                        box.dataset.type = type;
                        setTabs(type);

                        // Only scroll if the top of the grid is above the viewport; no jump to page top.
                        if (keepScroll) {
                            var top = box.getBoundingClientRect().top;
                            if (top < 0) {
                                var header = 96; // match scroll-mt-24
                                window.scrollTo({
                                    top: window.pageYOffset + top - header,
                                    behavior: 'smooth'
                                });
                            }
                        }
                    })
                    .catch(function(err) {
                        if (id !== requestId || (err && err.name === 'AbortError')) return;
                        setTabs(current.type); // keep the tabs in step with the cards actually shown
                        box.insertAdjacentHTML('beforeend', '<p class="js-projects-error text-center text-red-600 mt-6" role="alert">Projects could not be loaded. Check your connection and try again.</p>');
                    })
                    .finally(function() {
                        if (id !== requestId) return;
                        box.style.opacity = '1';
                        box.removeAttribute('aria-busy');
                        controller = null;
                    });
            }

            // Category tabs
            tabs.forEach(function(tab) {
                tab.addEventListener('click', function() {
                    var type = tab.dataset.type || 'all';
                    setTabs(type);
                    // Compare against our own state, not the 'active' class: another script may already have toggled it.
                    if (type === current.type && !controller) return;
                    load(type, 1, false);
                });
            });

            // Pagination links (event delegation, because the HTML is replaced on every load)
            box.addEventListener('click', function(e) {
                var a = e.target.closest('.pagination a.page-numbers');
                if (!a) return;
                e.preventDefault();

                var m = (a.getAttribute('href') || '').match(/[?&]page=(\d+)/);
                var page;
                if (m) page = parseInt(m[1], 10);
                else if (a.classList.contains('prev')) page = current.page - 1;
                else if (a.classList.contains('next')) page = current.page + 1;
                else page = parseInt(a.textContent, 10) || 1;
                load(current.type, Math.max(1, page), true);
            });
        })();
    </script>

    <!-- ======================= GUIDENCE ======================= -->
    <?php
    /**
     * Status section - same markup as the original, driven by ACF.
     * #status-panels stays empty: your existing JS renders it from STATUS_DATA.
     */
    $categories = get_field('status_categories') ?: [];
    $g_icon     = get_field('guidance_icon');
    $g_buttons  = get_field('guidance_buttons') ?: [];

    // Build STATUS_DATA in the exact shape the existing JS expects:
    // { Category: { 'Project Name': { location, name, url, text, stats: [[label, value], ...] } } }
    $status_data = [];
    foreach ($categories as $cat) {
        $label = $cat['category_label'];
        if (!$label) continue;
        $status_data[$label] = [];
        foreach (($cat['projects'] ?? []) as $p) {
            if (empty($p['project_title'])) continue;
            $stats = [];
            foreach (($p['project_stats'] ?? []) as $s) {
                $stats[] = [$s['stat_label'], $s['stat_value']];
            }
            $status_data[$label][$p['project_title']] = [
                'location' => $p['project_location'],
                'name'     => $p['project_developer'],
                'url'      => !empty($p['project_url']) ? $p['project_url'] : 'javascript:void(0)',
                'text'     => $p['project_text'],
                'stats'    => $stats,
            ];
        }
    }
    ?>
    <section id="project-status" class="py-16 sm:py-20 lg:py-24 scroll-mt-24">

        <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <p class="section-eyebrow"><?php echo esc_html(get_field('status_eyebrow')); ?></p>
            <h2 class="section-title mt-3"><?php echo esc_html(get_field('status_heading')); ?></h2>
            <p class="mt-4 max-w-xl mx-auto text-sm sm:text-base"><?php echo esc_html(get_field('status_intro')); ?></p>

            <!-- LEVEL 1: status tabs -->
            <div class="mt-10 border-b border-[#131313]">
                <div class="px-4 sm:px-6 lg:px-8">
                    <div role="tablist" aria-label="Project status" data-tabs="status" class="flex justify-center gap-2 sm:gap-10">
                        <?php foreach ($categories as $cat) : ?>
                            <button type="button" role="tab" data-tab="<?php echo esc_attr($cat['category_label']); ?>" class="status-tab px-5 sm:px-12 py-5 sm:py-6 text-sm sm:text-xl font-semibold uppercase tracking-wide transition-colors"><?php echo esc_html($cat['category_label']); ?></button>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- LEVEL 1 panels (each holds its own LEVEL 2 tabs) -->
            <div id="status-panels"></div>
        </div>

        <div class="container mx-auto px-4 sm:px-6 lg:px-8 mt-10">
            <div class="border border-[#B3814E80] bg-gradient-to-r from-[#FFEEE1] to-cream  rounded-2xl p-5 sm:p-6 lg:px-8
              flex flex-col items-center text-center gap-5
              md:flex-row md:text-left md:gap-6">

                <!-- Icon -->
                <?php if ($g_icon) : ?>
                    <img src="<?php echo esc_url($g_icon['url']); ?>" alt="" class="w-16 h-16 sm:w-20 sm:h-20 shrink-0">
                <?php endif; ?>

                <!-- Text -->
                <div class="text-[#3A391B] space-y-1 sm:space-y-2 flex-1 min-w-0">
                    <p class="text-xs sm:text-sm font-medium uppercase tracking-wide"><?php echo esc_html(get_field('guidance_eyebrow')); ?></p>
                    <h2 class="font-semibold text-lg sm:text-xl"><?php echo esc_html(get_field('guidance_title')); ?></h2>
                    <p class="text-sm sm:text-base"><?php echo esc_html(get_field('guidance_text')); ?></p>
                </div>

                <!-- Buttons -->
                <div class="flex flex-col sm:flex-row gap-3 sm:gap-4 w-full md:w-auto shrink-0">
                    <?php foreach ($g_buttons as $b) :
                        $link = $b['button_link'];
                        if (!$link) continue; ?>
                        <a href="<?php echo esc_url($link['url']); ?>" target="<?php echo esc_attr($link['target'] ?: '_self'); ?>" class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-gold hover:bg-[#8f6535] rounded-lg text-white font-semibold whitespace-nowrap transition-colors">
                            <span><?php echo esc_html($link['title']); ?></span>
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    <?php endforeach; ?>
                </div>

            </div>
        </div>
    </section>

    <!-- Replaces the hard-coded STATUS_DATA. Keep this BEFORE your existing tabs script. -->
    <script>
        var STATUS_DATA = <?php echo wp_json_encode($status_data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>;
    </script>

    <!-- ======================= TESTIMONIALS ======================= -->
    <?php get_template_part('template-parts/template-testimonials'); ?>

    <!-- ======================= Blogs ======================= -->
    <?php
    $args = array(
        'post_type' => 'post',
        'posts_per_page' => 3,
        'post_status' => 'publish',
        'ignore_sticky_posts' => true,
    );
    $blog_query = new WP_Query($args);
    ?>
    <section id="blog" class="py-16 sm:py-20 lg:py-24 bg-cream">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Header -->
            <div class="reveal text-center mb-6">
                <p class="section-eyebrow">real estate insights</p>
                <h2 class="section-title mt-3">News and Articles</h2>
                <p class="mt-4 max-w-3xl mx-auto text-sm sm:text-base">Stay informed with practical guides, property insights and local market information to help you make smarter real estate decisions.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <?php
                if ($blog_query->have_posts()):
                    $index = 0;
                    while ($blog_query->have_posts()):
                        $blog_query->the_post();
                        $index++;



                        // Fetch categories
                        $categories = get_the_category();
                        $category_name = !empty($categories) ? $categories[0]->name : esc_html__('Fitness', 'estatepartners');

                        // Calculate Reading Time (avg 200 words per minute)
                        $word_count = str_word_count(strip_tags(get_the_content()));
                        $read_time = ceil($word_count / 200);
                        $read_time_label = $read_time > 0 ? $read_time . esc_html__(' min read', 'estatepartners') : esc_html__('2 min read', 'estatepartners');

                        $post_id = get_the_ID();
                        // 1. Fetch ACF banner for THIS post (handles URL or Image Array formats)
                        $banner_desk = get_field('desktop_banner', $post_id);
                        if (is_array($banner_desk) && ! empty($banner_desk['url'])) {
                            $banner_desk = $banner_desk['url'];
                        }

                        // 2. Fallback hierarchy: ACF banner -> Post Thumbnail -> Default Placeholder
                        if (! empty($banner_desk)) {
                            $card_image_url = $banner_desk;
                        } elseif (has_post_thumbnail($post_id)) {
                            $card_image_url = get_the_post_thumbnail_url($post_id, 'medium_large');
                        } else {
                            $card_image_url = 'https://evolutionsfitnessclub.com/wp-content/uploads/2026/10/blog.png';
                        }
                ?>
                        <article
                            class="bg-white rounded-2xl overflow-hidden bg-brand-cream reveal shadow-sm stagger-<?php echo esc_attr($index); ?> group cursor-pointer"
                            onclick="location.href='<?php the_permalink(); ?>'">

                            <!-- Image -->
                            <div class="image-zoom-wrap relative">
                                <img src="<?php echo esc_url($card_image_url); ?>" alt="<?php echo esc_attr(get_the_title()); ?>"
                                    class="object-cover object-top w-full h-full" loading="lazy" />
                                <div class="absolute inset-0 bg-gradient-to-t from-card/60 via-transparent to-transparent"></div>

                            </div>

                            <!-- Content details -->
                            <div class="p-6 flex flex-col gap-3">

                                <div class="flex items-center justify-between gap-3 text-xs text-[#4D5461]">
                                    <div class="mb-3 flex items-center gap-2 text-xs font-medium uppercase tracking-wide text-muted">
                                        <i class="fa-solid fa-user text-gold"></i>
                                        By: <span><?php the_author(); ?></span>
                                    </div>

                                    <span
                                        class="text-xs capitalize tracking-wider">
                                        <i class="fa-solid fa-tags text-gold"></i>
                                        <?php echo esc_html($category_name); ?>
                                    </span>
                                </div>
                                <h3
                                    class="text-base sm:text-lg font-bold leading-snug text-gold-dark transition-colors duration-200 line-clamp-2">
                                    <?php the_title(); ?>
                                </h3>
                                <p class="text-sm text-muted leading-relaxed line-clamp-3">
                                    <?php echo wp_strip_all_tags(get_the_excerpt()); ?>
                                </p>

                                <div class="flex justify-between gap-6 text-xs text-gold border-t border-[#D9D9D9] font-semibold pt-4">

                                    <span><?php echo esc_html(get_the_date()); ?></span>

                                    <a href="<?php the_permalink(); ?>"
                                        class="mt-2 inline-flex items-center gap-2 text-gold-dark font-bold hover:gap-3 transition-all duration-200">
                                        <?php esc_html_e('Read Article', 'estatepartners'); ?>
                                    </a>
                                </div>
                            </div>
                        </article>
                    <?php
                    endwhile;
                    wp_reset_postdata();

                else:
                    ?>
                    <p class="text-center text-body text-center font-semibold md:col-span-3">No article Published!</p>
                <?php
                endif;
                ?>
            </div>

        </div>
    </section>

    <!-- ======================= Google Reviews ======================= -->
    <section id="google-reviews" class="pt-16 sm:pt-20 lg:pt-24 scroll-mt-24">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 text-body">
            <div class="flex flex-wrap items-center gap-10 rounded-xl border border-[#B3814E80] p-6">
                <div class="flex items-center">
                    <img
                        src="https://estatepartners.in/wp-content/uploads/2026/11/google.png"
                        class="img-fluid w-12 h-12 mr-5"
                        alt="" />
                    <span class="text-2xl">Google Reviews</span>
                </div>

                <div class="flex items-center gap-5 mr-auto">
                    <span class="font-semibold text-6xl">4.5</span>
                    <img src="https://estatepartners.in/wp-content/uploads/2026/11/star.svg" alt="" class="h-6">
                </div>

                <a href="" class="font-semibold uppecase rounded-lg bg-navy px-6 py-4 text-white">LEAVE A REVIEW</a>
            </div>
        </div>
    </section>

    <!-- Calculator Section -->
    <?php get_template_part('template-parts/calculators'); ?>

</main>

<script>
    /* ---------- Content: status -> builder -> project ----------
   Add / edit entries here. (Placeholder data except Aara Spaces.) */
    (function() {
        var root = document.getElementById('status');
        if (!root) return;

        function activate(btns, panels, btnAttr, panelAttr, id) {
            btns.forEach(function(b) {
                var on = b.getAttribute(btnAttr) === id;
                b.setAttribute('aria-selected', on ? 'true' : 'false');
                b.classList.toggle('is-active', on);
            });
            panels.forEach(function(p) {
                p.classList.toggle('hidden', p.getAttribute(panelAttr) !== id);
            });
        }

        // Level 1
        var tabs = [].slice.call(root.querySelectorAll('.status-tab'));
        var panels = [].slice.call(root.querySelectorAll('.status-panel'));
        tabs.forEach(function(t) {
            t.addEventListener('click', function() {
                activate(tabs, panels, 'data-tab', 'data-panel', t.getAttribute('data-tab'));
            });
        });
        if (tabs[0]) tabs[0].classList.add('is-active');

        // Level 2 (scoped per category panel)
        panels.forEach(function(panel) {
            var sub = [].slice.call(panel.querySelectorAll('.project-tab'));
            var subPanels = [].slice.call(panel.querySelectorAll('.project-panel'));
            sub.forEach(function(t) {
                t.addEventListener('click', function() {
                    activate(sub, subPanels, 'data-subtab', 'data-subpanel', t.getAttribute('data-subtab'));
                });
            });
            if (sub[0]) sub[0].classList.add('is-active');
        });
    })();

    (function() {
        var esc = function(s) {
            var d = document.createElement('div');
            d.textContent = s;
            return d.innerHTML;
        };
        var slug = function(s) {
            return s.toLowerCase().replace(/[^a-z0-9]+/g, '-');
        };

        /* ---------- Build markup ---------- */
        var html = '';
        Object.keys(STATUS_DATA).forEach(function(status) {
            var builders = STATUS_DATA[status];
            html += '<div role="tabpanel" data-panel="' + status + '" hidden>';

            // LEVEL 2: builder tabs
            html += '<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-8">' +
                '<div role="tablist" aria-label="Builders" data-tabs="' + status + '-builder" class="no-scrollbar flex items-center overflow-x-auto">';
            var first = true;
            Object.keys(builders).forEach(function(b, i) {
                if (i) html += '<span aria-hidden="true" class="mx-4 text-navy shrink-0">-</span>';
                html += '<button type="button" role="tab" data-tab="' + slug(b) + '" class="builder-tab shrink-0 px-4 py-3 text-xs sm:text-sm font-medium uppercase tracking-wide border-b border-navy transition-colors">' + esc(b) + '</button>';
            });
            html += '</div></div>';

            // LEVEL 2 panels: project detail
            Object.keys(builders).forEach(function(b) {
                var d = builders[b];
                html += '<div role="tabpanel" data-panel="' + slug(b) + '" hidden class="bg-brand-cream">' +
                    '<div class="grid lg:grid-cols-2">' +
                    '<div class="px-6 sm:px-10 lg:px-14 py-10 lg:py-14 flex flex-col justify-center">' +
                    '<p class="text-gold-dark font-semibold uppercase tracking-wide text-sm flex items-center gap-2"><i class="fa-solid fa-location-dot"></i>' + esc(d.location) + '</p>' +
                    '<h3 class="font-prata text-3xl sm:text-4xl text-left text-navy mt-3">' + esc(d.name) + '</h3>' +
                    '<p class="mt-5 max-w-lg leading-8 text-left">' + esc(d.text) + '</p>' +
                    '<a href="' + esc(d.url) + '" class="mt-8 self-start inline-flex items-center gap-3 border border-navy text-navy font-semibold uppercase text-sm px-6 py-4 rounded-md hover:bg-navy hover:text-white transition-colors">Explore more <i class="fa-solid fa-arrow-right-long"></i></a>' +
                    '</div>' +
                    '<dl class="grid grid-cols-2 border-t lg:border-t-0 lg:border-l border-gold/40">';
                d.stats.forEach(function(s, i) {
                    var borders = (i % 2 === 0 ? 'border-r ' : '') + (i < 2 ? 'border-b ' : '');
                    html += '<div class="' + borders + 'border-gold/40 px-4 py-10 sm:py-14 text-center">' +
                        '<dt class="text-xl sm:text-3xl font-semibold uppercase text-navy">' + esc(s[0]) + '</dt>' +
                        '<dd class="mt-3 uppercase text-sm sm:text-lg text-muted">' + esc(s[1]) + '</dd></div>';
                });
                html += '</dl></div></div>';
            });

            html += '</div>';
        });
        document.getElementById('status-panels').innerHTML = html;

        /* ---------- Generic tab logic (works at every level) ---------- */
        var ON = {
            'status-tab': {
                on: ['bg-gold', 'text-white'],
                off: ['text-navy']
            },
            'builder-tab': {
                on: ['bg-navy', 'text-white'],
                off: ['text-navy']
            }
        };

        function activate(list, tab) {
            var tabs = Array.prototype.slice.call(list.querySelectorAll(':scope > [role=tab]'));
            // The panels are the siblings of the tablist's wrapper that carry data-panel.
            var scope = list.closest('[data-panel]') || document.getElementById('status-panels');
            var holder = list.closest('[data-panel]') ? list.closest('[data-panel]') : scope;

            tabs.forEach(function(t) {
                var kind = t.classList.contains('status-tab') ? 'status-tab' : 'builder-tab';
                var active = t === tab;
                t.setAttribute('aria-selected', active);
                t.tabIndex = active ? 0 : -1;
                ON[kind].on.forEach(function(c) {
                    t.classList.toggle(c, active);
                });
                ON[kind].off.forEach(function(c) {
                    t.classList.toggle(c, !active);
                });
                var panel = list.closest('[data-panel]') ? holder.querySelector(':scope > [data-panel="' + t.dataset.tab + '"]') :
                    document.querySelector('#status-panels > [data-panel="' + t.dataset.tab + '"]');
                if (panel) panel.hidden = !active;
            });
        }

        function init(list) {
            var tabs = Array.prototype.slice.call(list.querySelectorAll(':scope > [role=tab]'));
            tabs.forEach(function(t, i) {
                t.addEventListener('click', function() {
                    activate(list, t);
                });
                t.addEventListener('keydown', function(e) {
                    var n = e.key === 'ArrowRight' ? i + 1 : e.key === 'ArrowLeft' ? i - 1 : null;
                    if (n === null) return;
                    var next = tabs[(n + tabs.length) % tabs.length];
                    next.focus();
                    activate(list, next);
                    e.preventDefault();
                });
            });
            activate(list, tabs[0]); // first tab open by default
        }

        // Inner (builder) lists first, then the outer status list.
        document.querySelectorAll('[data-tabs$="-builder"]').forEach(init);
        init(document.querySelector('[data-tabs="status"]'));
    })();
</script>

<?php get_footer(); ?>