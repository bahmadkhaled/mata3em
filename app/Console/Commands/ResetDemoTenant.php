<?php

namespace App\Console\Commands;

use Database\Seeders\DemoSeeder;
use Illuminate\Console\Command;

class ResetDemoTenant extends Command
{
    protected $signature = 'Mata3em:reset-demo';

    protected $description = 'Reset the demo tenant sandbox data';

    public function handle(): int
    {
        $this->info('Resetting demo tenant data…');

        $this->call('db:seed', ['--class' => DemoSeeder::class, '--force' => true]);

        $this->info('Demo tenant reset complete.');

        return self::SUCCESS;
    }
}
