<?php
/**
 * Render an image beside a text box: the image (40 %) and the text (60 %,
 * the inner blocks). On phones the image comes first, whichever side it is
 * on from tablets up.
 *
 * @package Jcore\Lohko
 *
 * @var array  $attributes Block attributes.
 * @var string $content    The rendered text (inner blocks).
 */

namespace Jcore\Lohko;

use Timber\Timber;

$image_id = (int) ( $attributes['imageId'] ?? 0 );

$context            = block_context(
	$attributes,
	array( 'class' => empty( $attributes['imageRight'] ) ? '' : 'is-image-right' )
);
$context['content'] = trim( (string) $content );
$context['image']   = $image_id
	? wp_get_attachment_image(
		$image_id,
		'large',
		false,
		array(
			'loading' => 'lazy',
			'style'   => focal_position( $attributes ),
			'sizes'   => '(min-width: 1200px) 480px, (min-width: 992px) 40vw, 100vw',
		)
	)
	: '';

Timber::render( '@lohko/image-text/view.twig', $context );
