<?php

namespace Tests\Unit\Dtos\Module\SendCloud;

use OrigamiMp\OrigamiApiSdk\Enums\Dtos\Shipping\ShippingTypeDtoDestinationTypeEnum;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\Module\SendCloud\SendCloudCarrierDtoNotConstructableException;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SendCloudCarrierDtoTest extends TestCase
{
    /**
     * Each destination type the API can send should be read.
     */
    #[DataProvider('destinationTypeProvider')]
    public function test_destination_type_case_1(ShippingTypeDtoDestinationTypeEnum $destinationType): void
    {
        $carrier = $this->mockSendCloudCarrierDto(['destination_type' => $destinationType->value]);

        $this->assertSame($destinationType, $carrier->destinationType);
    }

    public static function destinationTypeProvider(): array
    {
        return [
            'customer address' => [ShippingTypeDtoDestinationTypeEnum::CUSTOMER_ADDRESS],
            'pickup point'     => [ShippingTypeDtoDestinationTypeEnum::PICKUP_POINT],
            'locker'           => [ShippingTypeDtoDestinationTypeEnum::LOCKER],
        ];
    }

    /**
     * An unknown destination type should make the carrier not constructable.
     */
    public function test_destination_type_case_2(): void
    {
        $this->assertThatExceptionWasThrown(
            fn () => $this->mockSendCloudCarrierDto(['destination_type' => 'drone']),
            SendCloudCarrierDtoNotConstructableException::class,
        );
    }
}
