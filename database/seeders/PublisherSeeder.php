<?php

namespace Database\Seeders;

use App\Entities\Publisher;
use Illuminate\Database\Seeder;

class PublisherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        entity(Publisher::class)->times(50)->create();
    }
}
