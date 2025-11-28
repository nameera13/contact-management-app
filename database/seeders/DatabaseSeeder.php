<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Role;
use App\Models\User;
use App\Models\Contact;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        $this->call([
            RoleSeeder::class,
        ]);

        $adminRole = Role::where('name', 'Admin')->first();
        $userRole = Role::where('name', 'User')->first();   

        // Admin User
        $admin = User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@admin.com',
            'role_id' => $adminRole->id,
        ]);

        // User
        $user = User::factory()->create([
            'name' => 'User',
            'email' => 'user@gmail.com',
            'role_id' => $userRole->id,
        ]);

        Contact::factory()->count(5)->create([
            'user_id' => $admin->id,
        ]);
        Contact::factory()->count(5)->create([
            'user_id' => $user->id,
        ]);
    }
}