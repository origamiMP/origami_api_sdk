<?php

namespace OrigamiMp\OrigamiApiSdk\Dtos\Module\SendCloud;

use OrigamiMp\OrigamiApiSdk\Dtos\ApiResponseDto;
use OrigamiMp\OrigamiApiSdk\Enums\Dtos\Shipping\ShippingTypeDtoDestinationTypeEnum;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\ApiResponseDtoNotConstructableException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\Module\SendCloud\SendCloudCarrierDtoNotConstructableException;

/**
 * A carrier the SendCloud module can offer, installed as a shipping type or not.
 */
class SendCloudCarrierDto extends ApiResponseDto
{
    public int $id;

    public string $name;

    public string $code;

    /** The URL of the logo of the carrier. */
    public string $logo;

    public string $delay;

    public string $description;

    public ShippingTypeDtoDestinationTypeEnum $destinationType;

    public bool $isInstalled = false;

    /** The shipping type of the carrier, when it is installed. */
    public ?int $shippingTypeId = null;

    protected function getDefaultDataStructureToProperties(): array
    {
        return [
            'id'               => 'id',
            'name'             => 'name',
            'code'             => 'code',
            'logo'             => 'logo',
            'delay'            => 'delay',
            'description'      => 'description',
            'destination_type' => fn ($destinationType) => $this->destinationType = ShippingTypeDtoDestinationTypeEnum::from($destinationType),
            'is_installed'     => 'isInstalled',
            'shipping_type_id' => 'shippingTypeId',
        ];
    }

    protected function getOptionalKeys(): array
    {
        return [
            'is_installed',
            'shipping_type_id',
        ];
    }

    protected static function getDefaultNotConstructableException(
        string $msg,
        ?\Throwable $previous = null,
    ): ApiResponseDtoNotConstructableException {
        return new SendCloudCarrierDtoNotConstructableException($msg, previous: $previous);
    }
}
