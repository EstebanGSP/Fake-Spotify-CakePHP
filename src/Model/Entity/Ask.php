<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

class Ask extends Entity
{
    protected array $_accessible = [
        'user_id' => true,
        'target_type' => true,
        'target_id' => true,
        'status' => true,
        'created' => true,
        'modified' => true,
        'user' => true,
        'message' => true
    ];
}

