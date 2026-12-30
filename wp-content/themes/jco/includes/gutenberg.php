<?php
/**
 * Core (Gutenberg) block additions: block styles, pattern editing.
 *
 * @package Jcore\Ilme
 */

namespace Jcore\Ilme;

add_action( 'init', __NAMESPACE__ . '\register_block_styles' );
add_filter( 'get_block_type_variations', __NAMESPACE__ . '\spacer_default_variation', 10, 2 );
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
 * src/css/partials/buttons.css, group.css or spacer.css.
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

	// Spacers: responsive heights, the same style names as in JCORE3 (Ydin 5).
	$spacer_styles = array(
		'sm' => __( 'Small', 'jcore' ),
		'md' => __( 'Medium', 'jcore' ),
		'lg' => __( 'Large', 'jcore' ),
		'xl' => __( 'X-Large', 'jcore' ),
	);
	foreach ( $spacer_styles as $name => $label ) {
		register_block_style(
			'core/spacer',
			array(
				'name'  => $name,
				'label' => $label,
			)
		);
	}
}

/**
 * A newly inserted spacer is 1rem high; the spacer styles carry the space.
 *
 * Done with a default variation rather than by changing the height attribute's
 * default (as Ydin 5 does): spacers already saved with WordPress's default
 * 100px don't store it, so a new default would make them invalid content.
 *
 * @param array          $variations Block variations.
 * @param \WP_Block_Type $block_type Block type.
 * @return array
 */
function spacer_default_variation( array $variations, \WP_Block_Type $block_type ): array {
	if ( 'core/spacer' === $block_type->name ) {
		$variations[] = array(
			'name'       => 'jcore-spacer',
			'title'      => __( 'Spacer', 'jcore' ),
			'isDefault'  => true,
			'attributes' => array( 'height' => '1rem' ),
		);
	}
	return $variations;
}
