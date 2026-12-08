<?php

namespace OrigamiMp\OrigamiApiSdk\Traits\Dtos;

trait HasAmounts
{
    /**
     * Exposes as a string with 2 decimals an amount that the API rounds to 2 decimals and sends as a JSON number
     * (`1234.5` gives `'1234.50'`). Not for an amount the API sends with more decimals: they would be rounded silently.
     */
    protected function formatAmount(int|float $amount): string
    {
        return number_format($amount, 2, '.', '');
    }
}
