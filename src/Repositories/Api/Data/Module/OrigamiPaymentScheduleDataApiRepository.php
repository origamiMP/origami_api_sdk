<?php

namespace OrigamiMp\OrigamiApiSdk\Repositories\Api\Data\Module;

use OrigamiMp\OrigamiApiSdk\Dtos\Module\PaymentScheduleListDto;
use OrigamiMp\OrigamiApiSdk\Exceptions\Api\OrigamiApiClientErrorException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Api\OrigamiApiForbiddenException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Api\OrigamiApiMultipleException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Api\OrigamiApiUnknownException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Client\HttpClientException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\Module\PaymentScheduleListDtoNotConstructableException;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\Module\ListPaymentScheduleRequestParamBag;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\Module\SyncPaymentScheduleRequestParamBag;
use OrigamiMp\OrigamiApiSdk\Repositories\Api\Data\OrigamiDataApiRepository;

/**
 * The payment schedules of a module able to debit installments (an error for any other module). Reserved to operators.
 */
class OrigamiPaymentScheduleDataApiRepository extends OrigamiDataApiRepository
{
    /**
     * The schedules of the module, inactive ones included, with their steps.
     *
     * @throws HttpClientException
     * @throws OrigamiApiUnknownException
     * @throws PaymentScheduleListDtoNotConstructableException
     * @throws OrigamiApiForbiddenException
     * @throws OrigamiApiClientErrorException
     */
    public function list(int $moduleId, ?ListPaymentScheduleRequestParamBag $paramBag = null): PaymentScheduleListDto
    {
        $response = $this->restClient->get("modules/{$moduleId}/payment_schedules", $paramBag);
        $responseContent = $this->decodeResponse($response);

        return new PaymentScheduleListDto($responseContent);
    }

    /**
     * Replaces all the schedules of the module with the ones sent: a schedule not sent is deleted, with its
     * eligibility rules. Answers the schedules saved.
     *
     * @throws HttpClientException
     * @throws OrigamiApiUnknownException
     * @throws PaymentScheduleListDtoNotConstructableException
     * @throws OrigamiApiForbiddenException
     * @throws OrigamiApiClientErrorException
     * @throws OrigamiApiMultipleException
     */
    public function sync(int $moduleId, SyncPaymentScheduleRequestParamBag $paramBag): PaymentScheduleListDto
    {
        $response = $this->restClient->put("modules/{$moduleId}/payment_schedules", $paramBag);
        $responseContent = $this->decodeResponse($response);

        return new PaymentScheduleListDto($responseContent);
    }
}
