<?php
/**
 * Desktop navigation helpers.
 *
 * Top level items in the primary menu that have children are rendered as
 * dropdown panels. Each panel shows the item title, a description and an
 * optional featured post, both set with ACF fields on the menu item.
 *
 * @package Jcore\Ilme
 */

namespace Jcore\Ilme;

use Timber\Timber;
use Twig\TwigFunction;

add_action( 'acf/init', 'Jcore\Ilme\register_nav_menu_fields' );
add_filter( 'timber/twig', 'Jcore\Ilme\navigation_twig' );

/**
 * Registers ACF fields for primary menu items.
 *
 * @return void
 */
function register_nav_menu_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group(
		array(
			'key'      => 'group_jcore_nav_dropdown',
			'title'    => __( 'Navigation dropdown', 'jcore' ),
			'fields'   => array(
				array(
					'key'          => 'field_jcore_nav_description',
					'label'        => __( 'Description', 'jcore' ),
					'name'         => 'nav_description',
					'type'         => 'textarea',
					'instructions' => __( 'Shown under the title in the dropdown panel.', 'jcore' ),
					'required'     => 0,
					'rows'         => 3,
					'new_lines'    => '',
				),
				array(
					'key'           => 'field_jcore_nav_featured_post',
					'label'         => __( 'Featured post', 'jcore' ),
					'name'          => 'nav_featured_post',
					'type'          => 'post_object',
					'instructions'  => __( 'Shown in the dropdown panel of top level items that have sub items.', 'jcore' ),
					'required'      => 0,
					'post_type'     => array(),
					'post_status'   => array( 'publish' ),
					'allow_null'    => 1,
					'multiple'      => 0,
					'return_format' => 'id',
					'ui'            => 1,
				),
			),
			'location' => primary_menu_location_rules(),
		)
	);
}

/**
 * ACF location rules matching every primary menu location.
 *
 * Polylang registers a copy of each menu location per language
 * (e.g. "primary___en"), so match those too.
 *
 * @return array
 */
function primary_menu_location_rules() {
	$locations = array( 'primary' );
	if ( function_exists( 'pll_languages_list' ) ) {
		foreach ( pll_languages_list() as $slug ) {
			$locations[] = 'primary___' . $slug;
		}
	}

	return array_map(
		fn( $location ) => array(
			array(
				'param'    => 'nav_menu_item',
				'operator' => '==',
				'value'    => 'location/' . $location,
			),
		),
		$locations
	);
}

/**
 * Adds navigation related functions to Twig.
 *
 * @param \Twig\Environment $twig The Twig environment.
 *
 * @return \Twig\Environment
 */
function navigation_twig( $twig ) {
	$twig->addFunction( new TwigFunction( 'nav_featured_post', 'Jcore\Ilme\nav_featured_post' ) );
	$twig->addFunction( new TwigFunction( 'nav_description', 'Jcore\Ilme\nav_description' ) );

	return $twig;
}

/**
 * Gets the featured post selected for a menu item.
 *
 * @param \Timber\MenuItem|int $item Menu item or menu item ID.
 *
 * @return \Timber\Post|null
 */
function nav_featured_post( $item ) {
	$item_id = is_object( $item ) ? $item->ID : (int) $item;
	if ( ! $item_id ) {
		return null;
	}

	$post_id = function_exists( 'get_field' )
		? get_field( 'nav_featured_post', $item_id )
		: get_post_meta( $item_id, 'nav_featured_post', true );

	if ( is_object( $post_id ) ) {
		$post_id = $post_id->ID;
	}

	if ( empty( $post_id ) || 'publish' !== get_post_status( (int) $post_id ) ) {
		return null;
	}

	return Timber::get_post( (int) $post_id );
}

/**
 * Gets the dropdown description for a menu item.
 *
 * Uses the ACF "Description" field, falling back to the core menu item
 * description (Screen Options > Description in Appearance > Menus).
 *
 * @param \Timber\MenuItem|int $item Menu item or menu item ID.
 *
 * @return string
 */
function nav_description( $item ) {
	$item_id = is_object( $item ) ? $item->ID : (int) $item;
	if ( ! $item_id ) {
		return '';
	}

	$description = function_exists( 'get_field' )
		? get_field( 'nav_description', $item_id )
		: get_post_meta( $item_id, 'nav_description', true );

	if ( empty( trim( (string) $description ) ) ) {
		$description = get_post_field( 'post_content', $item_id );
	}

	return trim( (string) $description );
}
