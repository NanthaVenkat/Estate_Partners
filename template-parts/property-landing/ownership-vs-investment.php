<?php
// ACF fields (group: "Project Page - Ownership vs Investment")
// Template parts don't see the including page's variables, so set the container here.
$container  = isset($container) ? $container : 'container mx-auto px-4 sm:px-6 lg:px-8';
$small     = get_field('ownership_small_heading');
$heading    = get_field('ownership_heading');
$text       = get_field('ownership_text');
$card1Head  = get_field('ownership_card1_heading');
$card1Items = get_field('ownership_card1_items') ?: array();
$card2Head  = get_field('ownership_card2_heading');
$card2Items = get_field('ownership_card2_items') ?: array();

// Nothing to show until the ACF fields are filled in: render no empty section.
if (!$heading && !$card1Items && !$card2Items) {
    return;
}
?>
    <section class="py-16 sm:py-20 lg:py-24 bg-cream">
        <div class="<?php echo esc_attr($container); ?>">
            <?php if ($small) : ?>
                <p class="section-eyebrow text-center mb-3"><?php echo esc_html($small); ?></p>
            <?php endif; ?>
            <?php if ($heading) : ?>
                <h2 class="reveal section-title text-center"><?php echo esc_html($heading); ?></h2>
            <?php endif; ?>
            <?php if ($text) : ?>
                <p class="reveal mt-3 text-center text-sm text-body"><?php echo esc_html($text); ?></p>
            <?php endif; ?>

            <!-- Cards Container -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto text-left mt-6">

                <!-- Card 1: Navy Header -->
                <div class="bg-navy p-4 sm:p-5 rounded-2xl shadow-sm flex flex-col">
                    <!-- Header -->
                    <div class="flex items-center space-x-3.5 mb-4 px-2 pt-1">
                        <div class="w-10 h-10 rounded-full bg-white flex items-center justify-center shrink-0 shadow-sm">
                            <i class="fa-solid fa-house text-navy text-base"></i>
                        </div>
                        <h3 class="text-white font-bold text-base sm:text-lg tracking-wider uppercase"><?php echo esc_html($card1Head ?: 'BUILD YOUR HOME'); ?></h3>
                    </div>

                    <!-- Inner White Card Content -->
                    <div class="bg-white rounded-xl overflow-hidden divide-y divide-gold border border-gold flex-1">
                        <?php foreach ($card1Items as $item) : ?>
                            <?php if (!empty($item['card1_item'])) : ?>
                                <div class="flex items-start space-x-3.5 p-4 sm:p-4.5">
                                    <i class="fa-solid fa-circle-check text-gold text-base mt-0.5 shrink-0"></i>
                                    <span class="text-xs sm:text-sm text-gray-700 font-medium leading-snug"><?php echo esc_html($item['card1_item']); ?></span>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Card 2: Gold Header -->
                <div class="bg-gold p-4 sm:p-5 rounded-2xl shadow-sm flex flex-col">
                    <!-- Header -->
                    <div class="flex items-center space-x-3.5 mb-4 px-2 pt-1">
                        <div class="w-10 h-10 rounded-full bg-white flex items-center justify-center shrink-0 shadow-sm">
                            <i class="fa-solid fa-hand-holding-dollar text-gold text-base"></i>
                        </div>
                        <h3 class="text-white font-bold text-base sm:text-lg tracking-wider uppercase"><?php echo esc_html($card2Head ?: 'INVEST FOR FUTURE'); ?></h3>
                    </div>

                    <!-- Inner White Card Content -->
                    <div class="bg-white rounded-xl overflow-hidden divide-y divide-gold border border-gold flex-1">
                        <?php foreach ($card2Items as $item) : ?>
                            <?php if (!empty($item['card2_item'])) : ?>
                                <div class="flex items-start space-x-3.5 p-4 sm:p-4.5">
                                    <i class="fa-solid fa-circle-check text-gold text-base mt-0.5 shrink-0"></i>
                                    <span class="text-xs sm:text-sm text-gray-700 font-medium leading-snug"><?php echo esc_html($item['card2_item']); ?></span>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>

            </div>
        </div>
    </section>
