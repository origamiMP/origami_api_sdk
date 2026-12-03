<?php

namespace OrigamiMp\OrigamiApiSdk\Repositories\Api\Data\Module;

use OrigamiMp\OrigamiApiSdk\Dtos\Module\SendCloud\SendCloudCarrierListDto;
use OrigamiMp\OrigamiApiSdk\Exceptions\Api\OrigamiApiBadRequestException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Api\OrigamiApiForbiddenException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Api\OrigamiApiUnknownException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Client\HttpClientException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\Module\SendCloud\SendCloudCarrierListDtoNotConstructableException;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\Module\CreateSendCloudCarrierRequestParamBag;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\Module\DeleteSendCloudCarrierRequestParamBag;
use OrigamiMp\OrigamiApiSdk\Repositories\Api\Data\OrigamiDataApiRepository;

/**
 * The carriers of the SendCloud module, each one installed as a shipping type of the marketplace. Reserved to
 * operators.
 */
class OrigamiSendCloudCarrierDataApiRepository extends OrigamiDataApiRepository
{
    /**
     * Every carrier the module can offer, installed or not.
     *
     * @throws HttpClientException
     * @throws OrigamiApiUnknownException
     * @throws SendCloudCarrierListDtoNotConstructableException
     * @throws OrigamiApiForbiddenException
     */
    public function list(): SendCloudCarrierListDto
    {
        $response = $this->restClient->get('modules/send_cloud/carriers');
        $responseContent = $this->decodeResponse($response);

        return new SendCloudCarrierListDto($responseContent);
    }

    /**
     * Installs a carrier, by creating its shipping type. Answers 204: list the carriers again to get the id of the
     * shipping type.
     *
     * @throws HttpClientException
     * @throws OrigamiApiUnknownException
     * @throws OrigamiApiForbiddenException
     * @throws OrigamiApiBadRequestException
     */
    public function create(CreateSendCloudCarrierRequestParamBag $paramBag): void
    {
        $this->restClient->post('modules/send_cloud/carriers', $paramBag);
    }

    /**
     * Uninstalls a carrier, by deleting its shipping type.
     *
     * @throws HttpClientException
     * @throws OrigamiApiUnknownException
     * @throws OrigamiApiForbiddenException
     * @throws OrigamiApiBadRequestException
     */
    public function delete(DeleteSendCloudCarrierRequestParamBag $paramBag): void
    {
        $this->restClient->delete('modules/send_cloud/carriers', $paramBag);
    }
}
