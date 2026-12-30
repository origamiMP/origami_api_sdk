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
     * The logs of a module, the most recent first. Reserved to operators. The date filters include both bounds: a log
     * created at the very moment of `createdAfter` or `createdBefore` is listed. `beforeId` only lists the logs older
     * than the given one: with the id of the last log listed, and always the first page, it gives the next logs without
     * the shift that a log created meanwhile causes to the pages.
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
