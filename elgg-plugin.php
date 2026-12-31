<?php
/**
 * Elgg Multilingual Content
 * @package multilingual
 */

use Multilingual\Elgg\Bootstrap;

require_once(dirname(__FILE__) . '/lib/events.php');
require_once(dirname(__FILE__) . '/lib/functions.php'); 

return [
    'plugin' => [
        'name' => 'Multilingual Content',
		'version' => '7.5',
		'dependencies' => [
			// site pages routes are replaced after these plugins have registered theirs
			'externalpages' => [
				'position' => 'after',
				'must_be_active' => false,
			],
			'externalpages_extended' => [
				'position' => 'after',
				'must_be_active' => false,
			],
		],
	],	
    'bootstrap' => Bootstrap::class,
	'actions' => [
		'multilingual/translate' => [],
	],
	'routes' => [
		'translation:subtype:edit' => [
            'path' => '/translation/edit/{guid}',
            'resource' => 'multilingual/translation_edit',
        ],
	],
	'widgets' => [],
	'views' => [
		'default' => [
			'multilingual/jquery-ui/' => __DIR__ . '/vendors/jquery/ui/',
		],
	],
	'settings' => [
		'ml_pages' => 'yes',
		'ml_externalpages' => 'yes',
	],
	'upgrades' => [],
];
