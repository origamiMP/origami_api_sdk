<?php

namespace OrigamiMp\OrigamiApiSdk\Repositories\Api\Data\Payment;

use OrigamiMp\OrigamiApiSdk\Dtos\Payment\TerminalStatusDto;
use OrigamiMp\OrigamiApiSdk\Exceptions\Api\OrigamiApiClientErrorException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Api\OrigamiApiResponseWithoutDataException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Api\OrigamiApiUnknownException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Client\HttpClientException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\Payment\TerminalStatusDtoNotConstructableException;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\Payment\CancelTerminalPaymentRequestParamBag;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\Payment\CollectTerminalPaymentRequestParamBag;
use OrigamiMp\OrigamiApiSdk\Repositories\Api\Data\OrigamiDataApiRepository;

class OrigamiTerminalPaymentDataApiRepository extends OrigamiDataApiRepository
{
    /**
     * @throws HttpClientException
     * @throws OrigamiApiUnknownException
     * @throws OrigamiApiResponseWithoutDataException
     * @throws TerminalStatusDtoNotConstructableException
     * @throws OrigamiApiClientErrorException
     */
    public function getStatus(int $orderId, ?int $orderSellerId = null): TerminalStatusDto
    {
        $response = $this->restClient->get($this->orderPath($orderId, $orderSellerId));

        return new TerminalStatusDto($this->getResponseContentData($this->decodeResponse($response)));
    }

    /**
     * @throws HttpClientException
     * @throws OrigamiApiUnknownException
     * @throws OrigamiApiResponseWithoutDataException
     * @throws OrigamiApiClientErrorException
     */
    public function collect(int $orderId, ?int $orderSellerId, CollectTerminalPaymentRequestParamBag $paramBag): int
    {
        $response = $this->restClient->post($this->orderPath($orderId, $orderSellerId), $paramBag);

        return (int) $this->getResponseContentData($this->decodeResponse($response))->id;
    }

    /**
     * @throws HttpClientException
     * @throws OrigamiApiUnknownException
     * @throws OrigamiApiResponseWithoutDataException
     * @throws OrigamiApiClientErrorException
     */
    public function cancel(int $paymentId, CancelTerminalPaymentRequestParamBag $paramBag): string
    {
        $response = $this->restClient->post("modules/stripe/terminal/payments/{$paymentId}/cancel", $paramBag);

        return (string) $this->getResponseContentData($this->decodeResponse($response))->state;
    }

    private function orderPath(int $orderId, ?int $orderSellerId): string
    {
        return "modules/stripe/terminal/orders/{$orderId}".($orderSellerId === null ? '' : "/{$orderSellerId}");
    }
}
