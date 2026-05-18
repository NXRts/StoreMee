<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $path = base_path('database/data.json');
        
        // If file doesn't exist, create an empty skeleton
        if (!file_exists($path)) {
            $initialData = [
                'users' => [],
                'categories' => [],
                'products' => []
            ];
            file_put_contents($path, json_encode($initialData, JSON_PRETTY_PRINT));
        }

        $json = json_decode(file_get_contents($path), true);

        // Ensure users list exists
        if (!isset($json['users'])) {
            $json['users'] = [];
        }

        $adminEmail = 'admin@storemee.com';
        $adminPassword = password_hash('password', PASSWORD_BCRYPT);

        // Check if admin already exists
        $adminExists = false;
        foreach ($json['users'] as &$user) {
            if ($user['email'] === $adminEmail) {
                $user['password'] = $adminPassword; // Update password
                $adminExists = true;
                break;
            }
        }

        if (!$adminExists) {
            $json['users'][] = [
                'id' => 1,
                'name' => 'Super Admin',
                'email' => $adminEmail,
                'password' => $adminPassword
            ];
        }

        file_put_contents($path, json_encode($json, JSON_PRETTY_PRINT));
        $this->command->info('Admin default "admin@storemee.com" dengan password "password" berhasil di-seed ke data.json!');
    }
}
