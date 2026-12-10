<?php
// ACF fields (group: "Project Page - Location Advantage")
$image     = get_field('location_image');
$small     = get_field('location_small_heading');
$heading   = get_field('location_heading');
$scores    = get_field('location_scores') ?: array();

// Nothing to show until the ACF fields are filled in: render no empty section.
if (!$heading && !$scores) {
    return;
}
?>
    <section id="location-advantage" class="py-12 sm:py-16">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-[0.8fr_1.2fr] gap-8 lg:gap-12 items-stretch">

                <!-- Image: stretches to the height of the content column -->
                <div class="rounded-3xl overflow-hidden min-h-[20rem] lg:min-h-0">
                    <?php if ($image) : ?>
                        <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($heading); ?>" class="w-full h-full object-cover" loading="lazy" />
                    <?php else : ?>
                        <img src="https://estatepartners.in/wp-content/uploads/2026/11/aara-enclave-16.png" alt="<?php echo esc_attr($heading); ?>" class="w-full h-full object-cover" loading="lazy" />
                    <?php endif; ?>
                </div>

                <!-- Content -->
                <div class="flex flex-col justify-center lg:py-8">
                    <?php if ($small) : ?>
                        <p class="section-eyebrow"><?php echo esc_html($small); ?></p>
                    <?php endif; ?>
                    <?php if ($heading) : ?>
                        <h2 class="font-prata text-2xl sm:text-3xl text-navy mt-2"><?php echo esc_html($heading); ?></h2>
                    <?php endif; ?>

                    <?php if ($scores) : ?>
                        <ul class="mt-8 grid grid-cols-2 sm:grid-cols-3 gap-x-8 gap-y-10">
                            <?php foreach ($scores as $score) : ?>
                                <?php
                                $value  = !empty($score['score_value']) ? (int) $score['score_value'] : 0;
                                $width  = max(0, min(100, $value * 10)) . '%';
                                $label  = $value . ' out of 10';
                                ?>
                                <li>
                                    <?php if (!empty($score['score_icon'])) : ?>
                                        <span class="w-12 h-12"><img src="<?php echo esc_url($score['score_icon']['url']); ?>" alt=""></span>
                                    <?php endif; ?>
                                    <?php if (!empty($score['score_title'])) : ?>
                                        <h3 class="mt-3 font-semibold text-navy"><?php echo esc_html($score['score_title']); ?></h3>
                                    <?php endif; ?>
                                    <?php if (!empty($score['score_title'])) : ?>
                                        <p class="mt-3 text-navy"><span class="text-2xl font-bold"><?php echo esc_html($value); ?></span><span class="text-lg font-medium text-navy/70">/10</span></p>
                                    <?php endif; ?>
                                    <div class="mt-2 h-1.5 rounded-full bg-gray-200 overflow-hidden" role="img" aria-label="<?php echo esc_attr($label); ?>">
                                        <div class="h-full rounded-full bg-navy" style="width:<?php echo esc_attr($width); ?>"></div>
                                    </div>
                                    <?php if (!empty($score['score_desc'])) : ?>
                                        <p class="mt-4 text-sm leading-5 text-[#4D5461]"><?php echo esc_html($score['score_desc']); ?></p>
                                    <?php endif; ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
    <!-- ============ SECTION END ============ -->
