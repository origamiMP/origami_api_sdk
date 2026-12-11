<?php

namespace OrigamiMp\OrigamiApiSdk\ParamBags\Data\Service;

use OrigamiMp\OrigamiApiSdk\ParamBags\RequestParamBag;

class GetRescheduleSlotsRequestParamBag extends RequestParamBag
{
    public string $day;

    protected function getQueryRequestParamsList(): array
    {
        return ['day' => 'day'];
    }
}
