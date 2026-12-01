<?php

namespace OrigamiMp\OrigamiApiSdk\Traits\Dtos;

trait HasAmounts
{
    /**
     * Exposes an amount the API sends as a JSON number as a string with its 2 decimals, like every amount (`1234.5`
     * gives `'1234.50'`).
     */
    protected function formatAmount(int|float $amount): string
    {
        return number_format($amount, 2, '.', '');
    }
}
