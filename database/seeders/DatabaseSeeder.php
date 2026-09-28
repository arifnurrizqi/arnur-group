<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $companies = [
            ['name' => 'Arnur Group', 'slug' => 'group', 'domain' => 'arnur.id', 'type' => 'group', 'tagline' => 'Ideas Made Valuable', 'accent_color' => '#c8e879', 'instagram' => null],
            ['name' => 'Arnur Tech', 'slug' => 'tech', 'domain' => 'tech.arnur.id', 'tagline' => 'Technology Made Useful', 'accent_color' => '#8dd9ff', 'instagram' => 'https://instagram.com/arnur.tech'],
            ['name' => 'Arnur 3D Print', 'slug' => '3dprint', 'domain' => '3dprint.arnur.id', 'tagline' => 'Design, Print, Iterate', 'accent_color' => '#ff9e75', 'instagram' => 'https://instagram.com/arnur.3dprint'],
            ['name' => 'Arnur Sugar', 'slug' => 'sugar', 'domain' => 'sugar.arnur.id', 'tagline' => 'Sweetness, Naturally', 'accent_color' => '#efb859', 'instagram' => 'https://instagram.com/arnur.sugar'],
            ['name' => 'Arnur Store', 'slug' => 'store', 'domain' => 'store.arnur.id', 'tagline' => 'Useful Tech, Within Reach', 'accent_color' => '#b6a3ff', 'instagram' => 'https://instagram.com/arnurstore.id'],
        ];

        foreach ($companies as $company) {
            Company::query()->updateOrCreate(
                ['slug' => $company['slug']],
                $company + ['email' => 'arnurtech@gmail.com', 'phone' => '628998095663', 'is_active' => true],
            );
        }

        $this->call(DemoContentSeeder::class);

        if (($email = env('ADMIN_EMAIL')) && ($password = env('ADMIN_PASSWORD'))) {
            $user = User::query()->updateOrCreate(
                ['email' => $email],
                ['name' => env('ADMIN_NAME', 'Arnur Administrator'), 'password' => $password, 'email_verified_at' => now()],
            );

            $user->companies()->syncWithPivotValues(Company::pluck('id'), ['role' => 'super_admin']);
        }
    }
}
