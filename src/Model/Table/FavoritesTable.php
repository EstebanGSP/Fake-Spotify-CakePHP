<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Favorites Model
 */
class FavoritesTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('favorites');
        $this->setDisplayField('target_type');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Users', [
            'foreignKey' => 'user_id',
            'joinType' => 'INNER',
        ]);

        // Relations dynamiques optionnelles si tu veux
        // $this->belongsTo('Albums', ['foreignKey' => 'target_id']);
        // $this->belongsTo('Artists', ['foreignKey' => 'target_id']);
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->notEmptyString('user_id');

        $validator
            ->scalar('target_type')
            ->requirePresence('target_type', 'create')
            ->notEmptyString('target_type')
            ->add('target_type', 'inList', [
                'rule' => ['inList', ['albums', 'artists']],
                'message' => 'Le type doit être soit "albums" soit "artists".'
            ]);

        $validator
            ->requirePresence('target_id', 'create')
            ->notEmptyString('target_id')
            ->add('target_id', 'numeric', [
                'rule' => 'numeric',
                'message' => 'L’ID cible doit être un nombre.'
            ]);

        return $validator;
    }

    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn(['user_id'], 'Users'), ['errorField' => 'user_id']);
        return $rules;
    }
}
