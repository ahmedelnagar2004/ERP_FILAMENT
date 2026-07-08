<?php

namespace Modules\Pages\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Pages\Enums\PageEnum;
use Modules\Pages\Models\Page;

class PagesDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (PageEnum::cases() as $page) {
            Page::firstOrCreate(['key' => $page->value], [
                'title' => $page->defaultTitle(),
                'content' => [
                    'ar' => '<p>'.$page->defaultTitle()['ar'].'</p>',
                    'en' => '<p>'.$page->defaultTitle()['en'].'</p>',
                ],
                'is_active' => true,
            ]);
        }
    }
}
