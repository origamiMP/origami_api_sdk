<?php

namespace OrigamiMp\OrigamiApiSdk\Repositories\Api\Data\Tax;

use OrigamiMp\OrigamiApiSdk\Dtos\Tax\TaxDto;
use OrigamiMp\OrigamiApiSdk\Exceptions\Api\OrigamiApiClientErrorException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Api\OrigamiApiResponseWithoutDataException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Api\OrigamiApiUnknownException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Client\HttpClientException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\Tax\TaxDtoNotConstructableException;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\Tax\CreateTaxRequestParamBag;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\Tax\UpdateTaxRequestParamBag;
use OrigamiMp\OrigamiApiSdk\Repositories\Api\Data\OrigamiDataApiRepository;

class OrigamiTaxDataApiRepository extends OrigamiDataApiRepository
{
    /**
     * @throws HttpClientException
     * @throws OrigamiApiUnknownException
     * @throws OrigamiApiResponseWithoutDataException
     * @throws TaxDtoNotConstructableException
     * @throws OrigamiApiClientErrorException
     */
    public function create(CreateTaxRequestParamBag $paramBag): TaxDto
    {
        $response = $this->restClient->post('taxes', $paramBag);
        $responseContent = $this->decodeResponse($response);

        return new TaxDto($this->getResponseContentData($responseContent));
    }

    /**
     * @throws HttpClientException
     * @throws OrigamiApiUnknownException
     * @throws OrigamiApiClientErrorException
     */
    public function update(int $id, UpdateTaxRequestParamBag $paramBag): void
    {
        $this->restClient->patch("taxes/{$id}", $paramBag);
    }

    /**
     * @throws HttpClientException
     * @throws OrigamiApiUnknownException
     * @throws OrigamiApiClientErrorException
     */
    public function delete(int $id): void
    {
        $this->restClient->delete("taxes/{$id}");
    }
}
