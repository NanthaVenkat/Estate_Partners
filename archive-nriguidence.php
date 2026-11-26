<?php

/**
 * NRI Guidance archive.
 *
 * @package EstatePartners
 */

if (! defined('ABSPATH')) {
	exit;
}

$guide_taxonomy  = 'nri_guidance_category';
$guide_title     = __('NRI Guidance', 'estatepartners');
$guide_intro     = __('Practical guidance to help NRIs make informed property decisions.', 'estatepartners');

require get_theme_file_path('/template-parts/guide-archive.php');
