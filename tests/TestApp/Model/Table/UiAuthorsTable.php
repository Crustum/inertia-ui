<?php
declare(strict_types=1);

namespace TestApp\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\Table;

/**
 * Test authors owning many articles.
 */
class UiAuthorsTable extends Table
{
    /**
     * @inheritDoc
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('ui_authors');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');
        $this->hasMany('UiArticles', [
            'className' => UiArticlesTable::class,
            'foreignKey' => 'author_id',
        ]);
    }

    /**
     * Finder backing remote selects: match by name.
     *
     * @param \Cake\ORM\Query\SelectQuery $query Query
     * @param string $search Search text
     * @param int $limit Row cap
     * @return \Cake\ORM\Query\SelectQuery Query
     */
    public function findOptions(SelectQuery $query, string $search = '', int $limit = 20): SelectQuery
    {
        if ($search !== '') {
            $query->where(fn($exp) => $exp->like($this->aliasField('name'), '%' . $search . '%'));
        }

        return $query->limit($limit)->orderBy([$this->aliasField('name') => 'ASC']);
    }
}
