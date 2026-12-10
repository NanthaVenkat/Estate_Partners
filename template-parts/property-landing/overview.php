<?php
// ACF fields (group: "Project Page - Overview")
$o_title = get_field('overview_title');
$o_text  = get_field('overview_text');
$o_cards = get_field('overview_cards') ?: array();

// Nothing to show until the ACF fields are filled in: render no empty section.
if (!$o_title && !$o_cards) {
    return;
}
?>

<!-- ======================= OVERVIEW ======================= -->
<section id="overview" class="py-16 sm:py-20 scroll-mt-28">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto">
            <?php if ($o_title) : ?>
                <h2 class="section-title"><?php echo esc_html($o_title); ?></h2>
            <?php endif; ?>
            <?php if ($o_text) : ?>
                <p class="mt-4 max-w-4xl mx-auto text-navy leading-relaxed"><?php echo esc_html($o_text); ?></p>
            <?php endif; ?>
        </div>

        <?php if ($o_cards) : ?>
            <div class="mt-10 grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-5 text-base text-muted text-center">
                <?php foreach ($o_cards as $card) : ?>
                    <div class="bg-brand-cream border border-gold/30 rounded-2xl p-5">
                        <?php if (!empty($card['card_icon'])) : ?>
                            <img src="<?php echo esc_url($card['card_icon']['url']); ?>" alt="" class="w-14 h-14 mx-auto mb-4">
                        <?php endif; ?>
                        <?php if (!empty($card['card_heading'])) : ?>
                            <h3 class="text-lg text-gold-dark font-medium"><?php echo esc_html($card['card_heading']); ?></h3>
                        <?php endif; ?>
                        <?php if (!empty($card['card_text'])) : ?>
                            <p class="mt-2"><?php echo esc_html($card['card_text']); ?></p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>