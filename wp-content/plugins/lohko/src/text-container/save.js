import { useBlockProps, useInnerBlocksProps } from '@wordpress/block-editor';

/**
 * The grid with its two text boxes.
 *
 * @param {Object} props            Block props.
 * @param {Object} props.attributes Block attributes.
 */
export default function save( { attributes } ) {
	return (
		<div
			{ ...useInnerBlocksProps.save(
				useBlockProps.save( {
					className: attributes.narrowRight
						? 'is-narrow-right'
						: undefined,
				} )
			) }
		/>
	);
}
