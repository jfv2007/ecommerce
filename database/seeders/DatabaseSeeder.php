<?php

namespace Database\Seeders;

use App\Models\Family;
use App\Models\Option;
use App\Models\Product;
use App\Models\User;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
       Storage::deleteDirectory('products');  //elimina la carpeta
       Storage::makeDirectory('products');


        // User::factory(10)->create();

         User::factory()->create([
            'name' => 'Jesus',
            'last_name' => 'Feria Villalobo',
            'document_type' => '1',
            'document_number' => '87654321',
            'email' => 'jfv61978@gmail.com',
            'phone' => '9221535142',
            'password' => bcrypt('12345678')
        ]); 

         $this->call([
            FamilySeeder::class,
            OptionSeeder::class,
        ]); 

        Product::factory(150)->create();

    }
}

