<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$rows = App\Models\Pengurus::where('is_active', true)
    ->orderBy('urutan')
    ->get(['id', 'nama', 'jabatan', 'urutan']);

echo "TOTAL=" . $rows->count() . "\n";
foreach ($rows as $r) {
    if (str_contains(strtolower($r->jabatan), 'koordinator')) {
        echo "id={$r->id} urutan={$r->urutan} jabatan={$r->jabatan} nama={$r->nama}\n";
    }
}

unlink(__FILE__);
