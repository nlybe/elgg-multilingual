<?php
/**
 * View for page object
 *
 * @uses $vars['entity']   The page object
 * @uses $vars['revision'] This parameter not supported by elgg_view_entity()
 */

use Multilingual\MultilingualOptions;

$entity = elgg_extract('entity', $vars);
$revision = elgg_extract('revision', $vars, false);
if (!$entity instanceof ElggPage) {
	return;
}

// pages used to use Public for write access
if ($entity->write_access_id == ACCESS_PUBLIC) {
	// this works because this metadata is public
	$entity->write_access_id = ACCESS_LOGGED_IN;
}

if ($revision) {
	$annotation = $revision;
} else {
	$current_lang = elgg_get_current_language();
	$annotation_name = 'page_'.$current_lang;
	if (MultilingualOptions::checkIfDefaultLang($current_lang)) {
		$annotation_name = 'page';
	}
	$annotation = $entity->getAnnotations([
		'annotation_name' => $annotation_name,
		'limit' => 1,
		'order_by' => [
			new \Elgg\Database\Clauses\OrderByClause('a_table.time_created', 'desc'),
			new \Elgg\Database\Clauses\OrderByClause('a_table.id', 'desc'),
		],
	]);

	if (!$annotation) {
		$annotation = $entity->getAnnotations([
			'annotation_name' => 'page',
			'limit' => 1,
			'order_by' => [
				new \Elgg\Database\Clauses\OrderByClause('a_table.time_created', 'desc'),
				new \Elgg\Database\Clauses\OrderByClause('a_table.id', 'desc'),
			],
		]);
	}

	if ($annotation) {
		$annotation = $annotation[0];
	} else {
		elgg_log("Failed to access annotation for page with GUID {$entity->guid}", 'WARNING');
		return;
	}
}

if (!$annotation instanceof ElggAnnotation) {
	return;
}

$icon_entity = null;
$byline_owner_entity = null;
$metadata = null;
// If we're looking at a revision, display annotation menu
if ($revision) {
	$metadata = elgg_view_menu('annotation', [
		'annotation' => $annotation,
		'class' => 'elgg-menu-hz',
		'prepare_dropdown' => true,
	]);

	$owner = $annotation->getOwnerEntity();
	if ($owner instanceof \ElggEntity) {
		$icon_entity = $owner;
		$byline_owner_entity = $owner;
	}
}

if (elgg_extract('full_view', $vars)) {
	$body = elgg_view('output/longtext', ['value' => MultilingualOptions::getFieldValue('description', $entity, $annotation->value)]);
	
	$params = [
		'metadata' => $metadata,
		'show_summary' => true,
		'icon' => true,
		'icon_entity' => $icon_entity,
		'byline_owner_entity' => $byline_owner_entity,
		'body' => $body,
	];

	$params = $params + $vars;
	echo elgg_view('object/elements/full', $params);
} else {
	// brief view
	$title = elgg_view('output/url', [
        'href' => $entity->getURL(), 
        'text' => MultilingualOptions::getFieldValue('title', $entity),
	]);
	
	$excerpt = MultilingualOptions::getFieldValue('description', $entity);
	$params = [
		'metadata' => $metadata,
		'content' => $excerpt?elgg_get_excerpt($excerpt):'',
		'title' => $title,
		'icon' => true,
		'icon_entity' => $icon_entity,
	];
	$params = $params + $vars;
	echo elgg_view('object/elements/summary', $params);
}
