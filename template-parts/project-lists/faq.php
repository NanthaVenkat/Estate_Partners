<?php

/**
 * FAQ accordion, same design as template-parts/property-landing/faq.php,
 * but the questions are passed in. Args: faqs (rows with "q" and "a").
 *
 * @package EstatePartners
 */

if (! defined('ABSPATH')) {
    exit;
}
?>
<section class="bg-brand-cream py-16 sm:py-20">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="section-title text-center"><?php esc_html_e('FAQs', 'estatepartners'); ?></h2>
        <div class="mx-auto mt-10 max-w-5xl">
            <?php foreach ($args['faqs'] as $i => $faq) : ?>
                <details name="project-lists-faq" class="border-b border-[#d9cdbd]" <?php echo 0 === $i ? 'open' : ''; ?>>
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-6 py-5 font-medium text-navy sm:text-lg [&::-webkit-details-marker]:hidden">
                        <span><?php echo esc_html(($i + 1) . '. ' . $faq['q']); ?></span>
                        <span class="shrink-0 text-gold">
                            <span class="faq-plus"><i class="fa-solid fa-plus" aria-hidden="true"></i></span>
                            <span class="faq-minus"><i class="fa-solid fa-minus" aria-hidden="true"></i></span>
                        </span>
                    </summary>
                    <p class="pb-5 pl-5 pr-10 leading-relaxed text-body"><?php echo esc_html($faq['a']); ?></p>
                </details>
            <?php endforeach; ?>
        </div>
    </div>
</section>
