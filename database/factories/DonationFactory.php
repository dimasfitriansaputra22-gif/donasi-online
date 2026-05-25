<?php

namespace Database\Factories;

use App\Models\Donation;
use App\Models\Campaign;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class DonationFactory extends Factory
{
    protected $model = Donation::class;

    public function definition(): array
    {
        return [
            'user_id'        => User::where('role', 'user')->inRandomOrder()->first()?->id ?? 2,
            'campaign_id'    => Campaign::inRandomOrder()->first()?->id ?? 1,
            'amount'         => $this->faker->randomElement([50000, 100000, 150000, 250000, 500000, 1000000]),
            'payment_method' => $this->faker->randomElement(['Transfer Bank', 'QRIS', 'E-Wallet', 'Kartu Kredit']),
            'status'         => $this->faker->randomElement(['success', 'success', 'success', 'pending']),
        ];
    }
}
