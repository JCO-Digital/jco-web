import { __ } from '@wordpress/i18n';
import {
	BlockControls,
	InspectorControls,
	LinkControl,
	RichText,
	useBlockProps,
	useSettings,
} from '@wordpress/block-editor';
import {
	BaseControl,
	ColorPalette,
	ExternalLink,
	PanelBody,
	Popover,
	TextControl,
	ToolbarButton,
	ToolbarGroup,
} from '@wordpress/components';
import { useState } from '@wordpress/element';

import { iconClasses } from './icon';

/**
 * The card as it looks on the site: the title and the text are edited in
 * place. The sidebar has the Font Awesome icon and its colour; the card's
 * background and text colours are the block's own colour settings. The link
 * is in the toolbar, as in core blocks.
 *
 * @param {Object}   props               Block props.
 * @param {Object}   props.attributes    Block attributes.
 * @param {Function} props.setAttributes Attribute setter.
 * @param {boolean}  props.isSelected    Whether the block is selected.
 */
export default function Edit( { attributes, setAttributes, isSelected } ) {
	const { icon, iconColor, title, text, url, opensInNewTab } = attributes;
	const [ palette = [] ] = useSettings( 'color.palette' );
	const [ isEditingLink, setIsEditingLink ] = useState( false );
	const [ linkAnchor, setLinkAnchor ] = useState( null );

	const classes = iconClasses( icon );
	const iconColorValue = palette.find(
		( color ) => color.slug === iconColor
	)?.color;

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
				<PanelBody title={ __( 'Icon', 'lohko' ) }>
					<TextControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Font Awesome icon', 'lohko' ) }
						help={
							<>
								{ __(
									'The icon’s classes, e.g. "fa-light fa-house-heart", or paste the whole <i> code from the icon’s page. In the Checklist style of the cards every card has a checkmark instead.',
									'lohko'
								) }{ ' ' }
								<ExternalLink href="https://fontawesome.com/icons">
									{ __( 'Find icons', 'lohko' ) }
								</ExternalLink>
							</>
						}
						value={ icon }
						onChange={ ( value ) =>
							setAttributes( {
								// A pasted <i class="…"> becomes just the classes.
								icon: /class\s*=/i.test( value )
									? iconClasses( value )
									: value,
							} )
						}
					/>
					<BaseControl
						__nextHasNoMarginBottom
						id="lohko-card-item-icon-color"
						label={ __( 'Icon colour', 'lohko' ) }
						help={ __(
							'Without a colour the icon is the same colour as the text.',
							'lohko'
						) }
					>
						<ColorPalette
							colors={ palette }
							disableCustomColors
							value={ iconColorValue }
							onChange={ ( value ) =>
								setAttributes( {
									iconColor:
										palette.find(
											( color ) => color.color === value
										)?.slug ?? '',
								} )
							}
						/>
					</BaseControl>
				</PanelBody>
			</InspectorControls>

			<div { ...useBlockProps() }>
				{ classes && (
					<div
						className="lohko-card-item__icon"
						style={
							iconColor
								? {
										color: `var(--wp--preset--color--${ iconColor })`,
									}
								: undefined
						}
					>
						<i className={ classes } aria-hidden="true" />
					</div>
				) }
				<RichText
					tagName="h3"
					className="lohko-card-item__title"
					allowedFormats={ [] }
					placeholder={ __( 'Title (optional)', 'lohko' ) }
					value={ title }
					onChange={ ( value ) => setAttributes( { title: value } ) }
				/>
				<RichText
					tagName="p"
					className="lohko-card-item__text"
					allowedFormats={ [ 'core/bold', 'core/italic' ] }
					placeholder={ __( 'Text', 'lohko' ) }
					value={ text }
					onChange={ ( value ) => setAttributes( { text: value } ) }
				/>
			</div>
		</>
	);
}
