<?php

namespace Tests\Unit\Repositories\Api\Data\Module;

use OrigamiMp\OrigamiApiSdk\Dtos\Module\SendCloud\SendCloudCarrierDto;
use OrigamiMp\OrigamiApiSdk\Dtos\Module\SendCloud\SendCloudCarrierListDto;
use OrigamiMp\OrigamiApiSdk\Enums\Dtos\Shipping\ShippingTypeDtoDestinationTypeEnum;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\Module\CreateSendCloudCarrier\CreateSendCloudCarrierTranslationParamBag;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\Module\CreateSendCloudCarrierRequestParamBag;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\Module\DeleteSendCloudCarrierRequestParamBag;
use OrigamiMp\OrigamiApiSdk\Repositories\Api\Data\Module\OrigamiSendCloudCarrierDataApiRepository;
use Tests\TestCase;

class OrigamiSendCloudCarrierDataApiRepositoryTest extends TestCase
{
    /**
     * `GET modules/send_cloud/carriers` answers a map of carrier services keyed by an identifier that is not always
     * their SendCloud code: each one should be read under its identifier, installed or not.
     */
    public function test_list_case_1(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse([
            'bpost' => $this->mockSendCloudCarrierApiData([
                'id'               => 1,
                'code'             => 'bpost',
                'destination_type' => ShippingTypeDtoDestinationTypeEnum::PICKUP_POINT->value,
                'is_installed'     => true,
                'shipping_type_id' => 42,
            ]),
            'postnl_pickup' => $this->mockSendCloudCarrierApiData(['id' => 14, 'code' => 'postnl']),
        ]));

        $carriers = (new OrigamiSendCloudCarrierDataApiRepository($restClient))->list();

        $this->assertLastApiRequestWas('GET', 'modules/send_cloud/carriers');
        $this->assertLastApiRequestQueryWas([]);
        $this->assertInstanceOf(SendCloudCarrierListDto::class, $carriers);
        $this->assertContainsOnlyInstancesOf(SendCloudCarrierDto::class, $carriers->data);
        $this->assertSame(['bpost', 'postnl_pickup'], $carriers->data->keys()->all());
        $this->assertSame([1, 14], $carriers->data->pluck('id')->values()->all());
        $this->assertSame(['bpost', 'postnl'], $carriers->data->pluck('code')->values()->all());
        $this->assertSame(
            [ShippingTypeDtoDestinationTypeEnum::PICKUP_POINT, ShippingTypeDtoDestinationTypeEnum::CUSTOMER_ADDRESS],
            $carriers->data->pluck('destinationType')->values()->all(),
        );
        $this->assertSame([true, false], $carriers->data->pluck('isInstalled')->values()->all());
        $this->assertSame([42, null], $carriers->data->pluck('shippingTypeId')->values()->all());
    }

    /**
     * `POST modules/send_cloud/carriers` should send the carrier, its module, its destination type and its translations.
     */
    public function test_create_case_1(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->emptyResponse());
        $translation = new CreateSendCloudCarrierTranslationParamBag;
        $translation->languageId = 1;
        $translation->name = 'COLISSIMO';
        $translation->delay = '48h';
        $paramBag = new CreateSendCloudCarrierRequestParamBag;
        $paramBag->carrierId = 3;
        $paramBag->moduleId = 42;
        $paramBag->destinationType = ShippingTypeDtoDestinationTypeEnum::CUSTOMER_ADDRESS;
        $paramBag->translations = [$translation];

        (new OrigamiSendCloudCarrierDataApiRepository($restClient))->create($paramBag);

        $this->assertLastApiRequestWas('POST', 'modules/send_cloud/carriers');
        $this->assertLastApiRequestJsonWas([
            'carrier_id'       => 3,
            'module_id'        => 42,
            'destination_type' => 'customer_address',
            'translations'     => [['language_id' => 1, 'name' => 'COLISSIMO', 'delay' => '48h']],
        ]);
    }

    /**
     * `DELETE modules/send_cloud/carriers` should send the carrier and its shipping type in the body.
     */
    public function test_delete_case_1(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->emptyResponse());
        $paramBag = new DeleteSendCloudCarrierRequestParamBag;
        $paramBag->carrierId = 3;
        $paramBag->shippingTypeId = 42;

        (new OrigamiSendCloudCarrierDataApiRepository($restClient))->delete($paramBag);

        $this->assertLastApiRequestWas('DELETE', 'modules/send_cloud/carriers');
        $this->assertLastApiRequestJsonWas(['carrier_id' => 3, 'shipping_type_id' => 42]);
    }
}
