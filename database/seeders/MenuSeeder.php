<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Services\PermissionGeneratorService;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    /**
     * Seed initial application menus tree with CRUD permissions.
     */
    public function run(): void
    {
        $menusStructure = [
            [
                'name' => 'Dashboard Overview',
                'slug' => 'dashboard',
                'route' => 'admin.dashboard',
                'icon' => 'ki-outline ki-home-2',
                'order' => 1,
                'children' => [],
            ],
            [
                'name' => 'Fundraising',
                'slug' => 'fundraising',
                'route' => null,
                'icon' => 'ki-outline ki-heart text-danger',
                'order' => 2,
                'children' => [
                    ['name' => 'Campaign Donasi', 'slug' => 'campaigns', 'route' => 'admin.campaigns', 'icon' => 'ki-outline ki-heart', 'order' => 1],
                    ['name' => 'Paket Qurban', 'slug' => 'qurban-packages', 'route' => 'admin.qurban-packages.index', 'icon' => 'ki-outline ki-tag', 'order' => 2],
                    ['name' => 'Transaksi & Verifikasi', 'slug' => 'donations', 'route' => 'admin.donations', 'icon' => 'ki-outline ki-wallet', 'order' => 3],
                ],
            ],
            [
                'name' => 'CRM Donatur',
                'slug' => 'crm',
                'route' => null,
                'icon' => 'ki-outline ki-people text-info',
                'order' => 3,
                'children' => [
                    ['name' => 'Database Donatur', 'slug' => 'donors', 'route' => 'admin.donors', 'icon' => 'ki-outline ki-profile-user', 'order' => 1],
                ],
            ],
            [
                'name' => 'Keuangan',
                'slug' => 'finance-module',
                'route' => null,
                'icon' => 'ki-outline ki-wallet text-success',
                'order' => 4,
                'children' => [
                    ['name' => 'Jurnal Kas & Bank', 'slug' => 'finance', 'route' => 'admin.finance', 'icon' => 'ki-outline ki-bank', 'order' => 1],
                    ['name' => 'Sistem Pembayaran', 'slug' => 'payments', 'route' => 'admin.payments.index', 'icon' => 'ki-outline ki-credit-cart', 'order' => 2],
                ],
            ],
            [
                'name' => 'Penyaluran',
                'slug' => 'distribution-module',
                'route' => null,
                'icon' => 'ki-outline ki-parcel text-warning',
                'order' => 5,
                'children' => [
                    ['name' => 'Program & Impact', 'slug' => 'distribution', 'route' => 'admin.distribution', 'icon' => 'ki-outline ki-parcel', 'order' => 1],
                ],
            ],
            [
                'name' => 'User & Access',
                'slug' => 'rbac-module',
                'route' => null,
                'icon' => 'ki-outline ki-shield-tick text-primary',
                'order' => 6,
                'children' => [
                    ['name' => 'Role & Otorisasi', 'slug' => 'roles', 'route' => 'admin.roles.index', 'icon' => 'ki-outline ki-shield-tick', 'order' => 1],
                    ['name' => 'Kelola User', 'slug' => 'users', 'route' => 'admin.users.index', 'icon' => 'ki-outline ki-profile-user', 'order' => 2],
                    ['name' => 'Master Menu', 'slug' => 'menus', 'route' => 'admin.menus.index', 'icon' => 'ki-outline ki-category', 'order' => 3],
                ],
            ],
            [
                'name' => 'Sumber Dana',
                'slug' => 'sumber-dana',
                'route' => null,
                'icon' => 'ki-outline ki-tag',
                'order' => 7,
                'children' => [
                    ['name' => 'Jenis Dana', 'slug' => 'fund-types', 'route' => 'admin.fund-types.index', 'icon' => 'ki-outline ki-dollar', 'order' => 1],
                    ['name' => 'Kategori Dana', 'slug' => 'fund-categories', 'route' => 'admin.fund-categories.index', 'icon' => 'ki-outline ki-folder', 'order' => 2],
                ],
            ],
            [
                'name' => 'Konten & CMS',
                'slug' => 'cms-module',
                'route' => null,
                'icon' => 'ki-outline ki-document text-info',
                'order' => 8,
                'children' => [
                    ['name' => 'Kategori Konten', 'slug' => 'content-categories', 'route' => 'admin.content-categories.index', 'icon' => 'ki-outline ki-category', 'order' => 1],
                    ['name' => 'Berita & Artikel', 'slug' => 'articles', 'route' => 'admin.articles.index', 'icon' => 'ki-outline ki-news', 'order' => 2],
                    ['name' => 'Slider & Banner', 'slug' => 'sliders', 'route' => 'admin.sliders.index', 'icon' => 'ki-outline ki-picture', 'order' => 3],
                    ['name' => 'Tanya Jawab (FAQ)', 'slug' => 'faqs', 'route' => 'admin.faqs.index', 'icon' => 'ki-outline ki-message-question', 'order' => 4],
                ],
            ],
            [
                'name' => 'Komunikasi & Notifikasi',
                'slug' => 'communication-module',
                'route' => null,
                'icon' => 'ki-outline ki-sms text-success',
                'order' => 9,
                'children' => [
                    ['name' => 'Pengaturan Pesan (WA & Email)', 'slug' => 'notifications', 'route' => 'admin.notifications.index', 'icon' => 'ki-outline ki-message-text-2', 'order' => 1],
                    ['name' => 'Pengaturan Web (Web Settings)', 'slug' => 'web-settings', 'route' => 'admin.web-settings.index', 'icon' => 'ki-outline ki-setting-2', 'order' => 2],
                ],
            ],
            [
                'name' => 'Identitas & Branding',
                'slug' => 'settings',
                'route' => 'admin.settings',
                'icon' => 'ki-outline ki-geolocation',
                'order' => 10,
                'children' => [],
            ],
        ];

        foreach ($menusStructure as $m) {
            $childrenData = $m['children'] ?? [];
            unset($m['children']);

            $parentMenu = Menu::updateOrCreate(['slug' => $m['slug']], $m);
            PermissionGeneratorService::generateForMenu($parentMenu);

            foreach ($childrenData as $ch) {
                $ch['parent_id'] = $parentMenu->id;
                $childMenu = Menu::updateOrCreate(['slug' => $ch['slug']], $ch);
                PermissionGeneratorService::generateForMenu($childMenu);
            }
        }
    }
}
