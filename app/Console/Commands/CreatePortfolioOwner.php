<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class CreatePortfolioOwner extends Command
{
    protected $signature = 'portfolio:owner';
    protected $description = 'Create or update the single portfolio owner account';

    public function handle(): int
    {
        $name = trim((string) $this->ask('Owner name', 'Raffy Lerona'));
        $email = strtolower(trim((string) $this->ask('Owner email')));
        $password = (string) $this->secret('Owner password (at least 8 characters)');
        $confirmation = (string) $this->secret('Confirm password');

        $validator = Validator::make(
            ['name' => $name, 'email' => $email, 'password' => $password, 'password_confirmation' => $confirmation],
            ['name' => 'required|string|max:255', 'email' => 'required|email|max:255', 'password' => 'required|string|min:8|confirmed']
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        if (!$this->confirm('Set this account as the only portfolio owner?', true)) {
            return self::SUCCESS;
        }

        DB::transaction(function () use ($name, $email, $password) {
            $user = User::firstOrNew(['email' => $email]);
            $user->forceFill([
                'name' => $name,
                'password' => $password,
                'email_verified_at' => now(),
                'is_owner' => true,
            ])->save();

            User::query()->where('id', '<>', $user->id)->where('is_owner', true)
                ->update(['is_owner' => false]);
        });

        $this->info('Portfolio owner account is ready. Sign in with the email and password you selected.');

        return self::SUCCESS;
    }
}
