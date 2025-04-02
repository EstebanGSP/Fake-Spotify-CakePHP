<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * UsersArtists Model
 *
 * @property \App\Model\Table\UsersTable&\Cake\ORM\Association\BelongsTo $Users
 * @property \App\Model\Table\ArtistsTable&\Cake\ORM\Association\BelongsTo $Artists
 *
 * @method \App\Model\Entity\UsersArtist newEmptyEntity()
 * @method \App\Model\Entity\UsersArtist newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\UsersArtist> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\UsersArtist get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\UsersArtist findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\UsersArtist patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\UsersArtist> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\UsersArtist|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\UsersArtist saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\UsersArtist>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\UsersArtist>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\UsersArtist>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\UsersArtist> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\UsersArtist>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\UsersArtist>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\UsersArtist>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\UsersArtist> deleteManyOrFail(iterable $entities, array $options = [])
 */
class UsersArtistsTable extends Table
{
    /**
     * Initialize method
     *
     * @param array<string, mixed> $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('users_artists');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->belongsTo('Users', [
            'foreignKey' => 'user_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Artists', [
            'foreignKey' => 'artist_id',
            'joinType' => 'INNER',
        ]);
    }

    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->notEmptyString('user_id');

        $validator
            ->notEmptyString('artist_id');

        return $validator;
    }

    /**
     * Returns a rules checker object that will be used for validating
     * application integrity.
     *
     * @param \Cake\ORM\RulesChecker $rules The rules object to be modified.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn(['user_id'], 'Users'), ['errorField' => 'user_id']);
        $rules->add($rules->existsIn(['artist_id'], 'Artists'), ['errorField' => 'artist_id']);

        return $rules;
    }
}
