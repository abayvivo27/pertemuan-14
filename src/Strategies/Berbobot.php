<?php

declare(strict_types=1);

namespace Pbo\DesignPattern\Strategies;

use InvalidArgumentException;
use Pbo\DesignPattern\Contracts\StrategiNilai;

class Berbobot implements StrategiNilai
{
    /**
     * Bobot default: Tugas 30%, UTS 30%, UAS 40%.
     */
    public function hitung(array $nilai): float
    {
        if (count($nilai) < 3) {
            throw new InvalidArgumentException('Strategi berbobot membutuhkan minimal 3 nilai [tugas, uts, uas].');
        }

        [$tugas, $uts, $uas] = [
            (float) $nilai[0],
            (float) $nilai[1],
            (float) $nilai[2],
        ];

        $hasil = ($tugas * 0.30) + ($uts * 0.30) + ($uas * 0.40);
        return round($hasil, 2);
    }
}
