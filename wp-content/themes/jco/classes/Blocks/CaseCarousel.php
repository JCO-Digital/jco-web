<?php
/**
 * Case carousel
 *
 * @package Jcore\Ilme\Blocks
 */

namespace Jcore\Ilme\Blocks;

use Jcore\Ydin\Blocks\Block;

/**
 * Carousel of handpicked cases.
 */
class CaseCarousel extends Block {
	/**
	 * The block name, will be transformed to be compliant with Gutenberg.
	 *
	 * @var string
	 */
	protected static string $name = 'Case_carousel';

	/**
	 * Block description.
	 *
	 * @var string
	 */
	protected static string $description = 'Carousel of handpicked cases';

	/**
	 * Dashicon.
	 *
	 * @var string
	 */
	protected static string $icon = 'slides';

	/**
	 * Keywords for the block.
	 *
	 * @var array
	 */
	protected static array $keywords = array( 'Carousel', 'Case', 'Cases', 'Slider' );

	/**
	 * Supported features.
	 *
	 * @var array
	 */
	protected static array $supports = array(
		'align' => array( 'wide', 'full' ),
	);

	/**
	 * Script to load when block is loaded on page.
	 *
	 * @var string
	 */
	protected string $script_name = 'case-carousel';

	/**
	 * Path to the script to load on page.
	 *
	 * @var string
	 */
	protected string $script_path = '/dist/js/case-carousel.js';

	/**
	 * Registers the fields
	 *
	 * @return array
	 */
	public function register_fields(): array {
		return array(
			array(
				'key'   => 'field_case_carousel_title',
				'label' => 'Title',
				'name'  => 'title',
				'type'  => 'text',
			),
			array(
				'key'           => 'field_case_carousel_cases',
				'label'         => 'Cases',
				'name'          => 'cases',
				'type'          => 'relationship',
				'instructions'  => 'Choose the cases to show, in order.',
				'required'      => 0,
				'post_type'     => array( 'case' ),
				'post_status'   => array( 'publish' ),
				'filters'       => array( 'search', 'taxonomy' ),
				'return_format' => 'id',
			),
		);
	}

	/**
	 * Adds the chosen cases to the context.
	 *
	 * @param array $context Timber render context.
	 * @param array $fields  ACF fields.
	 *
	 * @return array
	 */
	protected function populate_context( array $context, array $fields ): array {
		$context['fields'] = $fields;
		$context['query']  = array();

		if ( ! empty( $fields['cases'] ) ) {
			$wp_query = new \WP_Query(
				array(
					'post_type'      => 'case',
					'post__in'       => $fields['cases'],
					'orderby'        => 'post__in',
					'post_status'    => 'publish',
					'posts_per_page' => -1,
				)
			);

			$context['query'] = new \Timber\PostQuery( $wp_query );
		}

		return $context;
	}
}
