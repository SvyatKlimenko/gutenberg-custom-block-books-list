import { __ } from '@wordpress/i18n';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import {
	PanelBody,
	SelectControl,
	TextControl,
	TextareaControl,
	Disabled,
} from '@wordpress/components';
import { useSelect } from '@wordpress/data';
import { store as coreStore } from '@wordpress/core-data';
import { decodeEntities } from '@wordpress/html-entities';
import ServerSideRender from '@wordpress/server-side-render';

/**
 * Settings in the sidebar, live preview from render.php through the block renderer.
 *
 * @param {Object}                  props
 * @param {Object}                  props.attributes
 * @param {(attrs: Object) => void} props.setAttributes
 */
export default function Edit( { attributes, setAttributes } ) {
	const { bookId, eyebrow, quote, linkText } = attributes;
	const books = useSelect(
		( select ) =>
			select( coreStore ).getEntityRecords( 'postType', 'books', {
				per_page: 50,
				status: 'publish',
				_fields: 'id,title',
			} ),
		[]
	);

	const options = [
		{ label: __( 'Latest book', 'books-list-block' ), value: 0 },
		...( books || [] ).map( ( book ) => ( {
			label: decodeEntities( book.title.rendered ),
			value: book.id,
		} ) ),
	];

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Spotlight', 'books-list-block' ) }>
					<SelectControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Book', 'books-list-block' ) }
						value={ bookId }
						options={ options }
						onChange={ ( value ) =>
							setAttributes( { bookId: parseInt( value, 10 ) } )
						}
					/>
					<TextControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Small label', 'books-list-block' ) }
						value={ eyebrow }
						onChange={ ( value ) =>
							setAttributes( { eyebrow: value } )
						}
					/>
					<TextareaControl
						__nextHasNoMarginBottom
						label={ __( 'Quote (optional)', 'books-list-block' ) }
						value={ quote }
						onChange={ ( value ) =>
							setAttributes( { quote: value } )
						}
					/>
					<TextControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Link text', 'books-list-block' ) }
						value={ linkText }
						onChange={ ( value ) =>
							setAttributes( { linkText: value } )
						}
					/>
				</PanelBody>
			</InspectorControls>
			<div { ...useBlockProps() }>
				<Disabled>
					<ServerSideRender
						block="custom-block/book-spotlight"
						attributes={ attributes }
					/>
				</Disabled>
			</div>
		</>
	);
}
