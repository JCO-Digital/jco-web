import { useBlockProps, useInnerBlocksProps } from '@wordpress/block-editor';

const TEMPLATE = [ [ 'lohko/image-card' ], [ 'lohko/image-card' ] ];

/**
 * The grid of cards. The grid is inside the block's wrapper, because the
 * wrapper is the container whose width decides the layout (see style.scss).
 */
export default function Edit() {
	const gridProps = useInnerBlocksProps(
		{ className: 'lohko-image-cards__grid' },
		{
			allowedBlocks: [ 'lohko/image-card' ],
			template: TEMPLATE,
			orientation: 'horizontal',
		}
	);

	return (
		<div { ...useBlockProps() }>
			<div { ...gridProps } />
		</div>
	);
}
