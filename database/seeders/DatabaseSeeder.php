<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Genre;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory(5)->create();

        User::create([
            'username' => 'admin',
            'email' => 'admin@admin.com',
            'password' => Hash::make('Admin123'),
            'role' => 'admin'
        ]);

        $genres = [
            'Фэнтези',
            'Фантастика',
            'Детектив',
            'Научная фантастика',
            'Классика',
            'Роман'
        ];

        foreach($genres as $genre) {
            Genre::create([
                'name' => $genre
            ]);
        }
    }
}
