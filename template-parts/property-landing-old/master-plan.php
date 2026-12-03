<section id="about" class="py-16 sm:py-20 bg-[#FCF7F3] lg:py-24 scroll-mt-24">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="font-prata text-3xl sm:text-4xl text-[#302F5A] mt-2 mb-8">MASTER PLAN</h2>

        <div class="relative max-w-5xl mx-auto">
            <!-- Swiper Container -->
            <div class="swiper masterPlanSwiper rounded-2xl overflow-hidden shadow-sm border border-gold/30 bg-white">
                <div class="swiper-wrapper">
                    
                    <!-- Slide 1 -->
                    <div class="swiper-slide flex items-center justify-center p-4 sm:p-6">
                        <img src="https://estatepartners.in/wp-content/uploads/2026/10/plans-2.png" alt="Master Plan 1" class="mx-auto max-h-[38rem] w-auto object-contain" loading="lazy">
                    </div>

                    <!-- Slide 2 -->
                    <div class="swiper-slide flex items-center justify-center p-4 sm:p-6">
                        <img src="https://estatepartners.in/wp-content/uploads/2026/11/altitude-Master-Plan-02.webp" alt="Master Plan 2" class="mx-auto max-h-[38rem] w-auto object-contain" loading="lazy">
                    </div>

                </div>

                <!-- Navigation Arrows -->
                <div class="swiper-button-prev !text-[#302F5A] after:!text-xl bg-white/90 hover:bg-white !w-10 !h-10 rounded-full shadow-md transition"></div>
                <div class="swiper-button-next !text-[#302F5A] after:!text-xl bg-white/90 hover:bg-white !w-10 !h-10 rounded-full shadow-md transition"></div>

                <!-- Pagination Dots -->
                <div class="swiper-pagination !bottom-3"></div>
            </div>
        </div>
    </div>
</section>

<style>
    .masterPlanSwiper .swiper-pagination-bullet-active {
        background-color: #b3814e;
    }
</style>

<!-- Include Swiper JS & Initialize -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        new Swiper('.masterPlanSwiper', {
            loop: true,
            spaceBetween: 24,
            grabCursor: true,
            autoHeight: true,
            pagination: {
                el: '.masterPlanSwiper .swiper-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '.masterPlanSwiper .swiper-button-next',
                prevEl: '.masterPlanSwiper .swiper-button-prev',
            },
            keyboard: {
                enabled: true,
            },
        });
    });
</script>