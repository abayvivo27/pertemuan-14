<?php

declare(strict_types=1);

namespace Pbo\DesignPattern\Strategies;

use Pbo\DesignPattern\Contracts\StrategiNilai;

class Rekap
{
    public function __construct(
        private StrategiNilai $strategi
    ) {}

    public function setStrategi(StrategiNilai $strategi): void
    {
        $this->strategi = $strategi;
    }

    /**
     * @param array<int, float|int> $nilai
     */
    public function nilaiAkhir(array $nilai): float
    {
        return $this->strategi->hitung($nilai);
    }
}
