<?php
// ==================== DatabaseSeeder.php ====================
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Database\Seeders\UserSeeder;
use Database\Seeders\CategorySeeder;
use Database\Seeders\MenuItemSeeder;
use Database\Seeders\OrderSeeder;

class DatabaseSeeder extends Seeder {
    public function run(): void {
        $this->call([
            UserSeeder::class,
            CategorySeeder::class,
            MenuItemSeeder::class,
            OrderSeeder::class,
        ]);
    }
}
