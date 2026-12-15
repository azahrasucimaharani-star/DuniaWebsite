<?php

namespace Database\Factories;

use App\Models\SiteSetting;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<SiteSetting>
 */
class SiteSettingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $key = fake()->unique()->word();

        return [
            'group' => 'Umum',
            'key' => 'custom.'.$key,
            'label' => Str::headline($key),
            'type' => 'text',
            'value' => fake()->sentence(),
            'sort_order' => 0,
        ];
    }
}
