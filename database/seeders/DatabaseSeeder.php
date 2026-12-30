<?php

namespace Database\Seeders;

use App\Models\Dashboard;
use App\Models\DashboardContent;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $content = DashboardContent::query()->firstOrNew(['id' => 1]);
        $content->content ??= Dashboard::homepage()->toArray();
        $content->save();
    }
}
