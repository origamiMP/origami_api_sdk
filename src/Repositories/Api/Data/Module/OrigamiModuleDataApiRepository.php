<?php

namespace OrigamiMp\OrigamiApiSdk\Repositories\Api\Data\Module;

use OrigamiMp\OrigamiApiSdk\Dtos\Module\AvailableModuleListDto;
use OrigamiMp\OrigamiApiSdk\Dtos\Module\AvailablePaymentMethodListDto;
use OrigamiMp\OrigamiApiSdk\Dtos\Module\ModuleDto;
use OrigamiMp\OrigamiApiSdk\Dtos\Module\ModuleListDto;
use OrigamiMp\OrigamiApiSdk\Exceptions\Api\OrigamiApiClientErrorException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Api\OrigamiApiForbiddenException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Api\OrigamiApiResponseWithoutDataException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Api\OrigamiApiUnknownException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Api\OrigamiApiUnprocessableEntityException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Client\HttpClientException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\Module\AvailableModuleListDtoNotConstructableException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\Module\AvailablePaymentMethodListDtoNotConstructableException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\Module\ModuleDtoNotConstructableException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\Module\ModuleListDtoNotConstructableException;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\Module\CreateModuleRequestParamBag;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\Module\GetAvailableModuleRequestParamBag;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\Module\GetModuleRequestParamBag;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\Module\ListModuleRequestParamBag;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\Module\UpdateModuleRequestParamBag;
use OrigamiMp\OrigamiApiSdk\Repositories\Api\Data\OrigamiDataApiRepository;

class OrigamiModuleDataApiRepository extends OrigamiDataApiRepository
{
    /**
     * @throws HttpClientException
     * @throws OrigamiApiUnknownException
     * @throws ModuleListDtoNotConstructableException
     */
    public function list(?ListModuleRequestParamBag $paramBag = null): ModuleListDto
    {
        $response = $this->restClient->get('modules', $paramBag);
        $responseContent = $this->decodeResponse($response);

        return new ModuleListDto($responseContent);
    }

    /**
     * @throws HttpClientException
     * @throws OrigamiApiUnknownException
     * @throws OrigamiApiResponseWithoutDataException
     * @throws ModuleDtoNotConstructableException
     */
    public function get(int $id, ?GetModuleRequestParamBag $paramBag = null): ModuleDto
    {
        $response = $this->restClient->get("modules/{$id}", $paramBag);
        $responseContent = $this->decodeResponse($response);

        return new ModuleDto($this->getResponseContentData($responseContent));
    }

    /**
     * Installs the module named in the param bag. A module unknown, or already installed, is refused with a 422.
     *
     * @throws HttpClientException
     * @throws OrigamiApiUnknownException
     * @throws OrigamiApiResponseWithoutDataException
     * @throws ModuleDtoNotConstructableException
     * @throws OrigamiApiForbiddenException
     * @throws OrigamiApiUnprocessableEntityException
     */
    public function create(CreateModuleRequestParamBag $paramBag): ModuleDto
    {
        $response = $this->restClient->post('modules', $paramBag);
        $responseContent = $this->decodeResponse($response);

        return new ModuleDto($this->getResponseContentData($responseContent));
    }

    /**
     * The configurations sent replace the saved ones as a whole (the API only keeps the keys it never exposes).
     * Answers 204 without a body: fetch the module again to get what was saved.
     *
     * @throws HttpClientException
     * @throws OrigamiApiUnknownException
     */
    public function update(int $id, UpdateModuleRequestParamBag $paramBag): void
    {
        $this->restClient->patch("modules/{$id}", $paramBag);
    }

    /**
     * Uninstalls the module.
     *
     * @throws HttpClientException
     * @throws OrigamiApiUnknownException
     * @throws OrigamiApiForbiddenException
     */
    public function delete(int $id): void
    {
        $this->restClient->delete("modules/{$id}");
    }

    /**
     * Every module the marketplace can use, installed or not (see `AvailableModuleDto::isInstalled()`), sorted by
     * display name.
     *
     * @throws HttpClientException
     * @throws OrigamiApiUnknownException
     * @throws AvailableModuleListDtoNotConstructableException
     * @throws OrigamiApiForbiddenException
     */
    public function getAvailable(?GetAvailableModuleRequestParamBag $paramBag = null): AvailableModuleListDto
    {
        $response = $this->restClient->get('modules/available', $paramBag);
        $responseContent = $this->decodeResponse($response);

        return new AvailableModuleListDto($responseContent);
    }

    /**
     * The payment methods an escrow payment module can offer, activated or not, the payment methods of its schedules
     * included (an error for any other module). Reserved to operators.
     *
     * @throws HttpClientException
     * @throws OrigamiApiUnknownException
     * @throws AvailablePaymentMethodListDtoNotConstructableException
     * @throws OrigamiApiForbiddenException
     * @throws OrigamiApiClientErrorException
     */
    public function getAvailablePaymentMethods(int $id): AvailablePaymentMethodListDto
    {
        $response = $this->restClient->get("modules/{$id}/payment_methods");
        $responseContent = $this->decodeResponse($response);

        return new AvailablePaymentMethodListDto($responseContent);
    }
}
