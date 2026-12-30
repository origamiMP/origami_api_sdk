<?php

namespace OrigamiMp\OrigamiApiSdk\Repositories\Api\Data\Product;

use OrigamiMp\OrigamiApiSdk\Exceptions\Api\OrigamiApiClientErrorException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Api\OrigamiApiUnknownException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Client\HttpClientException;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\Product\UpdateProductOfferRequestParamBag;
use OrigamiMp\OrigamiApiSdk\Repositories\Api\Data\OrigamiDataApiRepository;

class OrigamiProductOfferDataApiRepository extends OrigamiDataApiRepository
{
    /**
     * The API answers without content: read the offer again to see its price with taxes.
     *
     * @throws HttpClientException
     * @throws OrigamiApiUnknownException
     * @throws OrigamiApiClientErrorException
     */
    public function update(int $id, UpdateProductOfferRequestParamBag $paramBag): void
    {
        $this->restClient->patch("catalog/products/variants/offers/{$id}", $paramBag);
    }
}
