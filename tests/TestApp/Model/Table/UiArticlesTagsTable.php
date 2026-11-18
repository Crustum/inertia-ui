<?php
declare(strict_types=1);

namespace TestApp\Model\Table;

use Cake\ORM\Table;

/**
 * Junction of articles and tags.
 */
class UiArticlesTagsTable extends Table
{
    /**
     * @inheritDoc
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('ui_articles_tags');
        $this->setPrimaryKey(['article_id', 'tag_id']);
        $this->belongsTo('UiArticles', [
            'className' => UiArticlesTable::class,
            'foreignKey' => 'article_id',
        ]);
        $this->belongsTo('UiTags', [
            'className' => UiTagsTable::class,
            'foreignKey' => 'tag_id',
        ]);
    }
}
