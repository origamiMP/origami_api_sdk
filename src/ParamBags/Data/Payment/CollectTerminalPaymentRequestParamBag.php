<?php

namespace OrigamiMp\OrigamiApiSdk\ParamBags\Data\Payment;

use OrigamiMp\OrigamiApiSdk\ParamBags\RequestParamBag;

class CollectTerminalPaymentRequestParamBag extends RequestParamBag
{
    public string $amount;

    public string $currency;

    public string $reader;

    public int $previousPaymentId;

    protected function getJsonRequestParamsList(): array
    {
        return ['amount' => 'amount', 'currency' => 'currency', 'reader' => 'reader', 'previousPaymentId' => 'previous_payment_id'];
    }
}
