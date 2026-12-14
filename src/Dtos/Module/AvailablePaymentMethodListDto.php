<?php

namespace OrigamiMp\OrigamiApiSdk\Dtos\Module;

use OrigamiMp\OrigamiApiSdk\Dtos\ApiResponseDto;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\ApiResponseDtoNotConstructableException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\Module\AvailablePaymentMethodListDtoNotConstructableException;

class AvailablePaymentMethodListDto extends ApiResponseDto
{
    /** @var array<int, string> The keys of the payment methods (`PAYIN`, `DEBIT_SCHEDULE_42`…). */
    public array $data;

    protected function getDefaultDataStructureToProperties(): array
    {
        return [
            'data' => 'data',
        ];
    }

    protected static function getDefaultNotConstructableException(
        string $msg,
        ?\Throwable $previous = null,
    ): ApiResponseDtoNotConstructableException {
        return new AvailablePaymentMethodListDtoNotConstructableException($msg, previous: $previous);
    }
}
