<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminRole = Role::where('name', 'admin')->first();
        $userRole = Role::where('name', 'user')->first();

        // Создаем администратора
        $admin = User::updateOrCreate(
            ['email' => 'aidosabdrakhman@gmail.com'],
            [
                'name' => 'Администратор',
                'password' => Hash::make('nRidA$3v'),
                'primary_role_id' => $adminRole->id,
            ]
        );
        $admin->roles()->syncWithoutDetaching([$adminRole->id]);

        // Создаем обычного пользователя (психолога)
        $user = User::updateOrCreate(
            ['email' => 'ai.abdrakhman@aues.kz'],
            [
                'name' => 'Психолог',
                'password' => Hash::make('nRidA$3v'),
                'primary_role_id' => $userRole->id,
            ]
        );
        $user->roles()->syncWithoutDetaching([$userRole->id]);

        // Дополнительные пользователи
        $user2 = User::updateOrCreate(
            ['email' => 'aidosabdirakhman@gmail.com'],
            [
                'name' => 'Пользователь',
                'password' => Hash::make('nRidA$3v'),
                'primary_role_id' => $userRole->id,
            ]
        );
        $user2->roles()->syncWithoutDetaching([$userRole->id]);
    }
}
