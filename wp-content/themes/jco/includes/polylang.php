<?php
/**
 * Functions regarding polylang plugin.
 *
 * @package jcore
 */

/**
 *
 * @param array $post_types Type of post.
 * @param bool  $is_settings Is settings.
 *
 *  Turn off translations for reusable blocks
 */
function remove_reusable_block_from_pll( $post_types, $is_settings ) {
	unset( $post_types['wp_block'] );

	return $post_types;
}

add_action( 'admin_enqueue_scripts', 'jco_pll_fix_machine_translation_icon', 20 );

/**
 * Workaround: Polylang Pro 3.9.2 crashes the block editor on WP 7.x.
 *
 * Its machine translation (DeepL) toggle passes a bare `{ type: 'svg', props }`
 * object as the Button icon. WP 7's Icon component no longer converts these,
 * so React throws error #31 when the Polylang sidebar opens.
 *
 * Polylang reads `wp.components` once, when its script runs. So an inline
 * script right before it swaps in a copy of `wp.components` whose Button turns
 * such objects into real SVG elements, and one right after puts the original
 * back. Nothing else on the page sees the patched copy.
 *
 * Remove once Polylang Pro ships a fix (3.9.3 or later, check it first).
 *
 * @return void
 */
function jco_pll_fix_machine_translation_icon() {
	$handle = 'pll_post_sidebar';

	if ( ! wp_script_is( $handle, 'enqueued' ) ) {
		return;
	}

	// Leading semicolon: Polylang's own inline "before" script lacks one, and
	// WordPress joins both into one <script>.
	$before = <<<'JS'
;( function () {
	var wp = window.wp;
	if ( ! wp || ! wp.components || ! wp.components.Button || ! wp.element ) {
		return;
	}
	var el = wp.element;
	var original = wp.components;
	var Button = original.Button;
	var SVG = wp.primitives && wp.primitives.SVG ? wp.primitives.SVG : 'svg';
	function fixIcon( icon ) {
		if ( icon && typeof icon === 'object' && ! el.isValidElement( icon ) && icon.type && icon.props ) {
			return el.createElement( icon.type === 'svg' ? SVG : icon.type, icon.props );
		}
		return icon;
	}
	var PatchedButton = el.forwardRef( function ( props, ref ) {
		return el.createElement( Button, Object.assign( {}, props, { ref: ref, icon: fixIcon( props.icon ) } ) );
	} );
	var patched = {};
	Object.keys( original ).forEach( function ( key ) {
		patched[ key ] = original[ key ];
	} );
	patched.Button = PatchedButton;
	window.jcoPllOriginalComponents = original;
	wp.components = patched;
} )();
JS;

	$after = <<<'JS'
if ( window.jcoPllOriginalComponents ) {
	window.wp.components = window.jcoPllOriginalComponents;
	delete window.jcoPllOriginalComponents;
}
JS;

	wp_add_inline_script( $handle, $before, 'before' );
	wp_add_inline_script( $handle, $after, 'after' );
}
