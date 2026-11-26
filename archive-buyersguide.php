<?php

/**
 * Buyers Guide archive.
 *
 * @package EstatePartners
 */

if (! defined('ABSPATH')) {
	exit;
}

$guide_taxonomy  = 'buyers_guide_category';
$guide_title     = __('Buyers Guide', 'estatepartners');
$guide_intro     = __('Clear, practical advice to help you make confident property decisions.', 'estatepartners');

require get_theme_file_path('/template-parts/guide-archive.php');
