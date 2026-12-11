<?php
// This file is generated. Do not modify it manually.
return array(
	'book-spotlight' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'custom-block/book-spotlight',
		'version' => '1.3.0',
		'title' => 'Book Spotlight',
		'category' => 'widgets',
		'icon' => 'star-filled',
		'description' => 'One book, large: cover, author, genres, description and an optional quote. Pick a book or show the latest one.',
		'keywords' => array(
			'books',
			'featured',
			'hero'
		),
		'supports' => array(
			'html' => false,
			'align' => array(
				'wide',
				'full'
			),
			'spacing' => array(
				'margin' => true,
				'padding' => true
			)
		),
		'attributes' => array(
			'bookId' => array(
				'type' => 'integer',
				'default' => 0
			),
			'eyebrow' => array(
				'type' => 'string',
				'default' => 'Book of the week'
			),
			'quote' => array(
				'type' => 'string',
				'default' => ''
			),
			'linkText' => array(
				'type' => 'string',
				'default' => 'Read about the book'
			)
		),
		'textdomain' => 'books-list-block',
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'books-list' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'custom-block/books-list',
		'version' => '1.3.0',
		'title' => 'Books List',
		'category' => 'widgets',
		'icon' => 'book',
		'description' => 'Shows the latest books with covers, authors and short descriptions, as a list or a shelf of covers. Rendered on the server, so the list is always current.',
		'keywords' => array(
			'books',
			'list',
			'library'
		),
		'example' => array(
			'attributes' => array(
				'heading' => 'Latest books',
				'count' => 3
			)
		),
		'supports' => array(
			'html' => false,
			'align' => array(
				'wide'
			),
			'spacing' => array(
				'margin' => true,
				'padding' => true
			)
		),
		'attributes' => array(
			'heading' => array(
				'type' => 'string',
				'default' => 'Latest books'
			),
			'count' => array(
				'type' => 'integer',
				'default' => 5
			),
			'showDate' => array(
				'type' => 'boolean',
				'default' => true
			),
			'showCover' => array(
				'type' => 'boolean',
				'default' => true
			),
			'showExcerpt' => array(
				'type' => 'boolean',
				'default' => false
			),
			'genre' => array(
				'type' => 'string',
				'default' => ''
			)
		),
		'styles' => array(
			array(
				'name' => 'default',
				'label' => 'List',
				'isDefault' => true
			),
			array(
				'name' => 'shelf',
				'label' => 'Shelf'
			)
		),
		'textdomain' => 'books-list-block',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	)
);
