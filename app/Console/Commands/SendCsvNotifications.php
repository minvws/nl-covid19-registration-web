<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class SendCsvNotifications extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'notification:send-csv {email} {filename} {messages}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send a series of Notifications to the user, please use valid json (i.e. "[{},{},{}]")';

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

        $now = Carbon::now();

        $messages = $this->argument('messages');
        if (!is_string($messages)) {
            $this->error("Messages argument is not a string");
            return 1;
        }

        try {
            $messages = json_decode($messages, false, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            $this->error("Messages argument is not valid json");
            return 1;
        }

        foreach ($messages as $message) {
            UserNotification::create([
                'user_id' => $user->id,
                'message' => json_encode($message),
                'source_filename' => $this->argument('filename'),
                'source_submitted_at' => $now,
                'registered_at' => $now
            ]);
        }
        return 0;
    }
}
