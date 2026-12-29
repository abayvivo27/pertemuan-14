<?php

declare(strict_types=1);

spl_autoload_register(function (string $class): void {
    $prefix = 'Pbo\\DesignPattern\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relativeClass = substr($class, strlen($prefix));
    $file = __DIR__ . '/src/' . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});

use Pbo\DesignPattern\Factories\NotifikasiFactory;
use Pbo\DesignPattern\Strategies\Berbobot;
use Pbo\DesignPattern\Strategies\RataRata;
use Pbo\DesignPattern\Strategies\Rekap;

// 1. Uji Factory Notifikasi
$email = NotifikasiFactory::buat('email');
echo $email->kirim('Tugas PBO diterima') . PHP_EOL;

$wa = NotifikasiFactory::buat('wa');
echo $wa->kirim('Pengingat pengumpulan lab') . PHP_EOL;

try {
    NotifikasiFactory::buat('sms');
} catch (InvalidArgumentException $e) {
    echo 'Error: ' . $e->getMessage() . PHP_EOL;
}

// 2. Uji Strategy Nilai & Rekap
$nilai = [80, 90, 100];
$rekap = new Rekap(new RataRata());
echo 'Rata-rata: ' . $rekap->nilaiAkhir($nilai) . PHP_EOL;

$nilaiBerbobot = [80, 70, 90];
$rekap->setStrategi(new Berbobot());
echo 'Berbobot (30/30/40): ' . $rekap->nilaiAkhir($nilaiBerbobot) . PHP_EOL;
