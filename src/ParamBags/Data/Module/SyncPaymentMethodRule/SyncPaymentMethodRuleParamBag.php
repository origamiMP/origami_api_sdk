<?php

namespace OrigamiMp\OrigamiApiSdk\ParamBags\Data\Module\SyncPaymentMethodRule;

use OrigamiMp\OrigamiApiSdk\ParamBags\ParamBag;
use OrigamiMp\OrigamiApiSdk\Traits\ParamBags\HasAmounts;

/**
 * One eligibility rule of a payment method: the customer groups and / or the cart amount range allowed to use it.
 */
class SyncPaymentMethodRuleParamBag extends ParamBag
{
    use HasAmounts;

    public string $paymentMethod;

    public ?string $minAmount;

    public ?string $maxAmount;

    /** @var array<int, int> */
    public array $customerGroupIds;

    protected function getPropertiesToApiKeys(): array
    {
        return [
            'paymentMethod'    => 'payment_method',
            'minAmount'        => fn (?string $minAmount) => ['min_amount' => $this->roundAmount($minAmount)],
            'maxAmount'        => fn (?string $maxAmount) => ['max_amount' => $this->roundAmount($maxAmount)],
            'customerGroupIds' => 'customer_group_ids',
        ];
    }
}
