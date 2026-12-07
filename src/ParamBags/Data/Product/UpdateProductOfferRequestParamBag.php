<?php

namespace OrigamiMp\OrigamiApiSdk\ParamBags\Data\Product;

use OrigamiMp\OrigamiApiSdk\ParamBags\RequestParamBag;

class UpdateProductOfferRequestParamBag extends RequestParamBag
{
    // The API takes the price before taxes, and works out the price with taxes from the tax of the offer.
    public float $priceTaxExc;

    protected function getJsonRequestParamsList(): array
    {
        return [
            'priceTaxExc' => 'price_tax_exc',
        ];
    }
}
