<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\User::factory(10)->create();
        \App\Models\User::create([
        'name' => 'Admin',
        'email' => 'admin@example.com',
        'password' => \Hash::make('password123'),
        ]);

        $this->call(CategoriesTableSeeder::class);

        // ③ お問い合わせを35件作る
        \App\Models\Contact::factory(35)->create();
    }
}
