<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * UsersAlbum Entity
 *
 * @property int $id
 * @property int $user_id
 * @property int $album_id
 *
 * @property \App\Model\Entity\User $user
 * @property \App\Model\Entity\Album $album
 */
class UsersAlbum extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'user_id' => true,
        'album_id' => true,
        'user' => true,
        'album' => true,
    ];
}
