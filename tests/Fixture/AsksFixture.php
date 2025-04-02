<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * AsksFixture
 */
class AsksFixture extends TestFixture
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
                'user_id' => 1,
                'target_type' => 'Lorem ipsum dolor sit amet',
                'target_id' => 1,
                'status' => 'Lorem ipsum dolor sit amet',
                'created' => '2025-03-24 14:23:06',
                'modified' => '2025-03-24 14:23:06',
            ],
        ];
        parent::init();
    }
}
