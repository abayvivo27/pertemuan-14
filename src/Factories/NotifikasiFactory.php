<?php

declare(strict_types=1);

namespace Pbo\DesignPattern\Factories;

use InvalidArgumentException;
use Pbo\DesignPattern\Contracts\Notifikasi;
use Pbo\DesignPattern\Notifications\EmailNotifikasi;
use Pbo\DesignPattern\Notifications\WhatsAppNotifikasi;

class NotifikasiFactory
{
    public static function buat(string $jenis): Notifikasi
    {
        return match (strtolower(trim($jenis))) {
            'email' => new EmailNotifikasi(),
            'wa', 'whatsapp' => new WhatsAppNotifikasi(),
            default => throw new InvalidArgumentException("Jenis notifikasi tidak dikenal: {$jenis}"),
        };
    }
}
