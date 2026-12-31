<?php
/**
 * Render a small card: an image beside a title, a text and a link. The link
 * shows when it has both an address and a text.
 *
 * @package Jcore\Lohko
 *
 * @var array $attributes Block attributes.
 */

namespace Jcore\Lohko;

use Timber\Timber;

$image_id = (int) ( $attributes['imageId'] ?? 0 );

// One file, no srcset: browsers would choose by the column's width (190px),
// but the crop fills the height, so a landscape image would get a file that
// is too low and look blurry.
add_filter( 'wp_calculate_image_srcset', '__return_false' );

$context              = block_context( $attributes );
$context['title']     = wp_kses_post( (string) ( $attributes['title'] ?? '' ) );
$context['text']      = wp_kses_post( (string) ( $attributes['text'] ?? '' ) );
$context['link_text'] = wp_kses_post( (string) ( $attributes['linkText'] ?? '' ) );
$context['link_url']  = esc_url( (string) ( $attributes['url'] ?? '' ) );
$context['new_tab']   = ! empty( $attributes['opensInNewTab'] );
$context['image']     = $image_id
	? wp_get_attachment_image(
		$image_id,
		'large',
		false,
		array(
			// The image is decorative: the title says the same thing.
			'alt'     => '',
			'loading' => 'lazy',
			'style'   => focal_position( $attributes ),
		)
	)
	: '';

remove_filter( 'wp_calculate_image_srcset', '__return_false' );

Timber::render( '@lohko/image-card/view.twig', $context );
