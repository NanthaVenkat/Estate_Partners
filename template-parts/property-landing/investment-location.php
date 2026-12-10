<?php
// ACF fields (group: "Project Page - Why Invest")
$heading   = get_field('invest_heading');
$text      = get_field('invest_text');
$image     = get_field('invest_image');
$left      = get_field('invest_left_points') ?: array();
$right     = get_field('invest_right_points') ?: array();

// Nothing to show until the ACF fields are filled in: render no empty section.
if (!$heading && !$text && !$left && !$right) {
    return;
}
?>
    <section id="invest" class="bg-brand-cream pt-16 sm:pt-20 overflow-hidden">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Heading -->
            <div class="text-center max-w-3xl mx-auto">
                <?php if ($heading) : ?>
                    <h2 class="section-title"><?php echo esc_html($heading); ?></h2>
                <?php endif; ?>
                <?php if ($text) : ?>
                    <p class="mt-4 text-sm sm:text-base leading-relaxed text-muted"><?php echo esc_html($text); ?></p>
                <?php endif; ?>
            </div>

            <!-- Woman in the middle, three points each side -->
            <div class="mt-10 lg:mt-12 grid lg:grid-cols-[1fr_auto_1fr] gap-x-10 gap-y-8 items-end">

                <!-- Image (first on mobile, centre on desktop) -->
                <div class="order-first lg:order-none lg:col-start-2 lg:row-start-1 flex justify-center self-end">
                    <?php if ($image) : ?>
                        <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($heading); ?>" class="max-w-[32.5rem] h-auto object-contain block" loading="lazy" />
                    <?php else : ?>
                        <img src="https://estatepartners.in/wp-content/uploads/2026/11/apartment-page-8.png" alt="<?php echo esc_attr($heading); ?>" class="max-w-[32.5rem] h-auto object-contain block" loading="lazy" />
                    <?php endif; ?>
                </div>

                <!-- LEFT column: text right-aligned, gold bar on the right. -->
                <ul class="lg:col-start-1 lg:row-start-1 grid sm:grid-cols-2 lg:grid-cols-1 gap-8 lg:gap-0 lg:self-stretch lg:flex lg:flex-col lg:justify-between lg:pt-2 space-y-6 pb-6 lg:pb-20">
                    <?php foreach ($left as $i => $point) : ?>
                        <li class="lg:self-end lg:mr-<?php echo $i === 0 ? '0' : ($i === 1 ? '9' : '12'); ?>">
                            <div class="lg:text-right border-l-4 lg:border-l-0 lg:border-r-4 border-gold pl-4 lg:pl-0 lg:pr-4 max-w-xs lg:ml-auto">
                                <?php if (!empty($point['left_title'])) : ?>
                                    <h3 class="font-semibold text-lg text-navy"><?php echo esc_html($point['left_title']); ?></h3>
                                <?php endif; ?>
                                <?php if (!empty($point['left_text'])) : ?>
                                    <p class="mt-2 text-xs leading-5 text-muted"><?php echo esc_html($point['left_text']); ?></p>
                                <?php endif; ?>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <!-- RIGHT column: text left-aligned, gold bar on the left -->
                <ul class="lg:col-start-3 lg:row-start-1 grid sm:grid-cols-2 lg:grid-cols-1 gap-8 lg:gap-0 lg:self-stretch lg:flex lg:flex-col lg:justify-between lg:pt-2 space-y-6 pb-16 sm:pb-20">
                    <?php foreach ($right as $i => $point) : ?>
                        <li class="lg:self-start lg:ml-<?php echo $i === 0 ? '0' : ($i === 1 ? '6' : '8'); ?>">
                            <div class="border-l-4 border-gold pl-4 max-w-xs">
                                <?php if (!empty($point['right_title'])) : ?>
                                    <h3 class="font-semibold text-lg text-navy"><?php echo esc_html($point['right_title']); ?></h3>
                                <?php endif; ?>
                                <?php if (!empty($point['right_text'])) : ?>
                                    <p class="mt-2 text-xs leading-5 text-muted"><?php echo esc_html($point['right_text']); ?></p>
                                <?php endif; ?>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>

            </div>
        </div>
    </section>

    <!-- ============ SECTION START ============ -->
