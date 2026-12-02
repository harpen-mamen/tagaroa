<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(RbacSeeder::class);
        $this->call(EditorialTaxonomySeeder::class);
        $this->call(OrganizationStructureSeeder::class);
        $this->call(ExternalNewsSeeder::class);
    }
}
