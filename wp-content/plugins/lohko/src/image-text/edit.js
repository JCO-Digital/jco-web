import { __ } from '@wordpress/i18n';
import {
	BlockControls,
	InspectorControls,
	MediaPlaceholder,
	useBlockProps,
	useInnerBlocksProps,
} from '@wordpress/block-editor';
import {
	FocalPointPicker,
	PanelBody,
	ToggleControl,
	ToolbarButton,
	ToolbarGroup,
} from '@wordpress/components';

import ImageControl, { useMedia } from '../shared/image-control';

// A heading, a text and a text link with an arrow (button style "Link with arrow").
const TEMPLATE = [
	[ 'core/heading', { level: 2, placeholder: __( 'Heading', 'lohko' ) } ],
	[ 'core/paragraph', { placeholder: __( 'Text', 'lohko' ) } ],
	[
		'core/buttons',
		{},
		[ [ 'core/button', { className: 'is-style-link-arrow' } ] ],
	],
];

/**
 * The block as it looks on the site: the image on one side, the text box
 * with its inner blocks on the other. The image, its focal point and its
 * side are in the sidebar; the side also has a toolbar button.
 *
 * @param {Object}   props               Block props.
 * @param {Object}   props.attributes    Block attributes.
 * @param {Function} props.setAttributes Attribute setter.
 */
export default function Edit( { attributes, setAttributes } ) {
	const { imageId, focalPoint, imageRight } = attributes;
	const { url: imageUrl } = useMedia( imageId, 'large' );
	const contentProps = useInnerBlocksProps(
		{ className: 'lohko-image-text__content' },
		{ template: TEMPLATE }
	);

	return (
		<>
			<BlockControls>
				<ToolbarGroup>
					<ToolbarButton
						icon={
							imageRight ? 'align-pull-left' : 'align-pull-right'
						}
						label={
							imageRight
								? __( 'Image on the left', 'lohko' )
								: __( 'Image on the right', 'lohko' )
						}
						onClick={ () =>
							setAttributes( { imageRight: ! imageRight } )
						}
					/>
				</ToolbarGroup>
			</BlockControls>
			<InspectorControls>
				<PanelBody title={ __( 'Image', 'lohko' ) }>
					<ImageControl
						label={ __( 'Image', 'lohko' ) }
						value={ imageId }
						onChange={ ( value ) =>
							setAttributes( { imageId: value } )
						}
					/>
					{ !! imageUrl && (
						<FocalPointPicker
							__nextHasNoMarginBottom
							label={ __( 'Focal point', 'lohko' ) }
							help={ __(
								'The crop stays around this point.',
								'lohko'
							) }
							url={ imageUrl }
							value={ focalPoint }
							onChange={ ( value ) =>
								setAttributes( { focalPoint: value } )
							}
						/>
					) }
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __( 'Image on the right', 'lohko' ) }
						help={ __(
							'On phones the image is always above the text.',
							'lohko'
						) }
						checked={ imageRight }
						onChange={ ( value ) =>
							setAttributes( { imageRight: value } )
						}
					/>
				</PanelBody>
			</InspectorControls>
			<div
				{ ...useBlockProps( {
					className: imageRight ? 'is-image-right' : undefined,
				} ) }
			>
				<div className="lohko-image-text__image">
					{ imageUrl ? (
						<img
							src={ imageUrl }
							alt=""
							style={ {
								objectPosition: `${ ( focalPoint?.x ?? 0.5 ) * 100 }% ${ ( focalPoint?.y ?? 0.5 ) * 100 }%`,
							} }
						/>
					) : (
						<MediaPlaceholder
							icon="format-image"
							labels={ { title: __( 'Image', 'lohko' ) } }
							allowedTypes={ [ 'image' ] }
							accept="image/*"
							onSelect={ ( media ) =>
								setAttributes( { imageId: media.id } )
							}
						/>
					) }
				</div>
				<div { ...contentProps } />
			</div>
		</>
	);
}
