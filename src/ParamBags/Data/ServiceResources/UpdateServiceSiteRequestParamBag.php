<?php

namespace OrigamiMp\OrigamiApiSdk\ParamBags\Data\ServiceResources;

use OrigamiMp\OrigamiApiSdk\ParamBags\RequestParamBag;

class UpdateServiceSiteRequestParamBag extends RequestParamBag
{
    public string $name;

    public string $timezone;

    public ?string $phone;

    public ?string $email;

    public bool $isActive;

    public ?int $slotStepMinutes;

    public ServiceSiteAddressParamBag $address;

    /** @var array<int, ServiceSiteOpeningHourParamBag> */
    public array $openingHours;

    /** @var array<int, int> */
    public array $sellerIds;

    /** @var array<string, mixed> */
    public array $additionalInformation;

    protected function getJsonRequestParamsList(): array
    {
        return [
            'name'                  => 'name',
            'timezone'              => 'timezone',
            'phone'                 => 'phone',
            'email'                 => 'email',
            'isActive'              => 'is_active',
            'slotStepMinutes'       => 'slot_step_minutes',
            'address'               => 'address',
            'openingHours'          => 'opening_hours',
            'sellerIds'             => 'seller_ids',
            'additionalInformation' => 'additional_information',
        ];
    }
}
