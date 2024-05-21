<?php

namespace Database\Seeders;

use App\Entities\Author;
use Illuminate\Database\Seeder;

class AuthorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        entity(Author::class)->times(50)->create();
    }
}
