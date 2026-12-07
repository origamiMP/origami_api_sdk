<?php

namespace OrigamiMp\OrigamiApiSdk\ParamBags\Data\Module;

use OrigamiMp\OrigamiApiSdk\Contracts\Traits\ParamBags\HasIncludes as HasIncludesContract;
use OrigamiMp\OrigamiApiSdk\Dtos\Module\AvailableModuleListDto;
use OrigamiMp\OrigamiApiSdk\ParamBags\RequestParamBag;
use OrigamiMp\OrigamiApiSdk\Traits\ParamBags\HasIncludes;

class GetAvailableModuleRequestParamBag extends RequestParamBag implements HasIncludesContract
{
    use HasIncludes;

    public string $type;

    /**
     * Part of the technical name of the module (`send_cloud`), not of its display name.
     */
    public string $searchQuery;

    protected function getQueryRequestParamsList(): array
    {
        return [
            'type'        => 'type',
            'searchQuery' => 'searchQuery',
            ...$this->getIncludesParamsList(),
        ];
    }

    protected static function getRequestMainDto(): string
    {
        return AvailableModuleListDto::class;
    }
}
