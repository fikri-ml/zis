<?php

namespace Database\Seeders;

use App\Models\FundType;
use Illuminate\Database\Seeder;

class FundTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $fundTypes = [
            [
                'id' => 'ZAKAT',
                'name' => 'Zakat',
                'description' => 'Dana yang berasal dari pembayaran zakat',
                'active' => true,
            ],
            [
                'id' => 'INFAQ',
                'name' => 'Infaq',
                'description' => 'Dana infaq',
                'active' => true,
            ],
            [
                'id' => 'SEDEKAH',
                'name' => 'Sedekah',
                'description' => 'Dana sedekah',
                'active' => true,
            ],
            [
                'id' => 'QURBAN',
                'name' => 'Qurban',
                'description' => 'Dana/ibadah qurban',
                'active' => true,
            ],
        ];

        foreach ($fundTypes as $type) {
            FundType::updateOrCreate(
                ['id' => $type['id']],
                $type
            );
        }
    }
}
