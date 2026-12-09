<?php

namespace OrigamiMp\OrigamiApiSdk\ParamBags\Data\ServiceResources;

use OrigamiMp\OrigamiApiSdk\ParamBags\RequestParamBag;

class UpdateServiceResourceRequestParamBag extends RequestParamBag
{
    public int $serviceResourceTypeId;

    public string $name;

    public bool $isActive;

    public int $position;

    protected function getJsonRequestParamsList(): array
    {
        return [
            'serviceResourceTypeId' => 'service_resource_type_id',
            'name'                  => 'name',
            'isActive'              => 'is_active',
            'position'              => 'position',
        ];
    }
}
