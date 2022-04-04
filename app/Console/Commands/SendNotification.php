<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class SendNotification extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'notification:send {email} {message}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send a Notification to the user, please use valid json';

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

        UserNotification::create([
            'user_id' => $user->id,
            'message' => $this->argument('message'),
            'registered_at' => Carbon::now()
        ]);
        return 0;
    }
}
