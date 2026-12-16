<?php
/**
 * Show a list of static pages the user is the last editor of
 */

use ColdTrick\StaticPages\Database\LastEditorClause;

$page_owner = elgg_get_page_owner_entity();

elgg_push_collection_breadcrumbs('object', \StaticPage::SUBTYPE);

$title = elgg_echo('static:last_editor:title', [$page_owner->getDisplayName()]);

$body = elgg_call(ELGG_IGNORE_ACCESS, function() use ($page_owner) {
	return elgg_list_entities([
		'type' => 'object',
		'subtype' => \StaticPage::SUBTYPE,
		'wheres' => [
			new LastEditorClause($page_owner),
		],
		'sort_by' => [
			'property' => 'time_updated',
			'direction' => 'DESC',
		],
		'no_results' => elgg_echo('static:admin:empty'),
	]);
});

echo elgg_view_page($title, [
	'content' => $body,
	'filter_id' => 'static',
	'filter_value' => $page_owner->guid === elgg_get_logged_in_user_guid() ? 'last_editor' : null,
]);
