<?php
// ACF fields (group: "Project Page - Location Benefits")
$heading = get_field('locationbenefits_heading');
$text   = get_field('locationbenefits_text');
$mapUrl = get_field('locationbenefits_map_url');
?>
    <section class="text-center">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-5xl">
            <?php if ($heading) : ?>
                <h2 class="reveal font-prata text-[#302F5A] text-3xl sm:text-4xl leading-tight text-center"><?php echo esc_html($heading); ?></h2>
            <?php endif; ?>
            <?php if ($text) : ?>
                <p class="reveal mt-3 text-center text-sm text-[#444444]"><?php echo esc_html($text); ?></p>
            <?php endif; ?>
        </div>

        <?php if ($mapUrl) : ?>
            <iframe src="<?php echo esc_url($mapUrl); ?>" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin" class="block w-full h-[20rem] sm:h-[26.25rem] lg:h-[32.5rem] border-0 mt-6"></iframe>
        <?php endif; ?>
    </section>
