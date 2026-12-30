<?php

namespace OrigamiMp\OrigamiApiSdk\ParamBags\Data\Module;

/**
 * The PrestaShop module has configurations by shop: without `shopId` nor `newPrestashop`, no shop is updated.
 */
class UpdatePrestashopModuleRequestParamBag extends UpdateModuleRequestParamBag
{
    /**
     * The shop whose configurations are replaced (the `shop_id` of one of the module configurations).
     */
    public int $shopId;

    /**
     * True to connect a new shop with the configurations, `shopId` being then ignored.
     */
    public bool $newPrestashop;

    protected function getJsonRequestParamsList(): array
    {
        return [
            ...parent::getJsonRequestParamsList(),
            'shopId'        => 'shop_id',
            'newPrestashop' => 'new_prestashop',
        ];
    }
}
