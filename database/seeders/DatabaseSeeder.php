<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = new User();
        $admin->fio = 'Администратор';
        $admin->login = 'masterdom';
        $admin->phone = '70000000000';
        $admin->email = 'admin@masterdom.local';
        $admin->password = Hash::make('masterdom');
        $admin->role = 'admin';
        $admin->save();
    }
}
