<?php

namespace OrigamiMp\OrigamiApiSdk\ParamBags\Data\Module\SyncPaymentSchedule;

use OrigamiMp\OrigamiApiSdk\ParamBags\ParamBag;

class SyncPaymentScheduleTranslationParamBag extends ParamBag
{
    public int $languageId;

    public string $name;

    protected function getPropertiesToApiKeys(): array
    {
        return [
            'languageId' => 'language_id',
            'name'       => 'name',
        ];
    }
}
