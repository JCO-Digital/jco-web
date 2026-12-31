import { useBlockProps, useInnerBlocksProps } from '@wordpress/block-editor';

/**
 * The wrapper and the grid. The cards render on the server.
 */
export default function save() {
	return (
		<div { ...useBlockProps.save() }>
			<div
				{ ...useInnerBlocksProps.save( {
					className: 'lohko-image-cards__grid',
				} ) }
			/>
		</div>
	);
}
