<?php

namespace OrigamiMp\OrigamiApiSdk\Repositories\Api\Data\Module;

use OrigamiMp\OrigamiApiSdk\Dtos\Module\Prestashop\PrestashopOrderStateListDto;
use OrigamiMp\OrigamiApiSdk\Dtos\Module\Prestashop\PrestashopShippingZoneListDto;
use OrigamiMp\OrigamiApiSdk\Dtos\Module\Prestashop\PrestashopTaxListDto;
use OrigamiMp\OrigamiApiSdk\Exceptions\Api\OrigamiApiForbiddenException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Api\OrigamiApiUnknownException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Api\OrigamiApiUnprocessableEntityException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Client\HttpClientException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\Module\Prestashop\PrestashopOrderStateListDtoNotConstructableException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\Module\Prestashop\PrestashopShippingZoneListDtoNotConstructableException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\Module\Prestashop\PrestashopTaxListDtoNotConstructableException;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\Module\GetPrestashopOrderStatesRequestParamBag;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\Module\GetPrestashopShippingZonesRequestParamBag;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\Module\GetPrestashopTaxesRequestParamBag;
use OrigamiMp\OrigamiApiSdk\Repositories\Api\Data\OrigamiDataApiRepository;

/**
 * Data of a PrestaShop shop connected to the PrestaShop module, identified by its shop id (the `shop_id`
 * of one of the module configurations). When the shop cannot be reached, or answers an error, the API answers a 422.
 * Reserved to operators.
 */
class OrigamiPrestashopDataApiRepository extends OrigamiDataApiRepository
{
    /**
     * The order states of the shop, named in its default language.
     *
     * @throws HttpClientException
     * @throws OrigamiApiUnknownException
     * @throws PrestashopOrderStateListDtoNotConstructableException
     * @throws OrigamiApiForbiddenException
     * @throws OrigamiApiUnprocessableEntityException
     */
    public function getOrderStates(GetPrestashopOrderStatesRequestParamBag $paramBag): PrestashopOrderStateListDto
    {
        $response = $this->restClient->get('modules/prestashop/order_states', $paramBag);
        $responseContent = $this->decodeResponse($response);

        return new PrestashopOrderStateListDto($responseContent);
    }

    /**
     * The shipping zones of the shop, active or not.
     *
     * @throws HttpClientException
     * @throws OrigamiApiUnknownException
     * @throws PrestashopShippingZoneListDtoNotConstructableException
     * @throws OrigamiApiForbiddenException
     * @throws OrigamiApiUnprocessableEntityException
     */
    public function getShippingZones(GetPrestashopShippingZonesRequestParamBag $paramBag): PrestashopShippingZoneListDto
    {
        $response = $this->restClient->get('modules/prestashop/shipping_zones', $paramBag);
        $responseContent = $this->decodeResponse($response);

        return new PrestashopShippingZoneListDto($responseContent);
    }

    /**
     * The active tax rules groups of the shop (not its taxes):
     * the `prestashopId` of each returned `PrestashopTaxDto` is an id of a tax rules group.
     *
     * @throws HttpClientException
     * @throws OrigamiApiUnknownException
     * @throws PrestashopTaxListDtoNotConstructableException
     * @throws OrigamiApiForbiddenException
     * @throws OrigamiApiUnprocessableEntityException
     */
    public function getTaxes(GetPrestashopTaxesRequestParamBag $paramBag): PrestashopTaxListDto
    {
        $response = $this->restClient->get('modules/prestashop/taxes', $paramBag);
        $responseContent = $this->decodeResponse($response);

        return new PrestashopTaxListDto($responseContent);
    }
}
