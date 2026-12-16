<?php
// ACF fields (group: "Project Page - Specifications")
// Collapsible specifications table. The open/close toggle is in assets/js/main.js
// (#accordionHeader / #specificationsBody / #chevronIcon) and the animation CSS in
// template-parts/property-landing/styles.php, so use this section once per page.
$small   = get_field('specs_small_heading');
$heading = get_field('specs_heading');
$title   = get_field('specs_accordion_title');
$rows    = get_field('specs_sections') ?: array();

// keep only groups that have at least one filled row
$sections = array();
foreach ($rows as $row) {
    $items = array();
    foreach ((array) ($row['section_rows'] ?? array()) as $item) {
        if (!empty($item['row_label']) || !empty($item['row_value'])) {
            $items[] = $item;
        }
    }
    if ($items) {
        $sections[] = array('title' => $row['section_title'] ?? '', 'rows' => $items);
    }
}

// Nothing to show until the ACF fields are filled in: render no empty section.
if (!$sections) {
    return;
}
?>
<!-- ======================= Specifications ======================= -->
<section id="specifications" class="py-16 sm:py-20 scroll-mt-24">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-5xl text-center">
        <?php if ($small) : ?>
            <p class="section-eyebrow mb-3"><?php echo esc_html($small); ?></p>
        <?php endif; ?>
        <?php if ($heading) : ?>
            <h2 class="section-title mt-2 mb-6"><?php echo esc_html($heading); ?></h2>
        <?php endif; ?>

        <div class="w-full bg-white rounded-lg shadow-sm overflow-hidden border border-[#B3814E80] text-left">

            <!-- Header bar (accordion trigger) -->
            <button id="accordionHeader" type="button"
                class="w-full bg-[#28284c] text-white py-3.5 px-6 flex items-center justify-between cursor-pointer transition-colors focus:outline-none"
                aria-expanded="true" aria-controls="specificationsBody">
                <span class="w-4"></span>
                <span class="text-base sm:text-lg font-bold tracking-wide"><?php echo esc_html($title ? $title : __('Specifications', 'vnktheme-textdomain')); ?></span>
                <i id="chevronIcon" class="fa-solid fa-caret-down text-base chevron-icon" aria-hidden="true"></i>
            </button>

            <!-- Collapsible body -->
            <div id="specificationsBody" class="accordion-content p-3 sm:p-4 bg-white">
                <div class="border border-[#B3814E80] rounded-md overflow-hidden text-sm sm:text-base">
                    <?php foreach ($sections as $s => $section) :
                        $is_last = $s === count($sections) - 1;
                    ?>
                        <?php if ($section['title']) : ?>
                            <div class="bg-cream py-2.5 px-4 text-center font-bold text-navy tracking-wider text-xs sm:text-sm border-b border-[#B3814E80] uppercase">
                                <?php echo esc_html($section['title']); ?>
                            </div>
                        <?php endif; ?>

                        <div class="divide-y divide-[#B3814E80] <?php echo $is_last ? '' : 'border-b border-[#B3814E80]'; ?>">
                            <?php foreach ($section['rows'] as $item) : ?>
                                <div class="grid grid-cols-1 md:grid-cols-12">
                                    <div class="md:col-span-4 p-2.5 sm:p-3 md:text-right font-bold text-navy md:border-r border-[#B3814E80] flex items-center md:justify-end bg-white">
                                        <?php echo esc_html($item['row_label'] ?? ''); ?>
                                    </div>
                                    <div class="md:col-span-8 p-2.5 sm:p-3 text-body bg-white flex items-center">
                                        <?php echo esc_html($item['row_value'] ?? ''); ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>
