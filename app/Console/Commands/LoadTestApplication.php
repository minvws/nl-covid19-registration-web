<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\User;
use App\Models\Vaccination;
use Faker\Factory;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Hash;

class LoadTestApplication extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'load:test {administrators} {registrators} {vaccinations}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Load testing script';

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
     * @throws \JsonException
     */
    public function handle()
    {
        $faker = Factory::create();
        $administrators = $this->argument('administrators');
        if (!is_numeric($administrators) || $administrators < 1) {
            $this->error("Administrators must be positive integer");
            return 1;
        }
        $registrators = $this->argument('registrators');
        if (!is_numeric($registrators) || $registrators < 1) {
            $this->error("Registrators must be positive integer");
            return 1;
        }
        $vaccinations = $this->argument('vaccinations');
        if (!is_numeric($vaccinations) || $vaccinations < 1) {
            $this->error("Vaccinations must be positive integer");
            return 1;
        }

        if (!App::environment('local')) {
            $this->error("Load test should only be ran in local environment");
            return 1;
        }

        $this->info('Adding ' . $administrators . ' administrators.');

        $timeStart = microtime(true);

        for ($i = 0; $i < $administrators; $i++) {
            $user = User::create([
                "email" => $faker->unique()->email,
                "name" => $faker->name,
                "password" => Hash::make($faker->password),
                "is_admin" => true,
                "is_auditor" => false,
            ]);
            $user->onboarded = true;
            $user->active = true;
            $user->save();
        }

        $this->info('Took: ' . (microtime(true) - $timeStart));

        $this->info('Adding ' . $registrators . ' registerators.');
        $timeStart = microtime(true);

        for ($i = 0; $i < $registrators; $i++) {
            /** @var User $admin */
            $admin = User::whereIsAdmin(true)->inRandomOrder()->first();
            $user = User::create([
                "email" => $faker->unique()->email,
                "name" => $faker->name,
                "password" => Hash::make($faker->password),
                "is_admin" => false,
                "created_by" => $admin->id,
            ]);
            $user->onboarded = true;
            $user->active = true;
            $user->save();
        }

        $this->info('Took: ' . (microtime(true) - $timeStart));

        $this->info('Adding ' . $vaccinations . ' vaccinations.');
        $timeStart = microtime(true);

        for ($i = 0; $i < $vaccinations; $i++) {
            /** @var User $registrator */
            $registrator = User::whereIsAdmin(false)->inRandomOrder()->first();
            Vaccination::create([
                'registration' => json_encode([
                        "source" => "web",
                        "type" => "bsn",
                        "bsn" => $faker->sha256,
                        "zorgnummer" => $faker->sha256,
                        "surname" => $faker->sha256,
                        "date_of_birth" => $faker->sha256,
                        "date_of_vaccination" => $faker->sha256,
                        "lot_number" => $faker->sha256,
                        "location" => $faker->sha256,
                        "note" => $faker->sha256,
                        "vaccine_name" => $faker->sha256,
                        "vaccination_number" => $faker->sha256,
                        "agb_code" => $faker->sha256,
                        "applicator" => $faker->sha256,
                        "applicator_function" => $faker->sha256,
                        "selection_criterion" => $faker->sha256,
                        'registrant' => $registrator->email,
                        'datetime' => now()->toIso8601String(),
                    ], JSON_THROW_ON_ERROR)
            ]);
        }

        $this->info('Took: ' . (microtime(true) - $timeStart));

        return 0;
    }
}
