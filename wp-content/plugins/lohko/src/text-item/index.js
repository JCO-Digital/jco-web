import { __ } from '@wordpress/i18n';
import { registerBlockType } from '@wordpress/blocks';
import {
	store as blockEditorStore,
	useBlockProps,
	useInnerBlocksProps,
} from '@wordpress/block-editor';
import { useSelect } from '@wordpress/data';

import './style.scss';
import metadata from './block.json';

// What an empty box starts with. The wide one starts like Image and text.
const NARROW_TEMPLATE = [
	[ 'core/heading', { level: 2, placeholder: __( 'Heading', 'lohko' ) } ],
	[ 'core/paragraph', { placeholder: __( 'Text', 'lohko' ) } ],
];
const WIDE_TEMPLATE = [
	...NARROW_TEMPLATE,
	[
		'core/buttons',
		{},
		[ [ 'core/button', { className: 'is-style-link-arrow' } ] ],
	],
];

/**
 * A text box for any normal content. The container locks the two boxes;
 * templateLock false opens the content again.
 *
 * @param {Object} props          Block props.
 * @param {string} props.clientId Block client ID.
 */
function Edit( { clientId } ) {
	const isNarrow = useSelect(
		( select ) =>
			select( blockEditorStore ).getBlockIndex( clientId ) === 0,
		[ clientId ]
	);

	return (
		<div
			{ ...useInnerBlocksProps( useBlockProps(), {
				template: isNarrow ? NARROW_TEMPLATE : WIDE_TEMPLATE,
				templateLock: false,
			} ) }
		/>
	);
}

registerBlockType( metadata.name, {
	edit: Edit,
	save: () => <div { ...useInnerBlocksProps.save( useBlockProps.save() ) } />,
} );
