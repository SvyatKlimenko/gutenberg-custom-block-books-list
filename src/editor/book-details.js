import { __ } from '@wordpress/i18n';
import { registerPlugin } from '@wordpress/plugins';
import { PluginDocumentSettingPanel } from '@wordpress/editor';
import { TextControl } from '@wordpress/components';
import { useSelect } from '@wordpress/data';
import { useEntityProp } from '@wordpress/core-data';

/**
 * "Book details" panel in the document sidebar: author and first-published year,
 * saved as the registered post meta (book_author, book_year).
 */
function BookDetailsPanel() {
	const postType = useSelect(
		( select ) => select( 'core/editor' ).getCurrentPostType(),
		[]
	);
	const [ meta, setMeta ] = useEntityProp( 'postType', 'books', 'meta' );

	if ( postType !== 'books' || ! meta ) {
		return null;
	}

	return (
		<PluginDocumentSettingPanel
			name="books-list-block-details"
			title={ __( 'Book details', 'books-list-block' ) }
		>
			<TextControl
				__nextHasNoMarginBottom
				__next40pxDefaultSize
				label={ __( 'Author', 'books-list-block' ) }
				value={ meta.book_author || '' }
				onChange={ ( value ) =>
					setMeta( { ...meta, book_author: value } )
				}
			/>
			<div style={ { height: 16 } } />
			<TextControl
				__nextHasNoMarginBottom
				__next40pxDefaultSize
				type="number"
				min={ 1 }
				max={ 2100 }
				label={ __( 'First published (year)', 'books-list-block' ) }
				help={ __(
					'Shown next to the author. The short description comes from the Excerpt panel.',
					'books-list-block'
				) }
				value={ meta.book_year ? String( meta.book_year ) : '' }
				onChange={ ( value ) =>
					setMeta( {
						...meta,
						book_year: value ? parseInt( value, 10 ) || 0 : 0,
					} )
				}
			/>
		</PluginDocumentSettingPanel>
	);
}

registerPlugin( 'books-list-block-details', { render: BookDetailsPanel } );
