<?php

declare(strict_types=1);

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Console\Output\ConsoleOutput;

require __DIR__.'/../../vendor/autoload.php';

$app = require __DIR__.'/../../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

try {
    $connection = DB::connection();

    if ($connection->getDriverName() !== 'pgsql') {
        throw new RuntimeException('Koneksi deployment harus menggunakan pgsql.');
    }

    if ($app->environment('production')
        && ! in_array($connection->getConfig('sslmode'), ['require', 'verify-ca', 'verify-full'], true)) {
        throw new RuntimeException('Koneksi production memerlukan TLS PostgreSQL.');
    }

    $connection->transaction(function (): void {
        // Serialize overlapping Render deploys even when Neon uses transaction pooling.
        DB::select('select pg_advisory_xact_lock(?, ?)', [370426, 1]);

        $exitCode = Artisan::call('migrate', [
            '--force' => true,
            '--no-interaction' => true,
        ], new ConsoleOutput);

        if ($exitCode !== 0) {
            throw new RuntimeException('Artisan migrate gagal.');
        }
    });
} catch (Throwable $exception) {
    fwrite(STDERR, 'Migrasi Render gagal ('.get_class($exception)."). Periksa konfigurasi database dan migrasi.\n");
    exit(1);
}
