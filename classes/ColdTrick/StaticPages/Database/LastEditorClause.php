<?php

namespace ColdTrick\StaticPages\Database;

use Doctrine\DBAL\Query\Expression\CompositeExpression;
use Elgg\Database\AnnotationsTable;
use Elgg\Database\QueryBuilder;

/**
 * Filter static pages by their last editor
 */
class LastEditorClause {
	
	/**
	 * New instance
	 *
	 * @param \ElggUser $last_editor the last editor to filter for
	 */
	public function __construct(protected \ElggUser $last_editor) {
	}
	
	/**
	 * Apply the last editor filter
	 *
	 * @param QueryBuilder $qb         QueryBuilder
	 * @param string|null  $main_alias main table alias
	 *
	 * @return CompositeExpression|string|null
	 */
	public function __invoke(QueryBuilder $qb, ?string $main_alias = null): CompositeExpression|string|null {
		$last_editor = $qb->subquery(AnnotationsTable::TABLE_NAME, 'a');
		
		$last_revision = $qb->subquery(AnnotationsTable::TABLE_NAME, 'a2');
		$last_revision->select("MAX({$last_revision->getTableAlias()}.time_created)")
			->where($qb->compare("{$last_revision->getTableAlias()}.entity_guid", '=', "{$last_editor->getTableAlias()}.entity_guid"))
			->andWhere($qb->compare("{$last_revision->getTableAlias()}.name", '=', 'static_revision', ELGG_VALUE_STRING));
		
		$last_editor->select('1')
			->where($qb->compare("{$last_editor->getTableAlias()}.entity_guid", '=', "{$main_alias}.guid"))
			->andWhere($qb->compare("{$last_editor->getTableAlias()}.owner_guid", '=', $this->last_editor->guid, ELGG_VALUE_GUID))
			->andWhere($qb->compare("{$last_editor->getTableAlias()}.name", '=', 'static_revision', ELGG_VALUE_STRING))
			->andWhere($qb->compare("{$last_editor->getTableAlias()}.time_created", '=', "({$last_revision->getSQL()})"));
		
		return $qb->compare('', 'exists', $last_editor->getSQL());
	}
}
