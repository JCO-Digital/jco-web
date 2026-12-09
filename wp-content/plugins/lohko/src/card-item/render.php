<?php
/**
 * Render a card: a Font Awesome icon, a title and a text. With a link the
 * whole card is the link (an <a> instead of a <div>).
 *
 * @package Jcore\Lohko
 *
 * @var array $attributes Block attributes.
 */

namespace Jcore\Lohko;

use Timber\Timber;

// Font Awesome classes only: words of letters, digits and dashes (as in icon.js).
$icon_classes = implode(
	' ',
	array_filter(
		preg_split( '/\s+/', (string) ( $attributes['icon'] ?? '' ) ),
		static fn( $word ) => (bool) preg_match( '/^[a-z0-9-]+$/', $word )
	)
);
$icon_color   = sanitize_key( (string) ( $attributes['iconColor'] ?? '' ) );

$url          = (string) ( $attributes['url'] ?? '' );
$new_tab      = ! empty( $attributes['opensInNewTab'] );
$link_attrs   = $url
	? array(
		'href'   => esc_url( $url ),
		'target' => $new_tab ? '_blank' : null,
		'rel'    => $new_tab ? 'noopener' : null,
	)
	: array();

$context               = block_context( $attributes, array_filter( $link_attrs ) );
$context['tag']        = $url ? 'a' : 'div';
$context['icon']       = $icon_classes;
$context['icon_style'] = $icon_color ? 'color: var(--wp--preset--color--' . $icon_color . ');' : '';
$context['title']      = wp_kses_post( (string) ( $attributes['title'] ?? '' ) );
$context['text']       = wp_kses_post( (string) ( $attributes['text'] ?? '' ) );

Timber::render( '@lohko/card-item/view.twig', $context );
