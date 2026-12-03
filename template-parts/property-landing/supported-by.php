<?php
// ACF fields (group: "Project Page - Supported By")
$heading = get_field('supportedby_heading');
$small   = get_field('supportedby_small_heading');
$images  = get_field('supportedby_images') ?: array();
?>
    <!-- Supported By -->
    <section id="about" class="pb-16 sm:pb-20 lg:pb-24 scroll-mt-24">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 ">

            <div class="reveal text-center mb-6 sm:text-lg text-[#444444]">
                <?php if ($small) : ?>
                    <p class="text-gold font-bold uppercase tracking-[0.18em] text-sm mb-3"><?php echo esc_html($small); ?></p>
                <?php endif; ?>
                <?php if ($heading) : ?>
                    <h2 class="font-prata text-[#302F5A] text-3xl sm:text-4xl leading-tight"><?php echo esc_html($heading); ?></h2>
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
