<?php

/**
 * One filter chip (a styled checkbox). Args: label, value (defaults to the label), min, max (budget chips only).
 *
 * @package EstatePartners
 */

if (! defined('ABSPATH')) {
    exit;
}

$label = isset($args['label']) ? $args['label'] : '';
$value = isset($args['value']) ? $args['value'] : $label;
?>
<label class="relative" data-filter-chip>
    <input type="checkbox" class="peer sr-only" value="<?php echo esc_attr($value); ?>"<?php echo isset($args['min']) ? ' data-min="' . esc_attr($args['min']) . '" data-max="' . esc_attr($args['max']) . '"' : ''; ?>>
    <span class="block cursor-pointer select-none rounded-full border border-gold/50 bg-white px-4 py-2.5 2xl:px-5 text-center text-sm font-medium leading-5 text-[#404042] transition-colors hover:border-gold peer-checked:border-navy peer-checked:bg-navy peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-gold"><?php echo esc_html($label); ?></span>
</label>
