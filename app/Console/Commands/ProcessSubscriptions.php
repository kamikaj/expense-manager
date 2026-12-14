<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class ProcessSubscriptions extends Command
{
    protected $signature = 'subscriptions:process';

    protected $description = 'Tworzy wydatki dla subskrypcji z minionym terminem płatności';

    public function handle(SubscriptionProcessor $processor): int
    {
        $created = $processor->process();

        $this->info("Utworzono wydatków: {$created}");

        return self::SUCCESS;
    }
}