import { __ } from '@wordpress/i18n';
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
	Spinner,
	ToggleControl,
} from '@wordpress/components';

import './editor.scss';

/**
 * Editor view: the heading is edited inline, the list is a live preview
 * loaded from the plugin's REST endpoint (apiFetch adds the REST root and nonce).
 *
 * @param {Object}   props
 * @param {Object}   props.attributes
 * @param {Function} props.setAttributes
 */
export default function Edit( { attributes, setAttributes } ) {
	const { heading, count, showDate } = attributes;
	const [ books, setBooks ] = useState( [] );
	const [ status, setStatus ] = useState( 'loading' );

	useEffect( () => {
		let isCurrent = true;
		setStatus( 'loading' );

		apiFetch( {
			path: addQueryArgs( '/books-list-block/v1/books', {
				per_page: count,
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
	}, [ count ] );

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

			<div { ...useBlockProps( { className: 'books-list' } ) }>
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
					<ul className="books-list__items">
						{ books.map( ( book ) => (
							<li key={ book.id } className="books-list__item">
								<span className="books-list__book">
									{ book.title }
								</span>
								<span className="books-list__author">
									{ book.author }
								</span>
								{ showDate && (
									<time className="books-list__date">
										{ book.date }
									</time>
								) }
							</li>
						) ) }
					</ul>
				) }
			</div>
		</>
	);
}
