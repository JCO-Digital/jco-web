import { registerBlockType } from '@wordpress/blocks';

import './style.scss';
import Edit from './edit';
import metadata from './block.json';

registerBlockType( metadata.name, {
	edit: Edit,
	// Rendered on the server (render.php), so nothing is saved but the comment.
	save: () => null,
} );
