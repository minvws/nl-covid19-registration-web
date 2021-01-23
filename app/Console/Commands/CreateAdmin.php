<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Providers\Google2FA;
use App\Providers\TwoFactorAuthenticationProvider;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateAdmin extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:create {email} {name} {password}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create the initial admin usr';

    /**
     * @var TwoFactorAuthenticationProvider
     */
    protected $authenticationProvider;

    /**
     * Create a new command instance.
     *
     * @param TwoFactorAuthenticationProvider $authenticationProvider
     */
    public function __construct(TwoFactorAuthenticationProvider $authenticationProvider)
    {
        parent::__construct();

        $this->authenticationProvider = $authenticationProvider;
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $passwd = $this->argument('password');
        if (!is_string($passwd)) {
            $this->error("Incorrect password");
            return 1;
        }

        $user = User::create([
            "email" => $this->argument('email'),
            "name" => $this->argument('name'),
            "password" => Hash::make($passwd),
            "is_admin" => true
        ]);

        $user->forceFill([
            'onboarded' => true,
            'active' => true,
            'two_factor_secret' => encrypt($this->authenticationProvider->generateSecretKey()),
            'two_factor_recovery_codes' => null,
            'password_updated_at' => now()
        ]);
        $user->save();

        $this->info($user->twoFactorQrCodeUrl());

        return 0;
    }
}
