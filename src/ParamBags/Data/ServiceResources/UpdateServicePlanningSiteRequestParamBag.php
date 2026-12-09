<?php

namespace OrigamiMp\OrigamiApiSdk\ParamBags\Data\ServiceResources;

use OrigamiMp\OrigamiApiSdk\ParamBags\RequestParamBag;

class UpdateServicePlanningSiteRequestParamBag extends RequestParamBag
{
    public int $serviceSiteId;

    /** @var array<int, int> the planning books a resource of any of them */
    public array $serviceResourceTypeIds;

    public int $bufferBeforeMinutes;

    public int $bufferAfterMinutes;

    protected function getJsonRequestParamsList(): array
    {
        return [
            'serviceSiteId'          => 'service_site_id',
            'serviceResourceTypeIds' => 'service_resource_type_ids',
            'bufferBeforeMinutes'    => 'buffer_before_minutes',
            'bufferAfterMinutes'     => 'buffer_after_minutes',
        ];
    }
}
