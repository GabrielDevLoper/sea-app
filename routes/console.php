<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Jobs\SyncCustomerStatusJob;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('customers:sync-status', function () {
    $this->info('Disparando sincronização de situação de clientes na fila...');
    dispatch(new SyncCustomerStatusJob());
    $this->info('Job despachado com sucesso!');
})->purpose('Dispara o job de sincronização de status de clientes.');

// Agenda o Job para rodar de hora em hora
Schedule::job(new SyncCustomerStatusJob)->hourly();
