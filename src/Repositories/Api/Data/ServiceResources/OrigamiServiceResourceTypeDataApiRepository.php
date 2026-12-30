<?php

namespace OrigamiMp\OrigamiApiSdk\Repositories\Api\Data\ServiceResources;

use OrigamiMp\OrigamiApiSdk\Dtos\ServiceResources\ServiceResourceTypeDto;
use OrigamiMp\OrigamiApiSdk\Dtos\ServiceResources\ServiceResourceTypeListDto;
use OrigamiMp\OrigamiApiSdk\Exceptions\Api\OrigamiApiClientErrorException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Api\OrigamiApiResponseWithoutDataException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Api\OrigamiApiUnknownException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Client\HttpClientException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\ServiceResources\ServiceResourceTypeDtoNotConstructableException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\ServiceResources\ServiceResourceTypeListDtoNotConstructableException;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\ServiceResources\CreateServiceResourceTypeRequestParamBag;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\ServiceResources\ListServiceResourceTypeRequestParamBag;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\ServiceResources\UpdateServiceResourceTypeRequestParamBag;
use OrigamiMp\OrigamiApiSdk\Repositories\Api\Data\OrigamiDataApiRepository;

class OrigamiServiceResourceTypeDataApiRepository extends OrigamiDataApiRepository
{
    /**
     * @throws HttpClientException
     * @throws OrigamiApiUnknownException
     * @throws ServiceResourceTypeListDtoNotConstructableException
     * @throws OrigamiApiClientErrorException
     */
    public function list(?ListServiceResourceTypeRequestParamBag $paramBag = null): ServiceResourceTypeListDto
    {
        $response = $this->restClient->get('modules/service_resources/resource-types', $paramBag);
        $responseContent = $this->decodeResponse($response);

        return new ServiceResourceTypeListDto($responseContent);
    }

    /**
     * @throws HttpClientException
     * @throws OrigamiApiUnknownException
     * @throws OrigamiApiResponseWithoutDataException
     * @throws ServiceResourceTypeDtoNotConstructableException
     * @throws OrigamiApiClientErrorException
     */
    public function create(CreateServiceResourceTypeRequestParamBag $paramBag): ServiceResourceTypeDto
    {
        $response = $this->restClient->post('modules/service_resources/resource-types', $paramBag);
        $responseContent = $this->decodeResponse($response);

        return new ServiceResourceTypeDto($this->getResponseContentData($responseContent));
    }

    /**
     * @throws HttpClientException
     * @throws OrigamiApiUnknownException
     * @throws OrigamiApiResponseWithoutDataException
     * @throws ServiceResourceTypeDtoNotConstructableException
     * @throws OrigamiApiClientErrorException
     */
    public function update(int $id, UpdateServiceResourceTypeRequestParamBag $paramBag): ServiceResourceTypeDto
    {
        $response = $this->restClient->patch("modules/service_resources/resource-types/{$id}", $paramBag);
        $responseContent = $this->decodeResponse($response);

        return new ServiceResourceTypeDto($this->getResponseContentData($responseContent));
    }

    /**
     * @throws HttpClientException
     * @throws OrigamiApiUnknownException
     * @throws OrigamiApiClientErrorException
     */
    public function delete(int $id): void
    {
        $this->restClient->delete("modules/service_resources/resource-types/{$id}");
    }
}
