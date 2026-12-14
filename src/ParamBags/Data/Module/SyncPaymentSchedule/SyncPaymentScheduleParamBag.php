<?php

namespace OrigamiMp\OrigamiApiSdk\ParamBags\Data\Module\SyncPaymentSchedule;

use OrigamiMp\OrigamiApiSdk\ParamBags\ParamBag;

/**
 * One schedule of the list sent: sent with its id, the schedule is updated, keeping its payment method and its
 * eligibility rules; sent without id, it is created.
 */
class SyncPaymentScheduleParamBag extends ParamBag
{
    public int $id;

    /** @var array<int, SyncPaymentScheduleTranslationParamBag> */
    public array $translations;

    public bool $isActive;

    /** @var array<int, SyncPaymentScheduleStepParamBag> */
    public array $steps;

    protected function getPropertiesToApiKeys(): array
    {
        return [
            'id'           => 'id',
            'translations' => 'translations',
            'isActive'     => 'is_active',
            'steps'        => 'steps',
        ];
    }
}
