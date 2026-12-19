<?php

namespace Tests\Unit\Enums\Error;

use OrigamiMp\OrigamiApiSdk\Enums\Error\OrigamiApiErrorCodeEnum;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class OrigamiApiErrorCodeEnumTest extends TestCase
{
    /**
     * Each known Origami API error code should expose the exact code returned by the API and resolve back from it.
     */
    #[DataProvider('errorCodeProvider')]
    public function test_values_case_1(OrigamiApiErrorCodeEnum $errorCode, string $expectedCode): void
    {
        $this->assertSame($expectedCode, $errorCode->value);
        $this->assertSame($errorCode, OrigamiApiErrorCodeEnum::tryFrom($expectedCode));
    }

    public static function errorCodeProvider(): array
    {
        return [
            'unauthorized'                    => [OrigamiApiErrorCodeEnum::UNAUTHORIZED, '030101'],
            'service customer already booked' => [OrigamiApiErrorCodeEnum::SERVICE_CUSTOMER_ALREADY_BOOKED, '130042'],
            'review not pending'              => [OrigamiApiErrorCodeEnum::REVIEW_NOT_PENDING, '130105'],
            'resource taken'                  => [OrigamiApiErrorCodeEnum::RESOURCE_TAKEN, '130108'],
            'seller already present'          => [OrigamiApiErrorCodeEnum::SELLER_ALREADY_PRESENT, '130109'],
            'resource booked'                 => [OrigamiApiErrorCodeEnum::RESOURCE_BOOKED, '130110'],
            'bookings cannot follow'          => [OrigamiApiErrorCodeEnum::BOOKINGS_CANNOT_FOLLOW, '130111'],
            'form in use'                     => [OrigamiApiErrorCodeEnum::FORM_IN_USE, '140003'],
            'form definition invalid'         => [OrigamiApiErrorCodeEnum::FORM_DEFINITION_INVALID, '140011'],
        ];
    }
}
