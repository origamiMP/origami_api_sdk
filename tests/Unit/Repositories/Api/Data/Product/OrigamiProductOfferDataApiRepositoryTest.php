<?php

namespace Tests\Unit\Repositories\Api\Data\Product;

use OrigamiMp\OrigamiApiSdk\ParamBags\Data\Product\UpdateProductOfferRequestParamBag;
use OrigamiMp\OrigamiApiSdk\Repositories\Api\Data\Product\OrigamiProductOfferDataApiRepository;
use Tests\TestCase;

class OrigamiProductOfferDataApiRepositoryTest extends TestCase
{
    /**
     * `PATCH catalog/products/variants/offers/{id}` should send the price before taxes.
     */
    public function test_update_case_1(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse(['data' => $this->mockProductOfferApiData(['id' => 11, 'price_tax_exc' => 50.0, 'price_tax_inc' => 60.0])]));
        $paramBag = new UpdateProductOfferRequestParamBag;
        $paramBag->priceTaxExc = 50.0;

        $offer = (new OrigamiProductOfferDataApiRepository($restClient))->update(11, $paramBag);

        $this->assertLastApiRequestWas('PATCH', 'catalog/products/variants/offers/11');
        $this->assertLastApiRequestJsonWas(['price_tax_exc' => 50.0]);
        $this->assertSame(60.0, $offer->priceTaxInc);
    }
}
