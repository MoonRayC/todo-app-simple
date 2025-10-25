<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
// database\seeders\UserSeeder.php
use Database\Seeders\UserSeeder;
use Database\Seeders\TeamSeeder;
use Database\Seeders\MemberSeeder;


class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            TeamSeeder::class,
            MemberSeeder::class,
        ]);
    }
}
