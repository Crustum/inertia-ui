<?php
declare(strict_types=1);

namespace TestApp\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\Table;

/**
 * Test tags linked to many articles.
 */
class UiTagsTable extends Table
{
    /**
     * @inheritDoc
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('ui_tags');
        $this->setDisplayField('label');
        $this->setPrimaryKey('id');
        $this->belongsToMany('UiArticles', [
            'className' => UiArticlesTable::class,
            'foreignKey' => 'tag_id',
            'targetForeignKey' => 'article_id',
            'joinTable' => 'ui_articles_tags',
        ]);
    }

    /**
     * Finder backing remote selects: match by label.
     *
     * @param \Cake\ORM\Query\SelectQuery $query Query
     * @param string $search Search text
     * @param int $limit Row cap
     * @return \Cake\ORM\Query\SelectQuery Query
     */
    public function findOptions(SelectQuery $query, string $search = '', int $limit = 20): SelectQuery
    {
        if ($search !== '') {
            $query->where(fn($exp) => $exp->like($this->aliasField('label'), '%' . $search . '%'));
        }

        return $query->limit($limit)->orderBy([$this->aliasField('label') => 'ASC']);
    }
}
