<?php

namespace OrigamiMp\OrigamiApiSdk\Traits\ParamBags;

trait HasAmounts
{
    /**
     * The API only accepts amounts with at most 2 decimals: an amount with more (`'99.999'`) is rounded half up
     * (`'100.00'`). A value that is not a number is sent as is, for the API to refuse it.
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
