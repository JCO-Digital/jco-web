import { __ } from '@wordpress/i18n';
import {
	InspectorControls,
	useBlockProps,
	useInnerBlocksProps,
} from '@wordpress/block-editor';
import { PanelBody, RangeControl } from '@wordpress/components';

const TEMPLATE = [
	[ 'lohko/card-item' ],
	[ 'lohko/card-item' ],
	[ 'lohko/card-item' ],
];

/**
 * The grid of cards; the number of columns on desktop is in the sidebar.
 *
 * @param {Object}   props               Block props.
 * @param {Object}   props.attributes    Block attributes.
 * @param {Function} props.setAttributes Attribute setter.
 */
export default function Edit( { attributes, setAttributes } ) {
	const { columns } = attributes;
	const innerBlocksProps = useInnerBlocksProps(
		useBlockProps( { className: `columns-${ columns }` } ),
		{
			allowedBlocks: [ 'lohko/card-item' ],
			template: TEMPLATE,
			orientation: 'horizontal',
		}
	);

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Settings', 'lohko' ) }>
					<RangeControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Columns on desktop', 'lohko' ) }
						min={ 2 }
						max={ 4 }
						value={ columns }
						onChange={ ( value ) =>
							setAttributes( { columns: value } )
						}
					/>
				</PanelBody>
			</InspectorControls>
			<div { ...innerBlocksProps } />
		</>
	);
}
