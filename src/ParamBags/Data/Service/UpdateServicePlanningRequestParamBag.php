<?php

namespace OrigamiMp\OrigamiApiSdk\ParamBags\Data\Service;

use OrigamiMp\OrigamiApiSdk\ParamBags\RequestParamBag;

class UpdateServicePlanningRequestParamBag extends RequestParamBag
{
    public ?int $slotDurationMinutes;

    protected function getJsonRequestParamsList(): array
    {
        return [
            'slotDurationMinutes' => 'slot_duration_minutes',
        ];
    }
}
