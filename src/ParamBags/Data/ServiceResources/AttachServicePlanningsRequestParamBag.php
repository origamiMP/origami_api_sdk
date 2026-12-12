<?php

namespace OrigamiMp\OrigamiApiSdk\ParamBags\Data\ServiceResources;

class AttachServicePlanningsRequestParamBag extends UpdateServicePlanningSiteRequestParamBag
{
    /** @var int[] */
    public array $servicePlanningIds;

    protected function getJsonRequestParamsList(): array
    {
        return parent::getJsonRequestParamsList() + ['servicePlanningIds' => 'service_planning_ids'];
    }
}
