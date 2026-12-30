<?php

namespace OrigamiMp\OrigamiApiSdk\Repositories\Api\Data\Service;

use OrigamiMp\OrigamiApiSdk\Dtos\Service\ServicePlanningListDto;
use OrigamiMp\OrigamiApiSdk\Exceptions\Api\OrigamiApiClientErrorException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Api\OrigamiApiUnknownException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Client\HttpClientException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\Service\ServicePlanningListDtoNotConstructableException;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\Service\ListServicePlanningRequestParamBag;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\Service\UpdateServicePlanningRequestParamBag;
use OrigamiMp\OrigamiApiSdk\Repositories\Api\Data\OrigamiDataApiRepository;

class OrigamiServicePlanningDataApiRepository extends OrigamiDataApiRepository
{
    /**
     * @throws HttpClientException
     * @throws OrigamiApiUnknownException
     * @throws ServicePlanningListDtoNotConstructableException
     * @throws OrigamiApiClientErrorException
     */
    public function list(?ListServicePlanningRequestParamBag $paramBag = null): ServicePlanningListDto
    {
        $response = $this->restClient->get('catalog/service-plannings', $paramBag);
        $responseContent = $this->decodeResponse($response);

        return new ServicePlanningListDto($responseContent);
    }

    /**
     * The API answers without content.
     *
     * @throws HttpClientException
     * @throws OrigamiApiUnknownException
     * @throws OrigamiApiClientErrorException
     */
    public function update(int $id, UpdateServicePlanningRequestParamBag $paramBag): void
    {
        $this->restClient->patch("catalog/service-plannings/{$id}", $paramBag);
    }
}
