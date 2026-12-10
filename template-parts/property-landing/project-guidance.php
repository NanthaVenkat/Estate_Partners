<?php
// ACF fields (group: "Project Page - Who Is It For")
$small      = get_field('guidance_small_heading');
$heading    = get_field('guidance_heading');
$cards      = get_field('guidance_cards') ?: array();
$image      = get_field('guidance_image');

// Page-specific spacing (plots uses gap-6, others gap-5) to preserve existing design.
$gap_class = is_page_template('page-plots.php') ? 'gap-6' : 'gap-5';

// Nothing to show until the ACF fields are filled in: render no empty section.
if (!$heading && !$cards) {
    return;
}
?>
    <!-- ======================= Need Guidence ======================= -->
    <section id="guidance" class="py-16 sm:py-20 lg:py-24 scroll-mt-24">

        <div class="container mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">
            <div class="flex <?php echo esc_attr($gap_class); ?> flex-col">
                <div class="container mx-auto mb-6">
                    <?php if ($small) : ?>
                        <p class="section-eyebrow mb-3"><?php echo esc_html($small); ?></p>
                    <?php endif; ?>
                    <?php if ($heading) : ?>
                        <h2 class="section-title"><?php echo esc_html($heading); ?></h2>
                    <?php endif; ?>
                </div>
                <?php foreach ($cards as $card) : ?>
                    <div class="w-full rounded-2xl shadow-lg flex gap-6 items-center p-4">
                        <?php if (!empty($card['card_icon'])) : ?>
                            <img src="<?php echo esc_url($card['card_icon']['url']); ?>" alt="<?php echo esc_attr($card['card_title']); ?>" class="w-16">
                        <?php endif; ?>
                        <div class="space-y-2">
                            <?php if (!empty($card['card_title'])) : ?>
                                <h3 class="font-semibold text-gold-dark text-lg"><?php echo esc_html($card['card_title']); ?></h3>
                            <?php endif; ?>
                            <?php if (!empty($card['card_text'])) : ?>
                                <p class="text-[#4D5461]"><?php echo esc_html($card['card_text']); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="reveal relative">
                <div class="rounded-2xl overflow-hidden">
                    <?php if ($image) : ?>
                        <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($heading); ?>" class="w-full h-full min-h-[26.25rem] object-cover" loading="lazy" />
                    <?php else : ?>
                        <img src="https://estatepartners.in/wp-content/uploads/2026/10/apartment-page-1.png" alt="<?php echo esc_attr($heading); ?>" class="w-full h-full min-h-[26.25rem] object-cover" loading="lazy" />
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </section>
