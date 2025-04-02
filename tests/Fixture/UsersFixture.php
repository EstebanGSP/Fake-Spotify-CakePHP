<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * UsersFixture
 */
class UsersFixture extends TestFixture
{
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id' => 1,
                'email' => 'Lorem ipsum dolor sit amet',
                'password' => 'Lorem ipsum dolor sit amet',
                'pseudo' => 'Lorem ipsum dolor sit amet',
                'roles' => '',
                'created' => '2025-03-24 14:23:04',
                'modified' => '2025-03-24 14:23:04',
            ],
        ];
        parent::init();
    }
}
