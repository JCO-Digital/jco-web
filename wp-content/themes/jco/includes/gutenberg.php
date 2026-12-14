<?php
/**
 * Core (Gutenberg) block additions: block styles, pattern editing.
 *
 * @package Jcore\Ilme
 */

namespace Jcore\Ilme;

add_action( 'init', __NAMESPACE__ . '\register_block_styles' );
add_filter( 'block_editor_settings_all', __NAMESPACE__ . '\editable_patterns' );

/**
 * Inserted patterns stay fully editable.
 *
 * WordPress 7 shows a block inserted from a pattern (one with
 * metadata.patternName) as a content-only section: text and images can be
 * changed, but not the blocks or their styles, until "Edit pattern" is
 * clicked. Our patterns are starting points that editors change freely, so
 * turn that off (the same as the editor's "Enable editing all patterns"
 * command). Synced patterns (reusable blocks) are not affected.
 *
 * @param array $settings Block editor settings.
 * @return array
 */
function editable_patterns( array $settings ): array {
	$settings['disableContentOnlyForUnsyncedPatterns'] = true;
	return $settings;
}

/**
 * Register the theme's block styles. Each one is styled in
 * src/css/partials/buttons.css or src/css/partials/group.css.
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

	// Groups: the design's boxes ("nostoboksi"): rounded corners and padding,
	// white unless a background colour is chosen.
	register_block_style(
		'core/group',
		array(
			'name'  => 'box',
			'label' => __( 'Box', 'jcore' ),
		)
	);
}
