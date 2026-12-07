<?php

namespace OrigamiMp\OrigamiApiSdk\ParamBags\Data\Module;

use OrigamiMp\OrigamiApiSdk\Enums\Dtos\Shipping\ShippingTypeDtoDestinationTypeEnum;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\Module\CreateSendCloudCarrier\CreateSendCloudCarrierTranslationParamBag;
use OrigamiMp\OrigamiApiSdk\ParamBags\RequestParamBag;

class CreateSendCloudCarrierRequestParamBag extends RequestParamBag
{
    /** The `id` of the carrier (`SendCloudCarrierDto::$id`). */
    public int $carrierId;

    /** The id of the SendCloud module. */
    public int $moduleId;

    public ShippingTypeDtoDestinationTypeEnum $destinationType;

    /** @var array<int, CreateSendCloudCarrierTranslationParamBag> */
    public array $translations;

    protected function getJsonRequestParamsList(): array
    {
        return [
            'carrierId'       => 'carrier_id',
            'moduleId'        => 'module_id',
            'destinationType' => 'destination_type',
            'translations'    => 'translations',
        ];
    }
}
