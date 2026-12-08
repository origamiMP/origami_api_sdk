<?php

namespace Tests\Fixtures;

use OrigamiMp\OrigamiApiSdk\ParamBags\ParamBag;
use OrigamiMp\OrigamiApiSdk\Traits\ParamBags\HasAmounts;

/**
 * Minimal param bag with amounts, to test the HasAmounts trait of param bags: it sends nothing, and only exposes
 * `roundAmount()`.
 */
class AmountsParamBagFixture extends ParamBag
{
    use HasAmounts { roundAmount as public; }

    protected function getPropertiesToApiKeys(): array
    {
        return [];
    }
}
