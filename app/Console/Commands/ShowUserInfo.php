<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class ShowUserInfo extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'user:show-info {email}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Show various user information';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $user = User::where('email', $this->argument('email'))->first();

        if (!$user) {
            $this->error("User not found");
            return 1;
        }

        if ($user->is_admin) {
            $this->info($user->name . " is an admin");

            $this->table(
                [
                    "Unresolved notifications",
                    "Active registrants",
                    "Organisation",
                    "Active admins in organisation"
                ],
                [
                    [
                        $user->userNotifications()
                            ->whereNull('resolved_at')
                            ->count(),
                        $user->users()
                            ->whereActive(true)
                            ->count(),
                        $user->organisation ? $user->organisation->label : 'None',
                        $user->organisation ? $user->organisation->users()
                            ->whereIsAdmin(true)
                            ->whereActive(true)
                            ->whereNotIn("id", [$user->id])
                            ->count() : 0
                    ]
                ]
            );
        }

        return 0;
    }
}
