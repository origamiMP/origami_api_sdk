<?php

namespace OrigamiMp\OrigamiApiSdk\Traits\ParamBags;

trait HasAmounts
{
    /**
     * Rounds half up to 2 decimals an amount sent to a parameter the API accepts with at most 2 decimals (`'99.999'`
     * gives `'100.00'`). Not for a parameter that accepts more decimals. A value that is not a number is sent as is,
     * for the API to refuse it.
     */
    protected function roundAmount(?string $amount): ?string
    {
        if (is_null($amount)) {
            return null;
        }

        try {
            return bcround($amount, 2);
        } catch (\ValueError) {
            return $amount;
        }
    }
}
