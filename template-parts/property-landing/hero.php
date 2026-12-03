<?php
// ACF fields (group: "Project Page - Hero & Feature Strip")
$bg        = get_field('hero_background');
$logo      = get_field('hero_logo');
$title     = get_field('hero_title');
$subtitle  = get_field('hero_subtitle');
$stats     = get_field('hero_stats') ?: array();
$cta       = get_field('hero_cta_text');
$f_title   = get_field('hero_form_title');
$f_text    = get_field('hero_form_text');
$f_code    = get_field('hero_form_shortcode');
$f_note    = get_field('hero_form_note');
$actions   = get_field('hero_actions') ?: array();
$features  = get_field('feature_strip') ?: array();
?>
<!-- ======================= HERO ======================= -->
<section class="relative isolate xl:pb-14">
    <div class="absolute inset-0 -z-10">
        <?php if ($bg) : ?>
            <img src="<?php echo esc_url($bg['url']); ?>" alt="<?php echo esc_attr($title); ?>" class="w-full h-full object-cover" />
        <?php endif; ?>
        <div class="absolute inset-0 bg-gradient-to-r from-[#131313]/80 via-[#131313]/50 to-[#131313]/20"></div>
    </div>
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-20 grid xl:grid-cols-[1.2fr_0.8fr] gap-10 items-center">
        <?php $is_plots_page = is_page_template('page-plots.php') || is_page_template('page-plots copy.php'); ?>

            <?php if (! $is_plots_page) : ?>
                <!-- 1st: Non page-plots.php (Light / White text) -->
                <div class="text-white">
                    <?php if ($logo) : ?>
                        <p class="font-prata text-3xl tracking-[0.3em] uppercase">
                            <img src="<?php echo esc_url($logo['url']); ?>" alt="<?php echo esc_attr($logo['alt'] ?? ''); ?>" class="h-14">
                        </p>
                    <?php endif; ?>

                    <?php if ($title) : ?>
                        <h1 class="font-prata text-3xl sm:text-4xl lg:text-5xl leading-tight mt-5"><?php echo esc_html($title); ?></h1>
                    <?php endif; ?>

                    <?php if ($subtitle) : ?>
                        <p class="mt-4 text-sm sm:text-base tracking-wide text-white/90"><?php echo esc_html($subtitle); ?></p>
                    <?php endif; ?>

                    <?php if ($stats) : $last = count($stats) - 1; ?>
                        <dl class="mt-8 flex flex-wrap gap-4">
                            <?php foreach ($stats as $i => $s) : ?>
                                <div class="<?php echo $i < $last ? 'border-r-2 border-white ' : ''; ?>px-4 text-center">
                                    <dt class="font-prata text-3xl sm:text-4xl"><?php echo esc_html($s['stat_value']); ?></dt>
                                    <dd class="text-xs text-white/80"><?php echo esc_html($s['stat_label']); ?></dd>
                                </div>
                            <?php endforeach; ?>
                        </dl>
                    <?php endif; ?>

                    <?php if ($cta) : ?>
                        <button type="button" class="js-open-enquiry-modal mt-8 inline-block bg-gold text-white text-base font-medium px-5 py-2 rounded-xl">
                            <span><?php echo esc_html($cta); ?></span>
                        </button>
                    <?php endif; ?>
                </div>
            <?php else : ?>
                <!-- 2nd: page-plots.php (Dark #302F5A text, dynamic ACF fields) -->
                <div class="text-[#302F5A]">
                    <?php if ($logo) : ?>
                        <p class="font-prata text-3xl tracking-[0.3em] uppercase"><img src="<?php echo esc_url($logo['url']); ?>" alt="<?php echo esc_attr($logo['alt'] ?? ''); ?>" class="h-14"></p>
                    <?php endif; ?>

                    <?php if ($title) : ?>
                        <h1 class="font-prata text-3xl sm:text-4xl lg:text-5xl leading-tight mt-5"><?php echo esc_html($title); ?></span>
                        </h1>
                    <?php endif; ?>

                    <?php if ($subtitle) : ?>
                        <p class="mt-4 text-sm sm:text-base font-medium tracking-wide text-[#302F5A]"><?php echo esc_html($subtitle); ?></p>
                    <?php endif; ?>

                    <?php if ($stats) : $last = count($stats) - 1; ?>
                        <dl class="mt-8 flex flex-wrap gap-4 text-[#302F5A]">
                            <?php foreach ($stats as $i => $s) : ?>
                                <div class="border-r-2 border-[#302F5A] px-4 text-center">
                                    <dt class="font-prata text-3xl sm:text-4xl"><?php echo esc_html($s['stat_value']); ?></dt>
                                    <dd class="text-xs font-medium text-[#292929]"><?php echo esc_html($s['stat_label']); ?></dd>
                                </div>
                            <?php endforeach; ?>
                        </dl>
                    <?php endif; ?>

                    <?php if ($cta) : ?>
                        <button
                            type="button"
                            class="js-open-enquiry-modal mt-8 inline-block bg-gold text-white text-base font-medium px-5 py-2 rounded-lg">
                            <span><?php echo esc_html($cta); ?></span>
                        </button>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

        <!-- Hero form -->
        <div id="enquire" class="bg-[#F0F6FB] rounded-xl shadow-xl p-6 sm:p-8 scroll-mt-28 max-w-lg mx-auto">
            <?php if ($f_title) : ?>
                <h2 class="font-prata text-2xl text-[#302F5A] text-center"><?php echo esc_html($f_title); ?></h2>
            <?php endif; ?>
            <?php if ($f_text) : ?>
                <p class="text-sm text-center mt-1 mb-5"><?php echo esc_html($f_text); ?></p>
            <?php endif; ?>

            <?php if ($f_code) echo do_shortcode($f_code); ?>

            <?php if ($f_note) : ?>
                <p class="mt-4 text-xs text-center text-[#444444]"><?php echo esc_html($f_note); ?></p>
            <?php endif; ?>

            <?php if ($actions) : ?>
                <div class="mt-4 grid grid-cols-3 gap-2 text-xs">
                    <?php foreach ($actions as $a) :
                        $link = $a['action_link'];
                        if (!$link) continue; ?>
                        <a href="<?php echo esc_url($link['url']); ?>" target="<?php echo esc_attr($link['target'] ?: '_self'); ?>"
                            class="rounded-md py-2 px-2 bg-white shadow-2xl flex items-center gap-3">
                            <?php if (!empty($a['action_icon'])) : ?>
                                <i class="<?php echo esc_attr($a['action_icon']); ?> bg-[#302F5A] rounded-full p-2 text-white"></i>
                            <?php endif; ?>
                            <?php echo esc_html($link['title']); ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php if ($features) : $total = count($features); ?>
    <!-- Feature strip -->
    <section class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10 xl:-mt-18 py-12 xl:py-0">
        <ul class="bg-white rounded-xl xl:rounded-full shadow-lg border border-ink-line grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 p-5 text-center text-base">
            <?php foreach ($features as $i => $f) :
                // divider lines: on each breakpoint, no line after the last item of a row or after the very last item
                $is_last = ($i === $total - 1);
                $b_base  = (!$is_last && $i % 2 === 0) ? 'border-r-1'    : 'border-r-0';
                $b_md    = (!$is_last && $i % 3 !== 2) ? 'md:border-r-1' : 'md:border-r-0';
                $b_lg    = (!$is_last && $i % 6 !== 5) ? 'lg:border-r-1' : 'lg:border-r-0';
            ?>
                <li class="flex flex-col items-center gap-2 border-[#19124B] <?php echo $b_base . ' ' . $b_md . ' ' . $b_lg; ?> px-3">
                    <?php if (!empty($f['feature_icon'])) : ?>
                        <img src="<?php echo esc_url($f['feature_icon']['url']); ?>" alt="" class="w-14 h-14">
                    <?php endif; ?>
                    <?php echo esc_html($f['feature_text']); ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>
<?php endif; ?>