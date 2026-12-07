<?php

namespace OrigamiMp\OrigamiApiSdk\Repositories\Api\Data\Product;

use OrigamiMp\OrigamiApiSdk\Dtos\Product\ProductOfferDto;
use OrigamiMp\OrigamiApiSdk\Exceptions\Api\OrigamiApiResponseWithoutDataException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Api\OrigamiApiUnknownException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Client\HttpClientException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\Product\ProductOfferDtoNotConstructableException;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\Product\UpdateProductOfferRequestParamBag;
use OrigamiMp\OrigamiApiSdk\Repositories\Api\Data\OrigamiDataApiRepository;

class OrigamiProductOfferDataApiRepository extends OrigamiDataApiRepository
{
    /**
     * @throws HttpClientException
     * @throws OrigamiApiUnknownException
     * @throws OrigamiApiResponseWithoutDataException
     * @throws ProductOfferDtoNotConstructableException
     */
    public function update(int $id, UpdateProductOfferRequestParamBag $paramBag): ProductOfferDto
    {
        $response = $this->restClient->patch("catalog/products/variants/offers/{$id}", $paramBag);
        $responseContent = $this->decodeResponse($response);

        return new ProductOfferDto($this->getResponseContentData($responseContent));
    }
}
