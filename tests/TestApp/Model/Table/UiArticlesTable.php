<?php
declare(strict_types=1);

namespace TestApp\Model\Table;

use Cake\Database\Type\EnumType;
use Cake\ORM\Query\SelectQuery;
use Cake\ORM\Table;
use TestApp\Model\Enum\UiArticleStatus;

/**
 * Test articles belonging to an author and many tags.
 */
class UiArticlesTable extends Table
{
    /**
     * @inheritDoc
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('ui_articles');
        $this->setDisplayField('title');
        $this->setPrimaryKey('id');
        $this->belongsTo('UiAuthors', [
            'className' => UiAuthorsTable::class,
            'foreignKey' => 'author_id',
        ]);
        $this->belongsToMany('UiTags', [
            'className' => UiTagsTable::class,
            'foreignKey' => 'article_id',
            'targetForeignKey' => 'tag_id',
            'joinTable' => 'ui_articles_tags',
        ]);

        $this->getSchema()->setColumnType('status', EnumType::from(UiArticleStatus::class));
    }

    /**
     * Finder backing remote selects: match by title.
     *
     * @param \Cake\ORM\Query\SelectQuery $query Query
     * @param string $search Search text
     * @param int $limit Row cap
     * @return \Cake\ORM\Query\SelectQuery Query
     */
    public function findOptions(SelectQuery $query, string $search = '', int $limit = 20): SelectQuery
    {
        if ($search !== '') {
            $query->where(fn($exp) => $exp->like($this->aliasField('title'), '%' . $search . '%'));
        }

        return $query->limit($limit)->orderBy([$this->aliasField('title') => 'ASC']);
    }
}
