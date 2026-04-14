<?php
/**
 * The template for displaying the scroll top button.
 *
 * @package OceanWP WordPress theme
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// If no scroll top button.
if ( ! oceanwp_display_scroll_up_button() ) {
	return;
}

// Get arrow.

$arrow = apply_filters( 'ocean_scroll_top_arrow', get_theme_mod( 'ocean_scroll_top_arrow', 'angle_up' ) );
$arrow = in_array( $arrow, oceanwp_get_scrolltotop_icons() ) && $arrow ? $arrow : 'angle_up';

// Position.
$position = apply_filters( 'ocean_scroll_top_position', get_theme_mod( 'ocean_scroll_top_position' ) );
$position = $position ? $position : 'right'; ?>

<?/*<a aria-label="Быстрый контакт" id="scroll-top" class="scroll-top-right spu-open-10067 spu-clickable" style="opacity: 1; display: block; border-radius: 50%; width: 60px; height: 60px;"><img src="https://skazochniysvet.ru/wp-content/uploads/2022/07/chat2-ss.svg" aria-hidden="true"></a>
*/?>