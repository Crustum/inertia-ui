<?php
declare(strict_types=1);

namespace TestApp\Model\Table;

use Cake\Database\Type\EnumType;
use Cake\ORM\Table;
use Cake\Validation\Validator;
use TestApp\Model\Enum\UiMeetingStatus;

/**
 * Test meetings covering every baked form input mapping.
 */
class UiMeetingsTable extends Table
{
    /**
     * @inheritDoc
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('ui_meetings');
        $this->setDisplayField('title');
        $this->setPrimaryKey('id');
        $this->belongsTo('UiAuthors', [
            'className' => UiAuthorsTable::class,
            'foreignKey' => 'author_id',
        ]);

        $this->getSchema()->setColumnType('status', EnumType::from(UiMeetingStatus::class));
    }

    /**
     * Named create rules, picked up by the bake validator resolution.
     *
     * @param \Cake\Validation\Validator $validator Validator
     * @return \Cake\Validation\Validator Validator
     */
    public function validationCreate(Validator $validator): Validator
    {
        return $validator->requirePresence('title', true)->notEmptyString('title');
    }

    /**
     * Named update rules, picked up by the bake validator resolution.
     *
     * @param \Cake\Validation\Validator $validator Validator
     * @return \Cake\Validation\Validator Validator
     */
    public function validationUpdate(Validator $validator): Validator
    {
        return $validator->requirePresence('title', true)->notEmptyString('title');
    }
}
