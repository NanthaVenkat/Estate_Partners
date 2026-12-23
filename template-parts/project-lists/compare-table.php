<?php

/**
 * One comparison table. A row with no value for any project is left out, and so is an empty table.
 *
 * Args:
 *   title    (string)
 *   intro    (string)
 *   rows     (array)  ep_project_data() key => row label.
 *   projects (array)  Selected projects.
 *
 * @package EstatePartners
 */

if (! defined('ABSPATH')) {
    exit;
}

$projects = $args['projects'];
$rows     = array_filter($args['rows'], function ($key) use ($projects) {
    return (bool) array_filter(wp_list_pluck($projects, $key));
}, ARRAY_FILTER_USE_KEY);

if (! $rows) {
    return;
}

$empty = EP_COMPARE_MAX - count($projects);
$cell  = 'border-l border-gold/50 px-4 py-5 align-top xl:px-8 xl:py-[1.375rem] 2xl:px-12';
?>
<section class="mt-8 rounded-xl border border-gold/50 bg-cream p-4 sm:p-6 xl:mt-14 xl:p-9">
    <h3 class="text-xl font-semibold leading-[1.4] text-gold sm:text-[1.625rem]"><?php echo esc_html($args['title']); ?></h3>
    <p class="mt-1 text-sm leading-[1.4] text-[#404042] sm:text-lg"><?php echo esc_html($args['intro']); ?></p>

    <div class="mt-5 overflow-x-auto rounded-xl border border-gold/50 bg-white xl:mt-8" tabindex="0" role="region" aria-label="<?php echo esc_attr($args['title']); ?>">
        <table class="w-full table-fixed text-left text-sm text-[#404042] leading-[1.4] xl:min-w-0! xl:text-lg 2xl:text-xl" style="min-width: <?php echo 8 + 10 * count($projects); ?>rem">
            <colgroup>
                <col class="w-32 xl:w-[17.8%]">
                <?php foreach ($projects as $project) : ?><col><?php endforeach; ?>
                <?php for ($i = 0; $i < $empty; $i++) : ?><col class="max-xl:hidden"><?php endfor; ?>
            </colgroup>
            <!-- Wide screens already show the names in the cards above. -->
            <thead class="xl:sr-only">
                <tr>
                    <th scope="col" class="sticky left-0 bg-white px-4 py-3"><span class="sr-only"><?php esc_html_e('Feature', 'estatepartners'); ?></span></th>
                    <?php foreach ($projects as $project) : ?>
                        <th scope="col" class="border-l border-gold/50 px-4 py-3 font-semibold text-gold-dark"><?php echo esc_html($project['name']); ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $key => $label) : ?>
                    <tr class="*:border-t *:border-gold/50 xl:first:*:border-t-0">
                        <th scope="row" class="sticky left-0 z-[1] bg-white px-4 py-5 align-top font-medium text-navy xl:px-8 2xl:px-12 xl:py-[1.375rem]"><?php echo esc_html($label); ?></th>
                        <?php foreach ($projects as $project) : ?>
                            <td class="<?php echo esc_attr($cell); ?>">
                                <?php if (is_array($project[$key]) && $project[$key]) : ?>
                                    <ul class="flex flex-wrap gap-2">
                                        <?php foreach ($project[$key] as $item) : ?>
                                            <li class="rounded-full border border-gold/50 px-3.5 py-1.5 text-xs font-medium"><?php echo esc_html($item); ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php elseif ($project[$key]) : ?>
                                    <?php echo esc_html($project[$key]); ?>
                                <?php else : ?>
                                    <span aria-hidden="true">-</span><span class="sr-only"><?php esc_html_e('Not available', 'estatepartners'); ?></span>
                                <?php endif; ?>
                            </td>
                        <?php endforeach; ?>
                        <?php for ($i = 0; $i < $empty; $i++) : ?><td class="<?php echo esc_attr($cell); ?> max-xl:hidden"></td><?php endfor; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
