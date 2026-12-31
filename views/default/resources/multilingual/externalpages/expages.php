<?php
/**
 * Elgg Multilingual Content
 * @package multilingual
 *
 * Replaces the resource of the externalpages plugin to show the page in the current language
 */

$page = strtolower((string) elgg_extract('page', $vars));

if (elgg_is_admin_logged_in()) {
	elgg_register_menu_item('title', [
		'name' => 'edit',
		'icon' => 'edit',
		'text' => elgg_echo('edit'),
		'href' => "admin/configure_utilities/external_pages?page={$page}",
		'link_class' => ['elgg-button', 'elgg-button-action'],
	]);
}

$objects = elgg_get_entities([
	'type' => 'object',
	'subtype' => \ElggExternalPage::SUBTYPE,
	'metadata_name_value_pairs' => ['title' => $page],
	'limit' => 1,
]);

$entity = elgg_extract(0, $objects);

$field_name = 'description_' . elgg_get_current_language();
$description = $entity?->$field_name ?: ($entity?->description ?: elgg_echo('external_pages:notset'));

$title = elgg_language_key_exists("external_pages:{$page}") ? elgg_echo("external_pages:{$page}") : $page;

echo elgg_view_page($title, [
	'content' => elgg_view('output/longtext', ['value' => $description]),
	'sidebar' => false,
	'entity' => $entity,
], 'walled_garden');
