<?php

/**
 * Template Name: Contact
 *
 * Contact page: hero, contact card + form, map and call-to-action strip.
 * Applies automatically to a page with the slug "contact", or choose
 * "Contact" in Page Attributes > Template.
 *
 * @package EstatePartners
 */

get_header();

$img_uri  = get_template_directory_uri() . '/assets/images';
$hero_img = has_post_thumbnail() ? get_the_post_thumbnail_url(null, 'full') : $img_uri . '/contact-hero.jpg';

$address = 'Villankurichi Rd, B.R. Puram Industrial Estate, Coimbatore, Tamil Nadu 641014';
$phone   = '+91 70929 58830';
$phone2 = '+91 70949 58398';
$email   = 'info@estatepartners.in';
$cta_tel = '+91 70929 58830';

// Result of the last form submission (set by the handler in functions.php).
$status = isset($_GET['contact']) ? sanitize_key(wp_unslash($_GET['contact'])) : '';

$socials = array(
    array('label' => 'Instagram', 'icon' => 'fa-instagram',    'url' => 'https://www.instagram.com/estatepartners_/'),
    array('label' => 'Facebook',  'icon' => 'fa-facebook-f',   'url' => 'https://www.facebook.com/people/Estate-partners/61595836153932/'),
    array('label' => 'X',         'icon' => 'fa-x-twitter',    'url' => 'https://x.com/EstatePartners_'),
    array('label' => 'LinkedIn',  'icon' => 'fa-linkedin-in',  'url' => 'https://www.linkedin.com/in/estate-partners-9950a1448/'),
    array('label' => 'Threads',   'icon' => 'fa-threads',      'url' => 'https://www.threads.com/@estatepartners_'),
    array('label' => 'YouTube',   'icon' => 'fa-youtube',      'url' => 'https://www.youtube.com/@Estate_partners'),
    array('label' => 'Pinterest', 'icon' => 'fa-pinterest-p',  'url' => 'https://in.pinterest.com/estate_partners/'),
);

$field = 'w-full bg-transparent border-0 border-b border-[#cfcfcf] focus:border-gold outline-none focus:outline-none focus:ring-0 py-4 text-base text-body placeholder:text-[#8a8a8a] transition-colors';
?>

<main id="primary" class="site-main">

    <!-- ======================= HERO ======================= -->
    <section class="relative isolate overflow-hidden">
        <img src="https://estatepartners.in/wp-content/uploads/2026/10/contact-page.png" alt="" class="absolute inset-0 w-full h-full object-cover -z-20" />
        <div class="absolute inset-0 bg-black/50 -z-10"></div>

        <div class="container mx-auto px-4 sm:px-6 lg:px-8 pt-20 pb-40 sm:pt-28 sm:pb-52 lg:pt-32 lg:pb-64 text-center">
            <h1 class="reveal font-prata text-white text-4xl sm:text-5xl lg:text-6xl leading-tight max-w-4xl mx-auto">
                <?php esc_html_e('Contact Estate Partners in Coimbatore', 'vnktheme-textdomain'); ?>
            </h1>
        </div>
    </section>

    <!-- ======================= CONTACT CARD ======================= -->
    <section id="contact-form" class="relative z-10 -mt-28 sm:-mt-40 lg:-mt-52 scroll-mt-24">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="reveal bg-white border border-ink-line rounded-2xl shadow-xl p-4 sm:p-5 grid grid-cols-1 lg:grid-cols-[minmax(0,5fr)_minmax(0,7fr)] gap-8 lg:gap-14">

                <!-- Contact information panel -->
                <div class="bg-navy text-white rounded-xl p-7 sm:p-10 flex flex-col">
                    <h2 class="font-prata text-3xl sm:text-4xl leading-tight"><?php esc_html_e('Contact Information', 'vnktheme-textdomain'); ?></h2>
                    <p class="mt-3 leading-relaxed text-white/90"><?php esc_html_e('Contact us if you have any queries. Thank you!', 'vnktheme-textdomain'); ?></p>

                    <hr class="my-7 border-white/30" />

                    <ul class="space-y-7">
                        <li class="flex items-start gap-4">
                            <i class="fa-solid fa-location-dot text-2xl mt-1 shrink-0" aria-hidden="true"></i>
                            <div>
                                <p class="font-semibold text-lg"><?php esc_html_e('Address', 'vnktheme-textdomain'); ?></p>
                                <p class="mt-1 text-white/90 leading-relaxed"><?php echo esc_html($address); ?></p>
                            </div>
                        </li>
                        <li class="flex items-start gap-4">
                            <i class="fa-solid fa-phone-volume text-2xl mt-1 shrink-0" aria-hidden="true"></i>
                            <div>
                                <p class="font-semibold text-lg"><?php esc_html_e('Phone', 'vnktheme-textdomain'); ?></p>
                                <a href="tel:<?php echo esc_attr(preg_replace('/\s+/', '', $phone)); ?>" class="mt-1 inline-block text-white/90 hover:text-gold-light transition-colors"><?php echo esc_html($phone); ?></a>
                                <br>
                                <a href="tel:<?php echo esc_attr(preg_replace('/\s+/', '', $phone2)); ?>" class="mt-1 inline-block text-white/90 hover:text-gold-light transition-colors"><?php echo esc_html($phone2); ?></a>
                            </div>
                        </li>
                        <li class="flex items-start gap-4">
                            <i class="fa-regular fa-envelope text-2xl mt-1 shrink-0" aria-hidden="true"></i>
                            <div>
                                <p class="font-semibold text-lg"><?php esc_html_e('Mail Id', 'vnktheme-textdomain'); ?></p>
                                <a href="mailto:<?php echo esc_attr($email); ?>" class="mt-1 inline-block text-white/90 hover:text-gold-light transition-colors"><?php echo esc_html($email); ?></a>
                            </div>
                        </li>
                    </ul>

                    <div class="mt-10 pt-2">
                        <p class="text-sm font-semibold tracking-wide"><?php esc_html_e('Follow us on', 'vnktheme-textdomain'); ?></p>
                        <div class="mt-3 flex flex-wrap items-center gap-3">
                            <?php foreach ($socials as $social) : ?>
                                <a href="<?php echo esc_url($social['url']); ?>" aria-label="<?php echo esc_attr($social['label']); ?>" class="w-9 h-9 rounded-full border border-white/70 inline-flex items-center justify-center text-sm hover:bg-gold hover:border-gold transition-colors">
                                    <i class="fa-brands <?php echo esc_attr($social['icon']); ?>"></i>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <!-- Enquiry form -->
                <div class="px-1 sm:px-4 lg:px-0 lg:pr-10 py-4 lg:py-8 sm:text-lg text-body">

                    <?php if ('success' === $status) : ?>
                        <div class="mb-6 rounded-lg border border-green-200 bg-green-50 text-green-800 px-5 py-4 text-base" role="status">
                            <?php esc_html_e('Thank you! Your message has been sent. We will get back to you shortly.', 'vnktheme-textdomain'); ?>
                        </div>
                    <?php elseif ('error' === $status) : ?>
                        <div class="mb-6 rounded-lg border border-red-200 bg-red-50 text-red-800 px-5 py-4 text-base" role="alert">
                            <?php esc_html_e('Sorry, something went wrong. Please check the details and try again.', 'vnktheme-textdomain'); ?>
                        </div>
                    <?php endif; ?>

                    <?php echo do_shortcode('[wpforms id="240"]'); ?>
                </div>

            </div>
        </div>
    </section>

    <!-- ======================= MAP ======================= -->
    <section class="mt-16 sm:mt-20" aria-label="<?php esc_attr_e('Our location', 'vnktheme-textdomain'); ?>">
        <iframe
            title="<?php esc_attr_e('Estate Partners location map', 'vnktheme-textdomain'); ?>"
            src="<?php echo esc_url('https://maps.google.com/maps?q=' . rawurlencode($address) . '&t=&z=16&ie=UTF8&iwloc=&output=embed'); ?>"
            class="block w-full h-[20rem] sm:h-[26.25rem] lg:h-[32.5rem] border-0"
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
            allowfullscreen></iframe>
    </section>

</main>

<?php
get_footer();
