<?php

/**
 * Shared layout for the legal pages (Privacy Policy, Terms and Conditions).
 *
 * Args:
 *   eyebrow  (string) Small label above the heading.
 *   title    (string) Page heading.
 *   updated  (string) "Last updated" date, shown as written.
 *   intro    (string) Intro HTML shown before the numbered sections.
 *   sections (array)  Each item: id (anchor), title, html. Numbered in order.
 *
 * In the copy, {{privacy_url}} and {{terms_url}} become links to those pages.
 * Every http(s) link in the copy opens in a new tab.
 *
 * @package EstatePartners
 */

if (! defined('ABSPATH')) {
    exit;
}

$legal_title    = ! empty($args['title']) ? $args['title'] : get_the_title();
$legal_eyebrow  = isset($args['eyebrow']) ? $args['eyebrow'] : '';
$legal_updated  = isset($args['updated']) ? $args['updated'] : '';
$legal_intro    = isset($args['intro']) ? $args['intro'] : '';
$legal_sections = ! empty($args['sections']) ? $args['sections'] : array();

/* URL of the page that uses a given template, with a slug fallback. */
$legal_page_url = static function ($template, $slug) {
    $pages = get_pages(array('meta_key' => '_wp_page_template', 'meta_value' => $template, 'number' => 1));
    return $pages ? get_permalink($pages[0]) : home_url('/' . $slug . '/');
};

$legal_links = array(
    array('label' => 'Privacy Policy',       'url' => $legal_page_url('privacy-policy.php', 'privacy-policy')),
    array('label' => 'Terms and Conditions', 'url' => $legal_page_url('terms-and-conditions.php', 'terms-and-conditions')),
);

/* Fill the URL placeholders and make every web link open in a new tab. */
$legal_prepare = static function ($html) use ($legal_links) {
    $html = strtr($html, array(
        '{{privacy_url}}' => esc_url($legal_links[0]['url']),
        '{{terms_url}}'   => esc_url($legal_links[1]['url']),
    ));
    return preg_replace_callback('/<a\s([^>]*href="https?:[^"]*"[^>]*)>/i', static function ($m) {
        $attrs = $m[1];
        if (stripos($attrs, 'target=') === false) {
            $attrs .= ' target="_blank"';
        }
        if (stripos($attrs, 'rel=') === false) {
            $attrs .= ' rel="noopener noreferrer"';
        }
        return '<a ' . $attrs . '>';
    }, $html);
};

$current_url = trailingslashit(get_permalink());
?>
<style>
    .legal-prose {
        color: var(--color-body, #444);
        font-size: 1rem;
        line-height: 1.8;
    }

    .legal-prose>*+* {
        margin-top: 1rem;
    }

    .legal-prose h3 {
        font-family: var(--font-poppins, 'Poppins', sans-serif);
        font-weight: 600;
        font-size: 1.0625rem;
        color: var(--color-navy, #302f5a);
        margin-top: 1.75rem;
    }

    .legal-prose ul {
        display: grid;
        gap: .5rem;
        padding: 0;
        list-style: none;
    }

    .legal-prose ul li {
        position: relative;
        padding-left: 1.5rem;
    }

    .legal-prose ul li::before {
        content: "";
        position: absolute;
        left: .25rem;
        top: .72em;
        width: .4rem;
        height: .4rem;
        border-radius: 9999px;
        background: var(--color-gold, #b3814e);
    }

    .legal-prose strong {
        color: var(--color-navy, #302f5a);
        font-weight: 600;
    }

    .legal-prose a {
        color: var(--color-gold-dark, #8f6535);
        font-weight: 500;
        text-decoration: underline;
        text-underline-offset: 3px;
        text-decoration-thickness: 1px;
        overflow-wrap: anywhere;
    }

    .legal-prose a:hover {
        color: var(--color-navy, #302f5a);
    }

    .legal-prose a[target="_blank"]:not(.legal-contact a)::after {
        content: "\f35d";
        font-family: "Font Awesome 6 Free";
        font-weight: 900;
        font-size: .65em;
        margin-left: .3em;
        vertical-align: .15em;
        display: inline-block;
        text-decoration: none;
    }

    .legal-contact {
        margin-top: 1.5rem;
        border: 1px solid var(--color-ink-line, #e7e2d8);
        background: var(--color-cream, #fcf7f3);
        border-radius: 1rem;
        padding: 1.5rem;
    }

    .legal-contact-name {
        font-family: var(--font-prata, 'Prata', serif);
        color: var(--color-navy, #302f5a);
        font-size: 1.25rem;
        margin-bottom: 1.25rem;
    }

    .legal-prose .legal-contact ul {
        gap: 1.25rem;
    }

    .legal-prose .legal-contact li {
        display: flex;
        gap: .875rem;
        padding-left: 0;
        line-height: 1.6;
    }

    .legal-prose .legal-contact li::before {
        content: none;
    }

    .legal-contact li>i {
        flex: none;
        display: grid;
        place-items: center;
        width: 2.25rem;
        height: 2.25rem;
        border-radius: 9999px;
        background: #fff;
        color: var(--color-gold-dark, #8f6535);
        font-size: .875rem;
        box-shadow: 0 0 0 1px var(--color-ink-line, #e7e2d8);
    }

    .legal-contact-label {
        display: block;
        font-size: .75rem;
        font-weight: 600;
        letter-spacing: .08em;
        text-transform: uppercase;
        color: var(--color-muted, #6b6b6b);
    }

    .legal-contact a {
        text-decoration: none;
        color: var(--color-navy, #302f5a);
    }

    .legal-contact a:hover {
        color: var(--color-gold-dark, #8f6535);
    }

    @media (min-width: 640px) {
        .legal-contact {
            padding: 2rem;
        }

        .legal-prose .legal-contact ul {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    .legal-toc a[aria-current="true"] {
        color: var(--color-navy, #302f5a);
        background: var(--color-cream, #fcf7f3);
        border-color: var(--color-gold, #b3814e);
        font-weight: 600;
    }

    @media (prefers-reduced-motion: no-preference) {
        html {
            scroll-behavior: smooth;
        }
    }
</style>

<main id="legal-page">
    <!-- Hero -->
    <section class="relative overflow-hidden bg-navy text-white">
        <div class="pointer-events-none absolute -right-24 -top-24 h-72 w-72 rounded-full border border-white/10" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -right-8 top-16 h-48 w-48 rounded-full border border-gold/30" aria-hidden="true"></div>
        <div class="container relative mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-16 lg:py-20">
            <nav class="mb-6 text-sm text-white/70" aria-label="Breadcrumb">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="hover:text-white">Home</a>
                <span class="mx-2" aria-hidden="true">/</span>
                <span class="text-white" aria-current="page"><?php echo esc_html($legal_title); ?></span>
            </nav>
            <?php if ($legal_eyebrow) : ?>
                <p class="mb-3 text-xs sm:text-sm font-semibold uppercase tracking-[0.16em] text-gold-light"><?php echo esc_html($legal_eyebrow); ?></p>
            <?php endif; ?>
            <h1 class="font-prata text-4xl sm:text-5xl leading-tight text-balance"><?php echo esc_html($legal_title); ?></h1>
            <div class="mt-6 flex flex-wrap items-center gap-3 text-sm">
                <?php if ($legal_updated) : ?>
                    <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-2">
                        <i class="fa-regular fa-calendar text-gold-light" aria-hidden="true"></i>
                        Last updated: <?php echo esc_html($legal_updated); ?>
                    </span>
                <?php endif; ?>
                <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-2">
                    <i class="fa-solid fa-list-ol text-gold-light" aria-hidden="true"></i>
                    <?php echo esc_html(count($legal_sections)); ?> sections
                </span>
            </div>
        </div>
    </section>

    <section class="bg-white py-12 sm:py-16 lg:py-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid gap-10 lg:grid-cols-[17rem_minmax(0,1fr)] xl:grid-cols-[19rem_minmax(0,1fr)] lg:gap-14">

                <!-- Table of contents -->
                <aside class="lg:sticky lg:top-28 lg:self-start">
                    <details class="group rounded-2xl border border-ink-line bg-white lg:open:border-0 lg:border-0" open>
                        <summary class="flex cursor-pointer list-none items-center justify-between px-5 py-4 font-semibold text-navy lg:hidden [&::-webkit-details-marker]:hidden">
                            On this page
                            <i class="fa-solid fa-chevron-down text-sm transition-transform group-open:rotate-180" aria-hidden="true"></i>
                        </summary>
                        <nav class="legal-toc px-3 pb-4 lg:p-0" aria-label="On this page">
                            <p class="hidden lg:block section-eyebrow mb-4 px-3">On this page</p>
                            <ol class="space-y-1 lg:max-h-[calc(100vh-16rem)] lg:overflow-y-auto lg:pr-2">
                                <?php foreach ($legal_sections as $i => $section) : ?>
                                    <li>
                                        <a href="#<?php echo esc_attr($section['id']); ?>"
                                            class="flex gap-3 rounded-lg border-l-2 border-transparent px-3 py-2 text-sm leading-snug text-body transition-colors hover:bg-cream hover:text-navy">
                                            <span class="w-5 shrink-0 tabular-nums text-gold-dark"><?php echo esc_html($i + 1); ?>.</span>
                                            <span><?php echo esc_html($section['title']); ?></span>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ol>
                        </nav>
                    </details>

                    <!-- Other legal pages -->
                    <div class="mt-6 hidden lg:block rounded-2xl bg-cream p-5">
                        <p class="mb-3 text-sm font-semibold text-navy">Related</p>
                        <ul class="space-y-2 text-sm">
                            <?php foreach ($legal_links as $link) :
                                if (trailingslashit($link['url']) === $current_url) {
                                    continue;
                                } ?>
                                <li>
                                    <a href="<?php echo esc_url($link['url']); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 text-gold-dark hover:text-navy">
                                        <?php echo esc_html($link['label']); ?>
                                        <i class="fa-solid fa-arrow-up-right-from-square text-xs" aria-hidden="true"></i>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </aside>

                <!-- Content -->
                <article class="max-w-3xl">
                    <?php if ($legal_intro) : ?>
                        <div class="legal-prose rounded-2xl border-l-4 border-gold bg-cream px-6 py-6 sm:px-8 text-[1.0625rem]">
                            <?php echo $legal_prepare($legal_intro); // phpcs:ignore WordPress.Security.EscapeOutput -- static copy from the template. 
                            ?>
                        </div>
                    <?php endif; ?>

                    <?php foreach ($legal_sections as $i => $section) : ?>
                        <section id="<?php echo esc_attr($section['id']); ?>" class="legal-section scroll-mt-28 border-b border-ink-line py-10 last:border-0 sm:py-12">
                            <h2 class="mb-5 flex items-start gap-4 font-prata text-2xl sm:text-[1.75rem] leading-snug text-navy">
                                <span class="mt-0.5 grid h-10 w-10 shrink-0 place-items-center rounded-full bg-gold-pale font-poppins text-base font-semibold text-gold-dark"><?php echo esc_html($i + 1); ?></span>
                                <span><?php echo esc_html($section['title']); ?></span>
                            </h2>
                            <div class="legal-prose sm:pl-14">
                                <?php echo $legal_prepare($section['html']); // phpcs:ignore WordPress.Security.EscapeOutput -- static copy from the template. 
                                ?>
                            </div>
                        </section>
                    <?php endforeach; ?>

                    <a href="#legal-page" class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-gold-dark hover:text-navy">
                        <i class="fa-solid fa-arrow-up" aria-hidden="true"></i> Back to top
                    </a>
                </article>
            </div>
        </div>
    </section>
</main>

<script>
    (function() {
        var links = document.querySelectorAll('.legal-toc a[href^="#"]');
        var details = document.querySelector('#legal-page aside details');
        if (!links.length) return;

        /* Collapse the contents list on small screens; keep it open on desktop. */
        if (details && window.matchMedia('(max-width: 1023px)').matches) details.removeAttribute('open');
        links.forEach(function(a) {
            a.addEventListener('click', function() {
                if (details && window.matchMedia('(max-width: 1023px)').matches) details.removeAttribute('open');
            });
        });

        if (!('IntersectionObserver' in window)) return;
        var byId = {};
        links.forEach(function(a) {
            byId[a.getAttribute('href').slice(1)] = a;
        });
        var setActive = function(id) {
            links.forEach(function(a) {
                a.removeAttribute('aria-current');
            });
            if (byId[id]) byId[id].setAttribute('aria-current', 'true');
        };
        var observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) setActive(entry.target.id);
            });
        }, {
            rootMargin: '-25% 0px -65% 0px'
        });
        document.querySelectorAll('.legal-section').forEach(function(s) {
            observer.observe(s);
        });
    })();
</script>