<?php

namespace Tests\Fixtures;

use OrigamiMp\OrigamiApiSdk\Dtos\ApiResponseDto;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\ApiResponseDtoNotConstructableException;
use OrigamiMp\OrigamiApiSdk\Traits\Dtos\HasAmounts;

/**
 * Minimal Dto with an amount, to test the HasAmounts trait of Dtos: it only reads `amount`, sent as a JSON number.
 */
class AmountsDtoFixture extends ApiResponseDto
{
    use HasAmounts;

    public string $amount;

    protected function getDefaultDataStructureToProperties(): array
    {
        return [
            'amount' => fn (int|float $amount) => $this->amount = $this->formatAmount($amount),
        ];
    }

    protected static function getDefaultNotConstructableException(
        string $msg,
        ?\Throwable $previous = null,
    ): ApiResponseDtoNotConstructableException {
        return new class($msg, previous: $previous) extends ApiResponseDtoNotConstructableException {};
    }
}
