<?php

namespace OrigamiMp\OrigamiApiSdk\ParamBags\Data\Module;

use OrigamiMp\OrigamiApiSdk\ParamBags\RequestParamBag;

class DeleteSendCloudCarrierRequestParamBag extends RequestParamBag
{
    /** The `id` of the carrier (`SendCloudCarrierDto::$id`). */
    public int $carrierId;

    /** The shipping type of the installed carrier (`SendCloudCarrierDto::$shippingTypeId`). */
    public int $shippingTypeId;

    protected function getJsonRequestParamsList(): array
    {
        return [
            'carrierId'      => 'carrier_id',
            'shippingTypeId' => 'shipping_type_id',
        ];
    }
}
