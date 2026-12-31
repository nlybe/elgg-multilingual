<?php
/**
 * Elgg Multilingual Content
 * @package multilingual
 */

namespace Multilingual\ExternalPages;

use Multilingual\MultilingualOptions;

/**
 * Add a description field per language to the site pages
 *
 * The edit form and the action of the externalpages plugin then handle the translations.
 */
class Fields {

	/**
	 * Add the fields
	 *
	 * @param \Elgg\Event $event 'fields', 'object:external_page'
	 *
	 * @return array
	 */
	public function __invoke(\Elgg\Event $event): array {
		$fields = (array) $event->getValue();

		$default_lang = elgg_get_config('language');
		$languages = MultilingualOptions::ml_language_selector_get_allowed_translations();

		foreach ($fields as &$field) {
			if (elgg_extract('name', $field) === 'description' && isset($languages[$default_lang])) {
				$field['#label'] = elgg_echo('description') . " ({$languages[$default_lang]})";
			}
		}

		unset($field);

		foreach ($languages as $key => $label) {
			if ($key === $default_lang) {
				continue;
			}

			$fields[] = [
				'#type' => 'longtext',
				'#label' => elgg_echo('description') . " ({$label})",
				'name' => "description_{$key}",
			];
		}

		return $fields;
	}
}
