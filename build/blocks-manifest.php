<?php
// This file is generated. Do not modify it manually.
return array(
	'gutenberg-custom-blocks' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'custom-block/books-list',
		'version' => '0.1.0',
		'title' => 'Custom Books list',
		'category' => 'widgets',
		'icon' => 'smiley',
		'description' => 'Example block scaffolded with Create Block tool.',
		'example' => array(
			
		),
		'supports' => array(
			'html' => false
		),
		'attributes' => array(
			'heading' => array(
				'type' => 'string',
				'default' => 'Book List'
			),
			'books' => array(
				'type' => 'array',
				'default' => array(
					
				)
			)
		),
		'textdomain' => 'custom-block/books-list',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'viewScript' => 'file:./frontend.js',
		'render' => 'file:./render.php'
	)
);
