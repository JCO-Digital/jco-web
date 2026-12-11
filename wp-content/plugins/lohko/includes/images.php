<?php
/**
 * Image helpers for the blocks.
 *
 * @package Jcore\Lohko
 */

namespace Jcore\Lohko;

defined( 'ABSPATH' ) || exit;

/**
 * The object-position of a cropped image from a block's focalPoint
 * attribute ({ x, y } between 0 and 1), or '' when it is the centre (the
 * default), so blocks saved before the attribute existed stay as they were.
 *
 * @param array $attributes Block attributes.
 *
 * @return string A CSS declaration, e.g. "object-position: 30% 60%;".
 */
function focal_position( array $attributes ): string {
	$focal = (array) ( $attributes['focalPoint'] ?? array() );
	$x     = round( 100 * (float) ( $focal['x'] ?? 0.5 ), 2 );
	$y     = round( 100 * (float) ( $focal['y'] ?? 0.5 ), 2 );

	return ( 50.0 === (float) $x && 50.0 === (float) $y ) ? '' : sprintf( 'object-position: %s%% %s%%;', $x, $y );
}
