<?php
// ACF fields (group: "Project Page - Buyer Journey")
$small  = get_field('process_small_heading');
$heading = get_field('process_heading');
$text   = get_field('process_text');
$steps  = get_field('process_steps') ?: array();

// Nothing to show until the ACF fields are filled in: render no empty section.
if (!$heading && !$steps) {
    return;
}
?>
    <!-- ======================= PROCESS (Swiper) ======================= -->
    <section class="py-16 sm:py-20 lg:py-24">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="reveal text-center">
                <?php if ($small) : ?>
                    <p class="section-eyebrow mb-3"><?php echo esc_html($small); ?></p>
                <?php endif; ?>
                <?php if ($heading) : ?>
                    <h2 class="section-title"><?php echo esc_html($heading); ?></h2>
                <?php endif; ?>
                <?php if ($text) : ?>
                    <p class="mt-3 max-w-2xl mx-auto text-sm sm:text-base text-body"><?php echo esc_html($text); ?></p>
                <?php endif; ?>
            </div>

            <div class="swiper process-swiper mt-10 sm:mt-14" style="--swiper-theme-color:#b3814e;">
                <div class="swiper-wrapper">
                    <?php foreach ($steps as $i => $step) : ?>
                        <div class="swiper-slide hover:bg-brand-cream transform transition-all duration-300 !flex flex-col text-center !h-auto shadow-sm last:border-r-0 px-5 text-body">
                            <p class="text-xs font-bold tracking-[0.18em] text-navy"><?php echo esc_html(sprintf('STEP %d', $i + 1)); ?></p>
                            <span class="rounded-full inline-flex item-center justify-center p-3 bg-white shadow-sm w-14 h-14 mx-auto mt-4">
                                <?php if (!empty($step['step_icon'])) : ?>
                                    <img src="<?php echo esc_url($step['step_icon']['url']); ?>" alt="<?php echo esc_attr($step['step_title']); ?>" class="w-full h-full" loading="lazy" />
                                <?php endif; ?>
                            </span>
                            <?php if (!empty($step['step_title'])) : ?>
                                <h3 class="mt-4 text-sm font-bold uppercase tracking-wide text-navy"><?php echo esc_html($step['step_title']); ?></h3>
                            <?php endif; ?>
                            <?php if (!empty($step['step_text'])) : ?>
                                <p class="mt-3 text-sm leading-relaxed pb-3"><?php echo esc_html($step['step_text']); ?></p>
                            <?php endif; ?>
                            <div class="mt-auto border-b-2 border-navy h-2"></div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="swiper-pagination !static mt-8"></div>
            </div>
        </div>
    </section>
