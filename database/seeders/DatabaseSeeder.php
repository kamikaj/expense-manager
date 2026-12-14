<?php

namespace Database\Seeders;

use App\Enums\BillingCycle;
use App\Enums\SubscriptionStatus;
use App\Models\Category;
use App\Models\Expense;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::updateOrCreate(
            ['email' => 'demo@example.com'],
            ['name' => 'Konto Demo', 'password' => Hash::make('password')]
        );

        Expense::where('user_id', $user->id)->delete();
        Subscription::where('user_id', $user->id)->delete();
        Category::where('user_id', $user->id)->delete();

        $definitions = [
            'Jedzenie' => ['#e74c3c', ['Zakupy spożywcze', 'Obiad na mieście', 'Piekarnia'], [8, 220]],
            'Transport' => ['#3498db', ['Paliwo', 'Bilet miesięczny', 'Parking'], [10, 250]],
            'Rachunki' => ['#f1c40f', ['Prąd', 'Internet', 'Woda'], [60, 320]],
            'Rozrywka' => ['#9b59b6', ['Kino', 'Książka', 'Gra'], [15, 140]],
            'Zdrowie' => ['#2ecc71', ['Apteka', 'Wizyta lekarska'], [20, 200]],
            'Dom' => ['#e67e22', ['Środki czystości', 'Wyposażenie'], [15, 300]],
        ];

        $categories = [];
        foreach ($definitions as $name => [$color]) {
            $categories[$name] = Category::factory()->create([
                'user_id' => $user->id,
                'name' => $name,
                'color' => $color,
            ]);
        }

        for ($i = 0; $i < 45; $i++) {
            $name = array_rand($definitions);
            [, $notes, [$min, $max]] = $definitions[$name];

            Expense::factory()->create([
                'user_id' => $user->id,
                'category_id' => $categories[$name]->id,
                'amount' => fake()->randomFloat(2, $min, $max),
                'spent_at' => fake()->dateTimeBetween('-60 days', 'now')->format('Y-m-d'),
                'note' => $notes[array_rand($notes)],
            ]);
        }

        $subscriptions = [
            ['Netflix', 49.99, BillingCycle::Monthly, now()->addDays(3), SubscriptionStatus::Active, 'Rozrywka'],
            ['Spotify', 29.99, BillingCycle::Monthly, now()->addDays(10), SubscriptionStatus::Active, 'Rozrywka'],
            ['Siłownia', 119.00, BillingCycle::Monthly, now()->addDays(20), SubscriptionStatus::Active, 'Zdrowie'],
            ['Hosting', 120.00, BillingCycle::Yearly, now()->addMonths(5), SubscriptionStatus::Active, 'Dom'],
            ['Telefon', 39.00, BillingCycle::Monthly, now()->subDays(5), SubscriptionStatus::Active, 'Rachunki'],
            ['Dysk w chmurze', 9.99, BillingCycle::Monthly, now()->addDays(7), SubscriptionStatus::Paused, 'Dom'],
        ];

        foreach ($subscriptions as [$name, $amount, $cycle, $date, $status, $category]) {
            Subscription::factory()->create([
                'user_id' => $user->id,
                'category_id' => $categories[$category]->id,
                'name' => $name,
                'amount' => $amount,
                'billing_cycle' => $cycle,
                'next_payment_date' => $date->toDateString(),
                'status' => $status,
            ]);
        }
    }
}