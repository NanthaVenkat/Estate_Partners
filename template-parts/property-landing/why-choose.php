<?php
// ACF fields (group: "Project Page - Why Choose")
$small  = get_field('why_small_heading');
$heading = get_field('why_heading');
$text   = get_field('why_text');
$cards  = get_field('why_cards') ?: array();

// Nothing to show until the ACF fields are filled in: render no empty section.
if (!$heading && !$cards) {
    return;
}
?>
    <!-- ======================= WHY CHOOSE (Swiper) ======================= -->
    <section class="bg-brand-cream py-16 sm:py-20 lg:py-24">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <?php if ($small) : ?>
                <p class="section-eyebrow text-center mb-3"><?php echo esc_html($small); ?></p>
            <?php endif; ?>
            <?php if ($heading) : ?>
                <h2 class="reveal section-title text-center"><?php echo esc_html($heading); ?></h2>
            <?php endif; ?>
            <?php if ($text) : ?>
                <p class="reveal mt-3 text-center text-sm text-body"><?php echo esc_html($text); ?></p>
            <?php endif; ?>

            <div class="mt-10 sm:mt-12 !py-2" style="--swiper-theme-color:#b3814e;">
                <div class="grid smg:grid-cols-2 lg:grid-cols-3 gap-6">
                    <?php foreach ($cards as $card) : ?>
                        <article class="why-card group h-full rounded-2xl border border-ink-line bg-white p-7 text-body shadow-sm transition-colors duration-300 hover:bg-gold hover:border-gold hover:text-white hover:shadow-xl">
                            <?php if (!empty($card['card_icon'])) : ?>
                                <span class="w-16 h-16 rounded-full bg-gold-pale text-gold inline-flex items-center justify-center text-lg transition-colors group-hover:bg-white/20 group-hover:text-white">
                                    <img src="<?php echo esc_url($card['card_icon']['url']); ?>" alt="<?php echo esc_attr($card['card_title']); ?>" loading="lazy" />
                                </span>
                            <?php endif; ?>
                            <?php if (!empty($card['card_title'])) : ?>
                                <h3 class="mt-5 text-lg font-semibold text-navy transition-colors group-hover:text-white"><?php echo esc_html($card['card_title']); ?></h3>
                            <?php endif; ?>
                            <?php if (!empty($card['card_text'])) : ?>
                                <p class="mt-3 text-sm leading-relaxed"><?php echo esc_html($card['card_text']); ?></p>
                            <?php endif; ?>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>
