<?php

namespace Tests\Unit\Repositories\Api\Data\Product;

use OrigamiMp\OrigamiApiSdk\ParamBags\Data\Product\UpdateProductOfferRequestParamBag;
use OrigamiMp\OrigamiApiSdk\Repositories\Api\Data\Product\OrigamiProductOfferDataApiRepository;
use Tests\TestCase;

class OrigamiProductOfferDataApiRepositoryTest extends TestCase
{
    /**
     * `PATCH catalog/products/variants/offers/{id}` should send the price before taxes as a string, with the 6 decimals
     * the API keeps.
     */
    public function test_update_case_1(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->emptyResponse());
        $paramBag = new UpdateProductOfferRequestParamBag;
        $paramBag->priceTaxExc = '12.345678';

        (new OrigamiProductOfferDataApiRepository($restClient))->update(11, $paramBag);

        $this->assertLastApiRequestWas('PATCH', 'catalog/products/variants/offers/11');
        // the raw body, assertLastApiRequestJsonWas() comparing loosely a string with a float
        $this->assertSame('{"price_tax_exc":"12.345678"}', (string) $this->lastApiRequest()->getBody());
    }

    /**
     * `PATCH catalog/products/variants/offers/{id}` should send a price set to null as null.
     */
    public function test_update_case_2(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->emptyResponse());
        $paramBag = new UpdateProductOfferRequestParamBag;
        $paramBag->priceTaxExc = null;

        (new OrigamiProductOfferDataApiRepository($restClient))->update(11, $paramBag);

        $this->assertSame('{"price_tax_exc":null}', (string) $this->lastApiRequest()->getBody());
    }
}
