<?php
// ACF fields (group: "Project Page - Master Plan")
$heading = get_field('masterplan_heading');
$images = get_field('masterplan_images') ?: array();
?>
<section id="about" class="py-16 sm:py-20 bg-[#FCF7F3] lg:py-24 scroll-mt-24">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <?php if ($heading) : ?>
            <h2 class="font-prata text-3xl sm:text-4xl text-[#302F5A] mt-2 mb-8"><?php echo esc_html($heading); ?></h2>
        <?php endif; ?>

        <div class="relative max-w-5xl mx-auto">
            <?php if ($images) : ?>
                <!-- Swiper Container -->
                <div class="swiper masterPlanSwiper rounded-2xl overflow-hidden shadow-sm border border-gold/30 bg-white">
                    <div class="swiper-wrapper">
                        <?php foreach ($images as $img) : ?>
                            <?php if (!empty($img['plan_image'])) : ?>
                                <div class="swiper-slide flex items-center justify-center p-4 sm:p-6">
                                    <img src="<?php echo esc_url($img['plan_image']['url']); ?>" alt="<?php echo esc_attr($heading); ?>" class="mx-auto max-h-[38rem] w-auto object-contain" loading="lazy">
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>

                    <!-- Navigation Arrows -->
                    <div class="swiper-button-prev !text-[#302F5A] after:!text-xl bg-white/90 hover:bg-white !w-10 !h-10 rounded-full shadow-md transition"></div>
                    <div class="swiper-button-next !text-[#302F5A] after:!text-xl bg-white/90 hover:bg-white !w-10 !h-10 rounded-full shadow-md transition"></div>

                    <!-- Pagination Dots -->
                    <div class="swiper-pagination !bottom-3"></div>
                </div>
            <?php endif; ?>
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
