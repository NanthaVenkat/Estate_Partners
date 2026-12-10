<?php
// ACF fields (group: "Project Page - Amenities")
$small  = get_field('amenities_small_heading');
$heading = get_field('amenities_heading');
$items  = get_field('amenities_items') ?: array();

// Nothing to show until the ACF fields are filled in: render no empty section.
if (!$heading && !$items) {
    return;
}
?>
    <!-- ======================= AMENITIES ======================= -->
    <section id="amenities" class="bg-white py-16 sm:py-20 scroll-mt-28">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <?php if ($small) : ?>
                    <p class="section-eyebrow"><?php echo esc_html($small); ?></p>
                <?php endif; ?>
                <?php if ($heading) : ?>
                    <h2 class="section-title mt-2"><?php echo esc_html($heading); ?></h2>
                <?php endif; ?>
            </div>
            <?php if ($items) : ?>
                <ul class="mt-10 grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-5 text-muted text-center text-lg font-medium">
                    <?php foreach ($items as $item) : ?>
                        <li class="rounded-2xl border-1 border-[#B3814E33] p-5 flex flex-col items-center gap-4">
                            <?php if (!empty($item['item_icon'])) : ?>
                                <img src="<?php echo esc_url($item['item_icon']['url']); ?>" alt="" class="w-16 h-16">
                            <?php endif; ?>
                            <?php if (!empty($item['item_text'])) : ?>
                                <?php echo esc_html($item['item_text']); ?>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </section>
