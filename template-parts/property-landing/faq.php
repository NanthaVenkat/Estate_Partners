<?php
// ACF fields (group: "Project Page - FAQ")
$td        = isset($td) ? $td : 'vnktheme-textdomain';
$container = isset($container) ? $container : 'container mx-auto px-4 sm:px-6 lg:px-8';

$faq_heading = get_field('faq_heading');
$faq_rows    = get_field('faqs') ?: array();

// keep only rows that have a question and an answer
$faqs = array();
foreach ($faq_rows as $row) {
    if (!empty($row['question']) && !empty($row['answer'])) {
        $faqs[] = array('q' => $row['question'], 'a' => $row['answer']);
    }
}

if ($faqs) : 
// Nothing to show until the ACF fields are filled in: render no empty section.
if (!$faq_rows) {
    return;
}
?>
    <!-- ======================= FAQ ======================= -->
    <section class="bg-brand-cream py-16 sm:py-20">
        <div class="<?php echo esc_attr($container); ?>">
            <h2 class="reveal section-title text-center">
                <?php echo esc_html($faq_heading ? $faq_heading : __('FAQs', $td)); ?>
            </h2>

            <div class="reveal mt-10 max-w-3xl mx-auto">
                <?php foreach ($faqs as $i => $faq) : ?>
                    <details name="project-faq" class="border-b border-[#d9cdbd]" <?php echo 0 === $i ? 'open' : ''; ?>>
                        <summary class="flex items-center justify-between gap-6 cursor-pointer list-none py-5 text-navy font-medium [&::-webkit-details-marker]:hidden">
                            <span><?php echo esc_html(($i + 1) . '. ' . $faq['q']); ?></span>
                            <span class="shrink-0 text-gold">
                                <span class="faq-plus"><i class="fa-solid fa-plus" aria-hidden="true"></i></span>
                                <span class="faq-minus"><i class="fa-solid fa-minus" aria-hidden="true"></i></span>
                            </span>
                        </summary>
                        <p class="pb-5 pr-10 pl-5 text-sm leading-relaxed text-body"><?php echo nl2br(esc_html($faq['a'])); ?></p>
                    </details>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>