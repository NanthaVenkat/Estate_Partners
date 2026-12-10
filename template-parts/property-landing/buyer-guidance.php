<?php
// ACF fields (group: "Project Page - Buyer Guidance")
$small       = get_field('buyerguidance_small_heading');
$heading     = get_field('buyerguidance_heading');
$text        = get_field('buyerguidance_text');
$factorsHead = get_field('buyerguidance_factors_heading');
$factors     = get_field('buyerguidance_factors') ?: array();
$formCode    = get_field('buyerguidance_form_shortcode');
$image       = get_field('buyerguidance_image');

// Plots use a 3-col grid on sm+ (6 factors), others use 2-col (4 factors) to preserve existing design.
$is_plots = is_page_template('page-plots.php');
$grid_class   = $is_plots ? 'grid grid-cols-2 sm:grid-cols-3' : 'grid grid-cols-2';
$h2_span      = $is_plots ? 'col-span-2 md:col-span-3' : 'col-span-2';
$form_span    = $is_plots ? 'col-span-2 sm:col-span-3' : 'col-span-2';

// Nothing to show until the ACF fields are filled in: render no empty section.
if (!$heading && !$formCode && !$factors) {
    return;
}
?>
    <!-- ======================= Need Guidence ======================= -->
    <section id="buyer-guidance" class="py-16 sm:py-20 lg:py-24 scroll-mt-24">
        <div class="container mx-auto text-center mb-6">
            <?php if ($small) : ?>
                <p class="section-eyebrow mb-3"><?php echo esc_html($small); ?></p>
            <?php endif; ?>
            <?php if ($heading) : ?>
                <h2 class="section-title"><?php echo esc_html($heading); ?></h2>
            <?php endif; ?>
            <?php if ($text) : ?>
                <p class="mt-4 max-w-4xl mx-auto text-body leading-relaxed"><?php echo esc_html($text); ?></p>
            <?php endif; ?>
        </div>
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">

            <div class="<?php echo esc_attr($grid_class); ?> bg-cream p-5 sm:p-8 rounded-2xl border border-[#B3814E80] gap-6">
                <?php if ($factorsHead) : ?>
                    <h2 class="text-gold font-prata text-xl lg:text-2xl font-semibold text-center <?php echo esc_attr($h2_span); ?>"><?php echo esc_html($factorsHead); ?></h2>
                <?php endif; ?>
                <?php foreach ($factors as $factor) : ?>
                    <div class="rounded-2xl border border-[#B3814E80] bg-white flex text-center flex-col gap-4 items-center text-navy p-4">
                        <?php if (!empty($factor['factor_icon'])) : ?>
                            <img src="<?php echo esc_url($factor['factor_icon']['url']); ?>" alt="" class="w-14 h-14">
                        <?php endif; ?>
                        <?php if (!empty($factor['factor_text'])) : ?>
                            <p><?php echo esc_html($factor['factor_text']); ?></p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
                <?php if ($formCode) : ?>
                    <div class="<?php echo esc_attr($form_span); ?>">
                        <?php echo do_shortcode($formCode); ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="reveal relative rounded-2xl overflow-hidden h-full min-h-[26.25rem] bg-cover bg-center" style="background-image: url('<?php echo $image ? esc_url($image['url']) : 'https://estatepartners.in/wp-content/uploads/2026/10/apartment-page-7.png'; ?>');">
                <!-- <img src="..." alt="" class="w-full h-full min-h-[26.25rem] object-cover" loading="lazy" /> -->
            </div>
        </div>
    </section>
