import { __ } from '@wordpress/i18n';
import {
	BlockControls,
	InspectorControls,
	useBlockProps,
	useInnerBlocksProps,
} from '@wordpress/block-editor';
import {
	PanelBody,
	ToggleControl,
	ToolbarButton,
	ToolbarGroup,
} from '@wordpress/components';

// Only the two boxes, without content: with templateLock "all" WordPress puts
// the template back each time the editor opens, so any content listed here
// would replace what the editor has written. The boxes have their own template.
const TEMPLATE = [ [ 'lohko/text-item' ], [ 'lohko/text-item' ] ];

/**
 * Two text boxes side by side. There are always two, so the boxes are locked;
 * what is inside them is free. The side of the narrow box is in the sidebar
 * and the toolbar.
 *
 * @param {Object}   props               Block props.
 * @param {Object}   props.attributes    Block attributes.
 * @param {Function} props.setAttributes Attribute setter.
 */
export default function Edit( { attributes, setAttributes } ) {
	const { narrowRight } = attributes;
	const innerBlocksProps = useInnerBlocksProps(
		useBlockProps( {
			className: narrowRight ? 'is-narrow-right' : undefined,
		} ),
		{
			allowedBlocks: [ 'lohko/text-item' ],
			template: TEMPLATE,
			templateLock: 'all',
			orientation: 'horizontal',
		}
	);

	return (
		<>
			<BlockControls>
				<ToolbarGroup>
					<ToolbarButton
						icon={
							narrowRight ? 'align-pull-left' : 'align-pull-right'
						}
						label={
							narrowRight
								? __( 'Narrow text on the left', 'lohko' )
								: __( 'Narrow text on the right', 'lohko' )
						}
						onClick={ () =>
							setAttributes( { narrowRight: ! narrowRight } )
						}
					/>
				</ToolbarGroup>
			</BlockControls>
			<InspectorControls>
				<PanelBody title={ __( 'Settings', 'lohko' ) }>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __( 'Narrow text on the right', 'lohko' ) }
						help={ __(
							'On phones the narrow text is always first.',
							'lohko'
						) }
						checked={ narrowRight }
						onChange={ ( value ) =>
							setAttributes( { narrowRight: value } )
						}
					/>
				</PanelBody>
			</InspectorControls>
			<div { ...innerBlocksProps } />
		</>
	);
}
