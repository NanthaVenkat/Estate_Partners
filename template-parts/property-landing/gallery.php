<?php
// ACF fields (group: "Project Page - Gallery")
$small  = get_field('gallery_small_heading');
$heading = get_field('gallery_heading');
$images = get_field('gallery_images') ?: array();

// Nothing to show until the ACF fields are filled in: render no empty section.
if (!$images) {
    return;
}
?>
    <!-- ======================= GALLERY ======================= -->
    <section id="gallery" class="py-16 sm:py-20 scroll-mt-28">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <?php if ($small) : ?>
                    <p class="section-eyebrow"><?php echo esc_html($small); ?></p>
                <?php endif; ?>
                <?php if ($heading) : ?>
                    <h2 class="section-title mt-2"><?php echo esc_html($heading); ?></h2>
                <?php endif; ?>
            </div>
            <?php if ($images) : ?>
                <div class="swiper apartment-gallery-swiper mt-10" style="--swiper-theme-color:#b3814e;">
                    <div class="swiper-wrapper">
                        <?php foreach ($images as $img) : ?>
                            <?php if (!empty($img['gallery_image'])) : ?>
                                <div class="swiper-slide !h-auto">
                                    <img src="<?php echo esc_url($img['gallery_image']['url']); ?>" alt="<?php echo esc_attr($heading); ?>" class="rounded-2xl w-full aspect-[4/2] object-cover" loading="lazy" />
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                    <div class="swiper-pagination !static mt-8"></div>
                </div>
            <?php endif; ?>
        </div>
    </section>
