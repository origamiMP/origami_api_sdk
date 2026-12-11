<?php

namespace OrigamiMp\OrigamiApiSdk\ParamBags\Data\Payment;

use OrigamiMp\OrigamiApiSdk\ParamBags\RequestParamBag;
use OrigamiMp\OrigamiApiSdk\Traits\ParamBags\HasAmounts;

class CollectTerminalPaymentRequestParamBag extends RequestParamBag
{
    use HasAmounts;

    public string $amount;

    public string $currency;

    public string $reader;

    public int $previousPaymentId;

    protected function getJsonRequestParamsList(): array
    {
        return ['amount' => fn (string $amount) => ['amount' => $this->roundAmount($amount)], 'currency' => 'currency', 'reader' => 'reader', 'previousPaymentId' => 'previous_payment_id'];
    }
}
