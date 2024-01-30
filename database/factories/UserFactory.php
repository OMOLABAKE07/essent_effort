<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = User::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'email' => $this->faker->unique()->safeEmail,
            'phone' => $this->faker->unique()->phoneNumber,
            'user_type_id' => rand(1, 5),
            'lname' => $this->faker->lastName,
            'fname' => $this->faker->firstName,
            'mname' => $this->faker->firstName,
            'password' => bcrypt('12345678'),
            'email_verified_at' => now(),
        ];
    }
}
