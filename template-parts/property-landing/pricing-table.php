<?php
// ACF fields (group: "Project Page - Pricing / Configuration")
// One or more price tables (e.g. "Executive" + "Signature" towers, or one
// "Configuration" table for villas). Each table has up to 5 columns: a column
// shows when its header is filled in.
$small   = get_field('pricing_small_heading');
$heading = get_field('pricing_heading');
$rows    = get_field('pricing_tables') ?: array();

$col_keys = array('col_1', 'col_2', 'col_3', 'col_4', 'col_5');

$tables = array();
foreach ($rows as $row) {
    $head = (array) ($row['table_headers'] ?? array());

    // columns = every header that is filled in
    $cols = array();
    foreach ($col_keys as $key) {
        if (!empty($head[$key])) {
            $cols[$key] = $head[$key];
        }
    }

    $body = array();
    foreach ((array) ($row['table_rows'] ?? array()) as $tr) {
        $cells = array();
        foreach (array_keys($cols) as $key) {
            $cells[] = isset($tr[$key]) ? $tr[$key] : '';
        }
        if (array_filter($cells, 'strlen')) {
            $body[] = $cells;
        }
    }

    if ($cols && $body) {
        $tables[] = array('title' => $row['table_heading'] ?? '', 'cols' => $cols, 'rows' => $body);
    }
}

// Nothing to show until the ACF fields are filled in: render no empty section.
if (!$tables) {
    return;
}
?>
<!-- ======================= Pricing / Configuration ======================= -->
<section id="pricing" class="py-16 sm:py-20 scroll-mt-24">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <?php if ($small || $heading) : ?>
            <div class="text-center">
                <?php if ($small) : ?>
                    <p class="section-eyebrow mb-3"><?php echo esc_html($small); ?></p>
                <?php endif; ?>
                <?php if ($heading) : ?>
                    <h2 class="section-title mt-2"><?php echo esc_html($heading); ?></h2>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="mx-auto max-w-5xl mt-10 grid gap-8">
            <?php foreach ($tables as $table) : ?>
                <div class="text-center">
                    <?php if ($table['title']) : ?>
                        <h3 class="section-title mt-2 mb-6"><?php echo esc_html($table['title']); ?></h3>
                    <?php endif; ?>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm border border-ink-line rounded-xl overflow-hidden">
                            <thead class="bg-navy text-white">
                                <tr>
                                    <?php foreach ($table['cols'] as $col) : ?>
                                        <th scope="col" class="px-4 py-3 uppercase"><?php echo esc_html($col); ?></th>
                                    <?php endforeach; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $single = count($table['rows']) === 1;
                                foreach ($table['rows'] as $r => $cells) :
                                    $cream = $single || $r % 2 === 1;
                                ?>
                                    <tr class="border-t border-ink-line <?php echo $cream ? 'bg-brand-cream' : ''; ?>">
                                        <?php foreach ($cells as $cell) : ?>
                                            <td class="px-4 py-3"><?php echo esc_html($cell); ?></td>
                                        <?php endforeach; ?>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
