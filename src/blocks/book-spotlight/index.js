import { registerBlockType } from '@wordpress/blocks';

import './style.scss';
import Edit from './edit';
import metadata from './block.json';

// Dynamic block: render.php builds the markup.
registerBlockType( metadata.name, {
	edit: Edit,
	save: () => null,
} );
