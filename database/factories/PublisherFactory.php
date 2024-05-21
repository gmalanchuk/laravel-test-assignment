<?php

/** @var \LaravelDoctrine\ORM\Testing\Factory $factory */

use App\Entities\Publisher;
use Faker\Generator as Faker;

$factory->define(Publisher::class, function (Faker $faker) {
    return [
        'name' => $faker->company,
    ];
});
