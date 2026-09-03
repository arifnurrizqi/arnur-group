<?php

namespace App\Console\Commands;

use App\Models\Company;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateAdminUser extends Command
{
    protected $signature = 'arnur:create-admin {email?} {--name=Arnur Administrator}';

    protected $description = 'Create or update an Arnur CMS super administrator';

    public function handle(): int
    {
        $email = $this->argument('email') ?: $this->ask('Email administrator');
        $password = $this->secret('Password (minimum 12 characters)');

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Alamat email tidak valid.');
            return self::FAILURE;
        }

        if (! is_string($password) || strlen($password) < 12) {
            $this->error('Password harus memiliki minimal 12 karakter.');
            return self::FAILURE;
        }

        $user = User::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => $this->option('name'),
                'password' => Hash::make($password),
                'email_verified_at' => now(),
            ],
        );

        $user->companies()->syncWithPivotValues(Company::query()->pluck('id'), ['role' => 'super_admin']);

        $this->info("Super admin {$user->email} siap digunakan.");
        return self::SUCCESS;
    }
}
