<?php

namespace OrigamiMp\OrigamiApiSdk\Dtos\Module;

use OrigamiMp\OrigamiApiSdk\Dtos\ApiResponseDto;
use OrigamiMp\OrigamiApiSdk\Enums\Dtos\Module\PaymentScheduleStepDtoTriggerTypeEnum;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\ApiResponseDtoNotConstructableException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\Module\PaymentScheduleStepDtoNotConstructableException;

/**
 * A step of a payment schedule, debited when the order seller reaches a state (`stateId`), or a number of days
 * (`delayDays`) after the order for the first step, after the previous step for the next ones.
 */
class PaymentScheduleStepDto extends ApiResponseDto
{
    public int $position;

    /** The percentage of the amount debited, null for the last step, which takes the rest. */
    public ?string $percentage;

    public PaymentScheduleStepDtoTriggerTypeEnum $triggerType;

    public ?int $stateId;

    public ?int $delayDays;

    /**
     * The trigger of the step, worded by the API in the language of the request (`À l'état « Expédiée »`,
     * `30 jours après l'échéance 1`...). Not a name: the schedule is named in its translations.
     */
    public string $label;

    protected function getDefaultDataStructureToProperties(): array
    {
        return [
            'position'     => 'position',
            'percentage'   => 'percentage',
            'trigger_type' => fn ($triggerType) => $this->triggerType = PaymentScheduleStepDtoTriggerTypeEnum::from($triggerType),
            'state_id'     => 'stateId',
            'delay_days'   => 'delayDays',
            'label'        => 'label',
        ];
    }

    protected static function getDefaultNotConstructableException(
        string $msg,
        ?\Throwable $previous = null,
    ): ApiResponseDtoNotConstructableException {
        return new PaymentScheduleStepDtoNotConstructableException($msg, previous: $previous);
    }
}
