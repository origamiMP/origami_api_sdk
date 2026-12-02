<?php

namespace OrigamiMp\OrigamiApiSdk\ParamBags\Data\Module;

use OrigamiMp\OrigamiApiSdk\Contracts\Traits\ParamBags\HasIncludes as HasIncludesContract;
use OrigamiMp\OrigamiApiSdk\Dtos\Module\ModuleDto;
use OrigamiMp\OrigamiApiSdk\ParamBags\RequestParamBag;
use OrigamiMp\OrigamiApiSdk\Traits\ParamBags\HasIncludes;

class CreateModuleRequestParamBag extends RequestParamBag implements HasIncludesContract
{
    use HasIncludes;

    /**
     * The technical name of the module to install (`send_cloud`).
     */
    public string $name;

    public array $configurations;

    protected function getJsonRequestParamsList(): array
    {
        return [
            'name'           => 'name',
            'configurations' => 'configurations',
        ];
    }

    protected function getQueryRequestParamsList(): array
    {
        return $this->getIncludesParamsList();
    }

    protected static function getRequestMainDto(): string
    {
        return ModuleDto::class;
    }
}
