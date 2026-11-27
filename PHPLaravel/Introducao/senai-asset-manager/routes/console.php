<?php
declare(strict_types=1);

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\AtivoController;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('senai:status', function (): void {
    $this->info('SENAI Asset Manager');
    $this->line('Ambiente: ' . (string) env('APP_ENV', 'local'));
    $this->line('Ativos operacionais: ' . AtivoController::totalOperacionais());
})->purpose('Exibe o status operacional da plataforma SENAI');
