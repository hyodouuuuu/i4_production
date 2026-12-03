<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require_once __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$count = App\Models\Pengurus::where('nama', 'like', '%Davin%')
    ->update(['jabatan' => 'Koordinator Klaster']);

echo "UPDATED={$count}\n";
