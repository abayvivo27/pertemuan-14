<?php

declare(strict_types=1);

namespace Pbo\DesignPattern\Contracts;

interface Notifikasi
{
    public function kirim(string $pesan): string;
}
