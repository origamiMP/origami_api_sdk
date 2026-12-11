<?php

namespace OrigamiMp\OrigamiApiSdk\Repositories\Api\Data\Payment;

use OrigamiMp\OrigamiApiSdk\Dtos\Payment\TerminalStatusDto;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\Payment\CancelTerminalPaymentRequestParamBag;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\Payment\CollectTerminalPaymentRequestParamBag;
use OrigamiMp\OrigamiApiSdk\Repositories\Api\Data\OrigamiDataApiRepository;

class OrigamiTerminalPaymentDataApiRepository extends OrigamiDataApiRepository
{
    public function status(int $orderId, ?int $orderSellerId = null): TerminalStatusDto
    {
        $response = $this->restClient->get($this->orderPath($orderId, $orderSellerId));

        return new TerminalStatusDto($this->getResponseContentData($this->decodeResponse($response)));
    }

    public function collect(int $orderId, ?int $orderSellerId, CollectTerminalPaymentRequestParamBag $params): int
    {
        $response = $this->restClient->post($this->orderPath($orderId, $orderSellerId), $params);

        return (int) $this->getResponseContentData($this->decodeResponse($response))->id;
    }

    public function cancel(int $paymentId, CancelTerminalPaymentRequestParamBag $params): string
    {
        $response = $this->restClient->post("modules/stripe/terminal/payments/{$paymentId}/cancel", $params);

        return (string) $this->getResponseContentData($this->decodeResponse($response))->state;
    }

    private function orderPath(int $orderId, ?int $orderSellerId): string
    {
        return "modules/stripe/terminal/orders/{$orderId}".($orderSellerId === null ? '' : "/{$orderSellerId}");
    }
}
