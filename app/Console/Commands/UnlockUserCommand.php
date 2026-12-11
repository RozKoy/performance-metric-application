<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Console\Command;

class UnlockUserCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'auth:unlock {email? : The email address of the account to unlock} {--all : Unlock every locked account}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Unlock an account that was locked after too many failed login attempts';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        if ($this->option('all')) {
            $count = User::query()
                ->whereNotNull('locked_at')
                ->update([
                    'failed_login_attempts' => 0,
                    'locked_at'             => null,
                ]);

            $this->info("Unlocked {$count} account(s).");

            return self::SUCCESS;
        }

        $email = Str::lower(trim((string) $this->argument('email')));

        if ($email === '') {
            $this->error('Please provide an email address or use --all.');

            return self::FAILURE;
        }

        $user = User::query()->whereRaw('lower(email) = ?', [$email])->first();

        if (!$user) {
            $this->error("No account found for [{$email}].");

            return self::FAILURE;
        }

        $user->unlock();

        $this->info("Account [{$user->email}] has been unlocked.");

        return self::SUCCESS;
    }
}
