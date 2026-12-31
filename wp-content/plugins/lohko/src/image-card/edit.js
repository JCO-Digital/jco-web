import { __ } from '@wordpress/i18n';
import {
	BlockControls,
	InspectorControls,
	LinkControl,
	MediaPlaceholder,
	RichText,
	useBlockProps,
} from '@wordpress/block-editor';
import {
	FocalPointPicker,
	PanelBody,
	Popover,
	ToolbarButton,
	ToolbarGroup,
} from '@wordpress/components';
import { useState } from '@wordpress/element';

import ImageControl, { useMedia } from '../shared/image-control';

/**
 * The card as it looks on the site: the title, the text and the link's text
 * are edited in place. The image and its focal point are in the sidebar, the
 * link's address in the toolbar, as in core blocks.
 *
 * @param {Object}   props               Block props.
 * @param {Object}   props.attributes    Block attributes.
 * @param {Function} props.setAttributes Attribute setter.
 * @param {boolean}  props.isSelected    Whether the block is selected.
 */
export default function Edit( { attributes, setAttributes, isSelected } ) {
	const { imageId, focalPoint, title, text, linkText, url, opensInNewTab } =
		attributes;
	const { url: imageUrl } = useMedia( imageId, 'large' );
	const [ isEditingLink, setIsEditingLink ] = useState( false );
	const [ linkAnchor, setLinkAnchor ] = useState( null );

	return (
		<>
			<BlockControls>
				<ToolbarGroup>
					<ToolbarButton
						ref={ setLinkAnchor }
						icon="admin-links"
						label={ __( 'Link', 'lohko' ) }
						onClick={ () => setIsEditingLink( true ) }
						isPressed={ !! url }
					/>
					{ !! url && (
						<ToolbarButton
							icon="editor-unlink"
							label={ __( 'Remove link', 'lohko' ) }
							onClick={ () =>
								setAttributes( {
									url: '',
									opensInNewTab: false,
								} )
							}
						/>
					) }
				</ToolbarGroup>
			</BlockControls>

			{ isSelected && isEditingLink && (
				<Popover
					anchor={ linkAnchor }
					placement="bottom"
					onClose={ () => setIsEditingLink( false ) }
					focusOnMount="firstElement"
				>
					<LinkControl
						value={ { url, opensInNewTab } }
						onChange={ ( value ) =>
							setAttributes( {
								url: value.url ?? '',
								opensInNewTab: !! value.opensInNewTab,
							} )
						}
						onRemove={ () => {
							setAttributes( { url: '', opensInNewTab: false } );
							setIsEditingLink( false );
						} }
					/>
				</Popover>
			) }

			<InspectorControls>
				<PanelBody title={ __( 'Image', 'lohko' ) }>
					<ImageControl
						label={ __( 'Image', 'lohko' ) }
						help={ __(
							'Decorative: screen readers skip it. At least 600 × 600 px.',
							'lohko'
						) }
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
				</PanelBody>
			</InspectorControls>

			<div { ...useBlockProps() }>
				<div className="lohko-image-card__image">
					{ imageUrl ? (
						<img
							src={ imageUrl }
							alt=""
							style={ {
								objectPosition: `${ ( focalPoint?.x ?? 0.5 ) * 100 }% ${ ( focalPoint?.y ?? 0.5 ) * 100 }%`,
							} }
						/>
					) : (
						! imageId && (
							<MediaPlaceholder
								icon="format-image"
								labels={ {
									title: __( 'Image', 'lohko' ),
									instructions: '',
								} }
								allowedTypes={ [ 'image' ] }
								accept="image/*"
								onSelect={ ( media ) =>
									setAttributes( { imageId: media.id } )
								}
							/>
						)
					) }
				</div>
				<div className="lohko-image-card__content">
					<RichText
						tagName="h3"
						className="lohko-image-card__title"
						allowedFormats={ [] }
						placeholder={ __( 'Title', 'lohko' ) }
						value={ title }
						onChange={ ( value ) =>
							setAttributes( { title: value } )
						}
					/>
					<RichText
						tagName="p"
						className="lohko-image-card__text"
						allowedFormats={ [ 'core/bold', 'core/italic' ] }
						placeholder={ __( 'Text', 'lohko' ) }
						value={ text }
						onChange={ ( value ) =>
							setAttributes( { text: value } )
						}
					/>
					<div className="lohko-image-card__link">
						<RichText
							tagName="span"
							allowedFormats={ [] }
							disableLineBreaks
							placeholder={ __( 'Link text', 'lohko' ) }
							value={ linkText }
							onChange={ ( value ) =>
								setAttributes( { linkText: value } )
							}
						/>
					</div>
				</div>
			</div>
		</>
	);
}
