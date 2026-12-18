<?php

namespace OrigamiMp\OrigamiApiSdk\Repositories\Api\Data\Module;

use OrigamiMp\OrigamiApiSdk\Dtos\Module\ModuleLogListDto;
use OrigamiMp\OrigamiApiSdk\Exceptions\Api\OrigamiApiForbiddenException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Api\OrigamiApiUnknownException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Api\OrigamiApiUnprocessableEntityException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Client\HttpClientException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\Module\ModuleLogListDtoNotConstructableException;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\Module\ListModuleLogRequestParamBag;
use OrigamiMp\OrigamiApiSdk\Repositories\Api\Data\OrigamiDataApiRepository;

class OrigamiModuleLogDataApiRepository extends OrigamiDataApiRepository
{
    /**
     * The logs of a module, the most recent first. Reserved to operators. The date filters are strict: `createdAfter`
     * and `createdBefore` exclude a log created at that very moment.
     *
     * @throws HttpClientException
     * @throws OrigamiApiUnknownException
     * @throws ModuleLogListDtoNotConstructableException
     * @throws OrigamiApiForbiddenException
     * @throws OrigamiApiUnprocessableEntityException
     */
    public function list(int $moduleId, ?ListModuleLogRequestParamBag $paramBag = null): ModuleLogListDto
    {
        $response = $this->restClient->get("modules/{$moduleId}/logs", $paramBag);
        $responseContent = $this->decodeResponse($response);

        return new ModuleLogListDto($responseContent);
    }
}
