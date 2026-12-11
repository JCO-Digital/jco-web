<?php
/**
 * Core (Gutenberg) block additions: block styles.
 *
 * @package Jcore\Ilme
 */

namespace Jcore\Ilme;

add_action( 'init', __NAMESPACE__ . '\register_block_styles' );

/**
 * Register the theme's block styles. Each one is styled in
 * src/css/partials/buttons.css (or the block's own partial).
 *
 * @return void
 */
function register_block_styles(): void {
	// Buttons: the design's text link, purple and semibold with an arrow after it.
	register_block_style(
		'core/button',
		array(
			'name'  => 'link-arrow',
			'label' => __( 'Link with arrow', 'jcore' ),
		)
	);
}
