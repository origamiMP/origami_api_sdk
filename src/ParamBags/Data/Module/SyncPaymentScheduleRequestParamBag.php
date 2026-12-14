<?php

namespace OrigamiMp\OrigamiApiSdk\ParamBags\Data\Module;

use OrigamiMp\OrigamiApiSdk\Contracts\Traits\ParamBags\HasIncludes as HasIncludesContract;
use OrigamiMp\OrigamiApiSdk\Dtos\Module\PaymentScheduleListDto;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\Module\SyncPaymentSchedule\SyncPaymentScheduleParamBag;
use OrigamiMp\OrigamiApiSdk\ParamBags\RequestParamBag;
use OrigamiMp\OrigamiApiSdk\Traits\ParamBags\HasIncludes;

class SyncPaymentScheduleRequestParamBag extends RequestParamBag implements HasIncludesContract
{
    use HasIncludes;

    /** @var array<int, SyncPaymentScheduleParamBag> */
    public array $schedules;

    protected function getJsonRequestParamsList(): array
    {
        return [
            'schedules' => 'schedules',
        ];
    }

    protected function getQueryRequestParamsList(): array
    {
        return $this->getIncludesParamsList();
    }

    protected static function getRequestMainDto(): string
    {
        return PaymentScheduleListDto::class;
    }
}
