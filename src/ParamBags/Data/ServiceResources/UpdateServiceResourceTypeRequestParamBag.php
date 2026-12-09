<?php

namespace OrigamiMp\OrigamiApiSdk\ParamBags\Data\ServiceResources;

use OrigamiMp\OrigamiApiSdk\ParamBags\RequestParamBag;

class UpdateServiceResourceTypeRequestParamBag extends RequestParamBag
{
    public string $name;

    protected function getJsonRequestParamsList(): array
    {
        return [
            'name' => 'name',
        ];
    }
}
