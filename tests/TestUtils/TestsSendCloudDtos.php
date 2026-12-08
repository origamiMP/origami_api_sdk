<?php

namespace Tests\TestUtils;

use OrigamiMp\OrigamiApiSdk\Dtos\Module\SendCloud\SendCloudCarrierDto;
use OrigamiMp\OrigamiApiSdk\Enums\Dtos\Shipping\ShippingTypeDtoDestinationTypeEnum;
use OrigamiMp\OrigamiApiSdk\Helpers\Support\Obj;
use Tests\TestCase;

trait TestsSendCloudDtos
{
    /**
     * A carrier not installed: `is_installed` and `shipping_type_id` are only sent for an installed carrier, add them
     * by override.
     */
    protected function mockSendCloudCarrierApiData(array $override = []): array
    {
        $baseData = [
            'id'               => TestCase::unique(),
            'name'             => 'Colissimo',
            'code'             => 'colissimo',
            'logo'             => 'https://example.com/img/colissimo.png',
            'delay'            => '48h',
            'description'      => 'colissimo',
            'destination_type' => ShippingTypeDtoDestinationTypeEnum::CUSTOMER_ADDRESS->value,
        ];

        return [...$baseData, ...$override];
    }

    protected function mockSendCloudCarrierDto(array $override = []): SendCloudCarrierDto
    {
        return new SendCloudCarrierDto(Obj::fromArray($this->mockSendCloudCarrierApiData($override)));
    }
}
