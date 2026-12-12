<?php

namespace App\Traits;

trait FormatsEtb
{
    public function toEtb(int $santim): string
    {
        return number_format($santim / 100, 2)
            . ' ETB';
    }

}
