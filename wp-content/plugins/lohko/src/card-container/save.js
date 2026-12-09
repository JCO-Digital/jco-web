import { useBlockProps, useInnerBlocksProps } from '@wordpress/block-editor';

/**
 * The grid and the cards. The cards render on the server, so only this
 * wrapper is saved.
 *
 * @param {Object} props            Block props.
 * @param {Object} props.attributes Block attributes.
 */
export default function save( { attributes } ) {
	return (
		<div
			{ ...useInnerBlocksProps.save(
				useBlockProps.save( {
					className: `columns-${ attributes.columns }`,
				} )
			) }
		/>
	);
}
