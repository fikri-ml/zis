<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Modules\Administrator\Database\Seeders\AdminUserSeeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            RbacSeeder::class,
            FundTypeSeeder::class,
            FundCategorySeeder::class,
            ContentTypeSeeder::class,
            ContentCategorySeeder::class,
            CampaignSeeder::class,
            PaymentSeeder::class,
            FaqSeeder::class,
            NotificationTemplateSeeder::class,
        ]);
    }
}
