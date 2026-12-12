import { __, sprintf } from '@wordpress/i18n';
import apiFetch from '@wordpress/api-fetch';
import { addQueryArgs } from '@wordpress/url';
import { useEffect, useState } from '@wordpress/element';
import {
	InspectorControls,
	RichText,
	useBlockProps,
} from '@wordpress/block-editor';
import {
	PanelBody,
	RangeControl,
	SelectControl,
	Spinner,
	ToggleControl,
} from '@wordpress/components';

import { useSelect } from '@wordpress/data';
import { store as coreStore } from '@wordpress/core-data';
import { decodeEntities } from '@wordpress/html-entities';

import './editor.scss';

/**
 * Book cover, or a colored placeholder with the first letter of the title.
 *
 * @param {Object} props
 * @param {Object} props.book
 */
function Cover( { book } ) {
	if ( book.cover ) {
		return (
			<img
				className="books-list__cover"
				src={ book.cover }
				alt=""
				width="64"
				height="96"
			/>
		);
	}
	return (
		<span
			className="books-list__cover books-list__cover--placeholder"
			style={ { '--book-hue': ( book.id * 47 ) % 360 } }
			aria-hidden="true"
		>
			<span>{ book.title.slice( 0, 1 ) }</span>
		</span>
	);
}

/**
 * Editor view: the heading is edited inline, the list is a live preview
 * loaded from the plugin's REST endpoint (apiFetch adds the REST root and nonce).
 *
 * @param {Object}                  props
 * @param {Object}                  props.attributes
 * @param {(attrs: Object) => void} props.setAttributes
 */
export default function Edit( { attributes, setAttributes } ) {
	const { heading, count, showDate, showCover, showExcerpt, genre } =
		attributes;
	const genres = useSelect(
		( select ) =>
			select( coreStore ).getEntityRecords( 'taxonomy', 'book_genre', {
				per_page: 100,
				hide_empty: true,
			} ),
		[]
	);
	const [ books, setBooks ] = useState( [] );
	const [ status, setStatus ] = useState( 'loading' );

	useEffect( () => {
		let isCurrent = true;
		setStatus( 'loading' );

		apiFetch( {
			path: addQueryArgs( '/books-list-block/v1/books', {
				per_page: count,
				genre,
			} ),
		} )
			.then( ( data ) => {
				if ( isCurrent ) {
					setBooks( data );
					setStatus( 'ready' );
				}
			} )
			.catch( () => isCurrent && setStatus( 'error' ) );

		return () => {
			isCurrent = false;
		};
	}, [ count, genre ] );

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Settings', 'books-list-block' ) }>
					<RangeControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Number of books', 'books-list-block' ) }
						value={ count }
						onChange={ ( value ) =>
							setAttributes( { count: value } )
						}
						min={ 1 }
						max={ 20 }
					/>
					<SelectControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Genre', 'books-list-block' ) }
						help={ __(
							'On a genre page, "All genres" lists that genre.',
							'books-list-block'
						) }
						value={ genre }
						options={ [
							{
								label: __( 'All genres', 'books-list-block' ),
								value: '',
							},
							...( genres || [] ).map( ( term ) => ( {
								label: decodeEntities( term.name ),
								value: term.slug,
							} ) ),
						] }
						onChange={ ( value ) =>
							setAttributes( { genre: value } )
						}
					/>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __( 'Show covers', 'books-list-block' ) }
						checked={ showCover }
						onChange={ ( value ) =>
							setAttributes( { showCover: value } )
						}
					/>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __( 'Show descriptions', 'books-list-block' ) }
						help={ __(
							'Uses the excerpt of each book.',
							'books-list-block'
						) }
						checked={ showExcerpt }
						onChange={ ( value ) =>
							setAttributes( { showExcerpt: value } )
						}
					/>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __( 'Show date', 'books-list-block' ) }
						checked={ showDate }
						onChange={ ( value ) =>
							setAttributes( { showDate: value } )
						}
					/>
				</PanelBody>
			</InspectorControls>

			<section
				{ ...useBlockProps( {
					className: showCover
						? 'books-list has-covers'
						: 'books-list',
				} ) }
			>
				<RichText
					tagName="h2"
					className="books-list__title"
					value={ heading }
					onChange={ ( value ) =>
						setAttributes( { heading: value } )
					}
					placeholder={ __( 'Heading…', 'books-list-block' ) }
				/>

				{ status === 'loading' && <Spinner /> }
				{ status === 'error' && (
					<p className="books-list__empty">
						{ __( 'Could not load books.', 'books-list-block' ) }
					</p>
				) }
				{ status === 'ready' && books.length === 0 && (
					<p className="books-list__empty">
						{ __( 'No books yet.', 'books-list-block' ) }
					</p>
				) }
				{ status === 'ready' && books.length > 0 && (
					<ol className="books-list__items">
						{ books.map( ( book ) => (
							<li key={ book.id } className="books-list__item">
								{ showCover && <Cover book={ book } /> }
								<div className="books-list__body">
									<span className="books-list__book">
										{ book.title }
									</span>
									<span className="books-list__author">
										{ sprintf(
											/* translators: %s: book author */
											__( 'by %s', 'books-list-block' ),
											book.author
										) }
										{ book.year > 0 && (
											<>
												{ ' ' }
												<span className="books-list__year">
													{ book.year }
												</span>
											</>
										) }
									</span>
									{ showExcerpt && book.excerpt && (
										<p className="books-list__excerpt">
											{ book.excerpt }
										</p>
									) }
									{ showDate && (
										<span className="books-list__date">
											{ sprintf(
												/* translators: %s: date the book was added */
												__(
													'Added %s',
													'books-list-block'
												),
												book.date
											) }
										</span>
									) }
								</div>
							</li>
						) ) }
					</ol>
				) }
			</section>
		</>
	);
}
