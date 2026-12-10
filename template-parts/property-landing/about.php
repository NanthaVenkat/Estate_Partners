<?php
// ACF fields (group: "Project Page - About")
$image     = get_field('about_image');
$small     = get_field('about_small_heading');
$heading   = get_field('about_heading');
$text      = get_field('about_text');
$button    = get_field('about_button_text');

// Nothing to show until the ACF fields are filled in: render no empty section.
if (!$heading && !$text) {
    return;
}
?>
    <!-- ======================= About ======================= -->
    <section id="about" class="py-16 sm:py-20 lg:py-24 scroll-mt-24">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">
            <div class="reveal relative order-2 lg:order-1">
                <div class="rounded-2xl overflow-hidden">
                    <?php if ($image) : ?>
                        <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($heading); ?>" class="w-full min-h-[26.25rem] sm:min-h-[32.5rem]" loading="lazy" />
                    <?php else : ?>
                        <img src="https://estatepartners.in/wp-content/uploads/2026/10/apartment-page-14.png" alt="<?php echo esc_attr($heading); ?>" class="w-full min-h-[26.25rem] sm:min-h-[32.5rem]" loading="lazy" />
                    <?php endif; ?>
                </div>
            </div>

            <div class="reveal order-1 lg:order-2 sm:text-lg text-body">
                <?php if ($small) : ?>
                    <p class="section-eyebrow mb-3"><?php echo esc_html($small); ?></p>
                <?php endif; ?>
                <?php if ($heading) : ?>
                    <h2 class="section-title"><?php echo esc_html($heading); ?></h2>
                <?php endif; ?>
                <?php if ($text) : ?>
                    <?php echo wp_kses_post($text); ?>
                <?php endif; ?>
                <?php if ($button) : ?>
                    <button
                        type="button"
                        class="js-open-enquiry-modal mt-8 inline-flex items-center gap-2 bg-gold hover:bg-gold text-white font-semibold px-7 py-3.5 rounded-lg transition-colors">
                        <span><?php echo esc_html($button); ?></span>
                        <i class="fa-solid fa-arrow-right text-sm"></i>
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </section>
