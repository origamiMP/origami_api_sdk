<?php

namespace OrigamiMp\OrigamiApiSdk\ParamBags\Data\ServiceResources;

use OrigamiMp\OrigamiApiSdk\Contracts\Traits\ParamBags\HasPagination as HasPaginationContract;
use OrigamiMp\OrigamiApiSdk\ParamBags\RequestParamBag;
use OrigamiMp\OrigamiApiSdk\Traits\ParamBags\HasPagination;

class ListServiceResourceTypeRequestParamBag extends RequestParamBag implements HasPaginationContract
{
    use HasPagination;

    protected function getQueryRequestParamsList(): array
    {
        return [
            ...$this->getPaginationParamsList(),
        ];
    }
}
