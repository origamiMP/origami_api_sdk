<?php

namespace OrigamiMp\OrigamiApiSdk\ParamBags\Data\Module\CreateSendCloudCarrier;

use OrigamiMp\OrigamiApiSdk\ParamBags\ParamBag;

class CreateSendCloudCarrierTranslationParamBag extends ParamBag
{
    public int $languageId;

    public string $name;

    public string $delay;

    protected function getPropertiesToApiKeys(): array
    {
        return [
            'languageId' => 'language_id',
            'name'       => 'name',
            'delay'      => 'delay',
        ];
    }
}
