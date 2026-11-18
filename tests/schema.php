<?php
declare(strict_types=1);

/**
 * Test database schema for Crustum/InertiaUI.
 *
 * Tables back the TestApp models used by relation persistence (U2.4.6) and
 * finder-backed remote selects. Pure unit suites never touch them.
 *
 * @return array<string, mixed>
 */
return [
    'ui_authors' => [
        'columns' => [
            'id' => ['type' => 'integer', 'autoIncrement' => true],
            'name' => ['type' => 'string', 'length' => 100, 'null' => false],
        ],
        'constraints' => [
            'primary' => ['type' => 'primary', 'columns' => ['id']],
        ],
    ],
    'ui_articles' => [
        'columns' => [
            'id' => ['type' => 'integer', 'autoIncrement' => true],
            'author_id' => ['type' => 'integer', 'null' => true],
            'title' => ['type' => 'string', 'length' => 200, 'null' => false],
            'body' => ['type' => 'text', 'null' => true],
            'status' => ['type' => 'string', 'length' => 20, 'null' => true],
        ],
        'constraints' => [
            'primary' => ['type' => 'primary', 'columns' => ['id']],
        ],
        'indexes' => [
            'author_idx' => ['type' => 'index', 'columns' => ['author_id']],
        ],
    ],
    'ui_tags' => [
        'columns' => [
            'id' => ['type' => 'integer', 'autoIncrement' => true],
            'label' => ['type' => 'string', 'length' => 100, 'null' => false],
            'created' => ['type' => 'datetime', 'null' => true],
        ],
        'constraints' => [
            'primary' => ['type' => 'primary', 'columns' => ['id']],
        ],
    ],
    'ui_articles_tags' => [
        'columns' => [
            'article_id' => ['type' => 'integer', 'null' => false],
            'tag_id' => ['type' => 'integer', 'null' => false],
        ],
        'constraints' => [
            'primary' => ['type' => 'primary', 'columns' => ['article_id', 'tag_id']],
        ],
        'indexes' => [
            'tag_idx' => ['type' => 'index', 'columns' => ['tag_id']],
        ],
    ],
    'ui_meetings' => [
        'columns' => [
            'id' => ['type' => 'integer', 'autoIncrement' => true],
            'title' => ['type' => 'string', 'length' => 200, 'null' => false],
            'seats' => ['type' => 'integer', 'null' => true],
            'price' => ['type' => 'decimal', 'length' => 10, 'precision' => 2, 'null' => true],
            'day' => ['type' => 'date', 'null' => true],
            'starts_at' => ['type' => 'datetime', 'null' => true],
            'finished_at' => ['type' => 'timestampfractional', 'null' => true],
            'status' => ['type' => 'integer', 'null' => true],
            'alarm' => ['type' => 'time', 'null' => true],
            'online' => ['type' => 'boolean', 'null' => false, 'default' => false],
            'notes' => ['type' => 'text', 'null' => true],
            'author_id' => ['type' => 'integer', 'null' => true],
        ],
        'constraints' => [
            'primary' => ['type' => 'primary', 'columns' => ['id']],
        ],
    ],
];
