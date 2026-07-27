<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Admin;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::firstOrCreate(
            ["username" => "admin"],
            ["password" => password_hash("admin123", PASSWORD_BCRYPT), "role" => "admin"]
        );
    }
}
