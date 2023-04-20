<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Services\AgbService;
use Illuminate\Console\Command;

class Vektis extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'vektis {agbcode}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Vektis test command';

    /**
     * Execute the console command.
     */
    public function handle(AgbService $agbService): int
    {
        dump($agbService->fetch(strval($this->argument('agbcode'))));

        return 0;
    }
}
