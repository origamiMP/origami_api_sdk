<?php

namespace OrigamiMp\OrigamiApiSdk\ParamBags\Data\Service;

use OrigamiMp\OrigamiApiSdk\ParamBags\RequestParamBag;

class GetBookableSlotsRequestParamBag extends RequestParamBag
{
    public string $day;

    /** @var int[] */
    public array $planningIds;

    protected function getQueryRequestParamsList(): array
    {
        return ['day' => 'day', 'planningIds' => 'planning_ids'];
    }
}
