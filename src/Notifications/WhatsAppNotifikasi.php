<?php

declare(strict_types=1);

namespace Pbo\DesignPattern\Notifications;

use Pbo\DesignPattern\Contracts\Notifikasi;

class WhatsAppNotifikasi implements Notifikasi
{
    public function kirim(string $pesan): string
    {
        return "[WhatsApp] " . $pesan;
    }
}
