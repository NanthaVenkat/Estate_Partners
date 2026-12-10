<?php
// ACF fields (group: "Project Page - Supported By")
$heading = get_field('supportedby_heading');
$small   = get_field('supportedby_small_heading');
$images  = get_field('supportedby_images') ?: array();

// Nothing to show until the ACF fields are filled in: render no empty section.
if (!$images) {
    return;
}
?>
    <!-- Supported By -->
    <section id="supported-by" class="pb-16 sm:pb-20 lg:pb-24 scroll-mt-24">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 ">

            <div class="reveal text-center mb-6 sm:text-lg text-body">
                <?php if ($small) : ?>
                    <p class="section-eyebrow mb-3"><?php echo esc_html($small); ?></p>
                <?php endif; ?>
                <?php if ($heading) : ?>
                    <h2 class="section-title"><?php echo esc_html($heading); ?></h2>
                <?php endif; ?>
            </div>

            <div class="flex flex-wrap justify-center gap-6">
                <?php foreach ($images as $img) : ?>
                    <?php if (!empty($img['supportedby_image'])) : ?>
                        <img src="<?php echo esc_url($img['supportedby_image']['url']); ?>" alt="<?php echo esc_attr($heading); ?>" class="h-16 mx-auto">
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>

        </div>
    </section>
