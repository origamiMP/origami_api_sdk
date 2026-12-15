<?php

namespace OrigamiMp\OrigamiApiSdk\ParamBags\Data\Module\SyncPaymentSchedule;

use OrigamiMp\OrigamiApiSdk\Enums\Dtos\Module\PaymentScheduleStepDtoTriggerTypeEnum;
use OrigamiMp\OrigamiApiSdk\ParamBags\ParamBag;
use OrigamiMp\OrigamiApiSdk\Traits\ParamBags\HasAmounts;

/**
 * One step of a schedule, in the order of the debits: the last one has no percentage, it takes the rest. A step
 * triggered by a state of the order seller sends its `stateId`, a step triggered by a delay its `delayDays`.
 */
class SyncPaymentScheduleStepParamBag extends ParamBag
{
    use HasAmounts;

    /** Accepted by the API with at most 2 decimals, like an amount. */
    public ?string $percentage;

    public PaymentScheduleStepDtoTriggerTypeEnum $triggerType;

    public int $stateId;

    public int $delayDays;

    protected function getPropertiesToApiKeys(): array
    {
        return [
            'percentage'  => fn (?string $percentage) => ['percentage' => $this->roundAmount($percentage)],
            'triggerType' => 'trigger_type',
            'stateId'     => 'state_id',
            'delayDays'   => 'delay_days',
        ];
    }
}
