<?php

namespace OrigamiMp\OrigamiApiSdk\ParamBags\Data\Payment;

use OrigamiMp\OrigamiApiSdk\ParamBags\RequestParamBag;

class CancelTerminalPaymentRequestParamBag extends RequestParamBag
{
    public int $orderId;

    public int $orderSellerId;

    protected function getJsonRequestParamsList(): array
    {
        return ['orderId' => 'order_id', 'orderSellerId' => 'order_seller_id'];
    }
}
