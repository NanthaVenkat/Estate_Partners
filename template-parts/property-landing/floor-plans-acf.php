<?php
// ACF fields (group: "Project Page - Floor Plans")
//
// One repeater covers both layouts:
// - Villas:     each unit is its own pill ("Villa 1", "Villa 2", ...).
// - Apartments: units that share a "Group" (e.g. "Executive Tower") are joined into
//               one pill with the group name and its units ("2 BHK | 3 BHK").
// Each unit then has its own plan tabs (size / facing) with one image each.
$heading = get_field('floorplans_heading');
$rows    = get_field('floorplans_units') ?: array();

// keep only units that have a label and at least one plan image
$units = array();
foreach ($rows as $row) {
    if (empty($row['unit_label'])) {
        continue;
    }
    $plans = array();
    foreach ((array) ($row['unit_plans'] ?? array()) as $plan) {
        if (!empty($plan['plan_image']['url'])) {
            $plans[] = $plan;
        }
    }
    if ($plans) {
        $units[] = array(
            'group' => trim((string) ($row['unit_group'] ?? '')),
            'label' => $row['unit_label'],
            'plans' => $plans,
        );
    }
}

// Nothing to show until the ACF fields are filled in: render no empty section.
if (!$units) {
    return;
}

// Join units that sit next to each other with the same group name.
$pills = array();
foreach ($units as $i => $unit) {
    $last = count($pills) - 1;
    if ($unit['group'] !== '' && $last >= 0 && $pills[$last]['group'] === $unit['group']) {
        $pills[$last]['units'][] = $i;
    } else {
        $pills[] = array('group' => $unit['group'], 'units' => array($i));
    }
}

$uid = 'fp-' . get_the_ID();
?>
<!-- ======================= Floor Plans ======================= -->
<section id="floor-plans" class="bg-cream py-16 sm:py-20 lg:py-24 scroll-mt-24">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-6xl">
        <h2 class="font-prata text-2xl sm:text-3xl text-navy text-center uppercase">
            <?php echo esc_html($heading ? $heading : __('Floor Layout Plans', 'vnktheme-textdomain')); ?>
        </h2>

        <!-- LEVEL 1: units -->
        <div role="tablist" data-fp-tabs aria-label="<?php esc_attr_e('Floor plan type', 'vnktheme-textdomain'); ?>"
            class="mt-8 flex sm:flex-wrap sm:justify-center gap-3 sm:gap-4 overflow-x-auto py-2 [scrollbar-width:none]">
            <?php foreach ($pills as $pill) : ?>
                <?php if ($pill['group'] !== '') : ?>
                    <!-- Grouped pill: the script sets data-active="true" when one of its tabs is selected -->
                    <div data-tab-group
                        class="group/g shrink-0 flex items-center gap-3 sm:gap-4 rounded-full border border-gold bg-white p-2 pl-6 sm:pl-8 data-[active=true]:bg-navy data-[active=true]:border-navy transition-colors">
                        <span class="text-sm font-medium text-gold-dark group-data-[active=true]/g:text-white"><?php echo esc_html($pill['group']); ?></span>
                        <div class="flex items-center rounded-full border border-gold group-data-[active=true]/g:border-white bg-white p-1">
                            <?php foreach ($pill['units'] as $n => $i) : ?>
                                <?php if ($n > 0) : ?>
                                    <span aria-hidden="true" class="w-px h-5 bg-gold/40"></span>
                                <?php endif; ?>
                                <button type="button" role="tab" id="tab-<?php echo esc_attr("$uid-$i"); ?>" aria-controls="<?php echo esc_attr("$uid-$i"); ?>" aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>"
                                    class="rounded-full px-5 sm:px-8 py-2.5 text-sm font-medium transition-colors text-gold-dark group-data-[active=true]/g:text-navy aria-selected:!bg-navy aria-selected:!text-white"><?php echo esc_html($units[$i]['label']); ?></button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php else : $i = $pill['units'][0]; ?>
                    <button type="button" role="tab" id="tab-<?php echo esc_attr("$uid-$i"); ?>" aria-controls="<?php echo esc_attr("$uid-$i"); ?>" aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>"
                        class="shrink-0 rounded-full border border-gray-200 bg-white shadow-sm px-8 sm:px-10 py-2.5 text-sm font-medium text-navy transition-colors aria-selected:bg-navy aria-selected:text-white aria-selected:border-navy"><?php echo esc_html($units[$i]['label']); ?></button>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>

        <?php foreach ($units as $i => $unit) :
            $unit_name = trim($unit['group'] . ' ' . $unit['label']);
        ?>
            <div role="tabpanel" id="<?php echo esc_attr("$uid-$i"); ?>" aria-labelledby="tab-<?php echo esc_attr("$uid-$i"); ?>" <?php echo 0 === $i ? '' : 'hidden'; ?>>

                <!-- LEVEL 2: plans for this unit -->
                <div role="tablist" data-fp-tabs aria-label="<?php echo esc_attr(sprintf(__('%s plans', 'vnktheme-textdomain'), $unit_name)); ?>"
                    class="mt-6 flex overflow-x-auto border-b border-gray-300 [scrollbar-width:none]">
                    <?php foreach ($unit['plans'] as $p => $plan) :
                        $label = !empty($plan['plan_label']) ? $plan['plan_label'] : $unit['label'];
                    ?>
                        <button type="button" role="tab" id="tab-<?php echo esc_attr("$uid-$i-$p"); ?>" aria-controls="<?php echo esc_attr("$uid-$i-$p"); ?>" aria-selected="<?php echo 0 === $p ? 'true' : 'false'; ?>"
                            class="flex-1 min-w-[10.625rem] px-3 py-3 text-xs text-body border-b-2 border-transparent -mb-px transition-colors aria-selected:border-gold aria-selected:text-navy aria-selected:font-semibold"><?php echo esc_html($label); ?></button>
                    <?php endforeach; ?>
                </div>

                <?php foreach ($unit['plans'] as $p => $plan) :
                    $img = $plan['plan_image'];
                    $alt = !empty($img['alt']) ? $img['alt'] : sprintf(__('%1$s floor plan, %2$s', 'vnktheme-textdomain'), $unit_name, !empty($plan['plan_label']) ? $plan['plan_label'] : '');
                ?>
                    <div role="tabpanel" id="<?php echo esc_attr("$uid-$i-$p"); ?>" aria-labelledby="tab-<?php echo esc_attr("$uid-$i-$p"); ?>" <?php echo 0 === $p ? '' : 'hidden'; ?>
                        class="relative mt-5 bg-white p-3 sm:p-6 rounded-sm">
                        <img src="<?php echo esc_url($img['url']); ?>" alt="<?php echo esc_attr(trim($alt, ', ')); ?>" class="mx-auto w-full max-w-4xl h-auto" loading="lazy" />
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<?php
// Tab script: printed once per page, even if the section is used twice.
if (empty($GLOBALS['ep_fp_tabs_script'])) :
    $GLOBALS['ep_fp_tabs_script'] = true;
?>
    <script>
        /* Floor plan tabs (nested). Uses [data-fp-tabs] so it never clashes with other tab scripts. */
        document.querySelectorAll('[data-fp-tabs]').forEach(function(list) {
            // Tabs may sit inside wrapper divs (grouped pills), so take every tab whose nearest list is this one.
            var tabs = Array.prototype.slice.call(list.querySelectorAll('[role=tab]')).filter(function(t) {
                return t.closest('[data-fp-tabs]') === list;
            });
            if (!tabs.length) return;

            function select(tab) {
                tabs.forEach(function(t) {
                    var on = t === tab;
                    t.setAttribute('aria-selected', on);
                    t.tabIndex = on ? 0 : -1;
                    var panel = document.getElementById(t.getAttribute('aria-controls'));
                    if (panel) panel.hidden = !on;
                });
                list.querySelectorAll('[data-tab-group]').forEach(function(g) {
                    g.setAttribute('data-active', g.contains(tab));
                });
            }

            tabs.forEach(function(tab, i) {
                tab.addEventListener('click', function() {
                    select(tab);
                });
                tab.addEventListener('keydown', function(e) {
                    var n = e.key === 'ArrowRight' ? i + 1 : e.key === 'ArrowLeft' ? i - 1 : null;
                    if (n === null) return;
                    var next = tabs[(n + tabs.length) % tabs.length];
                    next.focus();
                    select(next);
                    e.preventDefault();
                });
            });

            select(tabs.filter(function(t) {
                return t.getAttribute('aria-selected') === 'true';
            })[0] || tabs[0]);
        });
    </script>
<?php endif; ?>
