<?php

/** @var \LaravelDoctrine\ORM\Testing\Factory $factory */

use App\Entities\Author;
use Faker\Generator as Faker;

$factory->define(Author::class, function (Faker $faker) {
    return [
        'name' => $faker->name,
    ];
});
