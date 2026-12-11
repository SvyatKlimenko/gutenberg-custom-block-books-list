// Default @wordpress/scripts config (blocks from src/blocks) plus the editor sidebar panel.
const defaultConfig = require( '@wordpress/scripts/config/webpack.config' );

const withEditorEntry = ( config ) => ( {
	...config,
	entry: async () => {
		const base =
			typeof config.entry === 'function'
				? await config.entry()
				: config.entry;
		return {
			...base,
			'editor/book-details': './src/editor/book-details.js',
		};
	},
} );

module.exports = Array.isArray( defaultConfig )
	? defaultConfig.map( withEditorEntry )
	: withEditorEntry( defaultConfig );
