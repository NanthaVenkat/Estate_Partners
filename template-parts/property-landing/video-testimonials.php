<?php
// ACF fields (group: "Project Page - Video Testimonials")
// The swiper is started by assets/js/main.js (.testimonials-video-swiper).
$small   = get_field('videotestimonials_small_heading');
$heading = get_field('videotestimonials_heading');
$rows    = get_field('videotestimonials_videos') ?: array();

/**
 * Turn any YouTube link (watch, youtu.be, shorts, embed) into an embed URL.
 * Links that are not YouTube are returned unchanged (e.g. a Vimeo player URL).
 */
if (!function_exists('ep_landing_video_embed_url')) {
    function ep_landing_video_embed_url($url)
    {
        if (preg_match('~(?:youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/)|youtu\.be/)([A-Za-z0-9_-]{11})~', $url, $m)) {
            return 'https://www.youtube.com/embed/' . $m[1];
        }
        return $url;
    }
}

// keep only rows that have a video link
$videos = array();
foreach ($rows as $row) {
    if (!empty($row['video_url'])) {
        $videos[] = array(
            'src'   => ep_landing_video_embed_url(trim($row['video_url'])),
            'title' => !empty($row['video_title']) ? $row['video_title'] : __('Customer testimonial video', 'vnktheme-textdomain'),
        );
    }
}

// Nothing to show until the ACF fields are filled in: render no empty section.
if (!$videos) {
    return;
}
?>
<!-- ============ Video Testimonials ============ -->
<section id="testimonial-videos" class="bg-brand-cream py-12 sm:py-16">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">

        <?php if ($small || $heading) : ?>
            <div class="text-center">
                <?php if ($small) : ?>
                    <p class="section-eyebrow"><?php echo esc_html($small); ?></p>
                <?php endif; ?>
                <?php if ($heading) : ?>
                    <h2 class="section-title mt-2"><?php echo esc_html($heading); ?></h2>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="swiper testimonials-video-swiper mt-8 sm:mt-10">
            <div class="swiper-wrapper">
                <?php foreach ($videos as $video) : ?>
                    <div class="swiper-slide rounded-2xl overflow-hidden">
                        <iframe class="w-full aspect-video" src="<?php echo esc_url($video['src']); ?>" title="<?php echo esc_attr($video['title']); ?>" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" loading="lazy" allowfullscreen></iframe>
                    </div>
                <?php endforeach; ?>
            </div>
            <!-- Dots -->
            <div class="swiper-pagination video-pagination !static mt-8 flex justify-center gap-2"></div>
        </div>

    </div>
</section>
