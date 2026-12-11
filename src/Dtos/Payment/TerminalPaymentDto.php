<?php

namespace OrigamiMp\OrigamiApiSdk\Dtos\Payment;

use OrigamiMp\OrigamiApiSdk\Dtos\ApiResponseDto;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\ApiResponseDtoNotConstructableException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\Payment\TerminalPaymentDtoNotConstructableException;

class TerminalPaymentDto extends ApiResponseDto
{
    public int $id;

    public string $state;

    public string $amount;

    public string $reader;

    public bool $canCancel;

    protected function getDefaultDataStructureToProperties(): array
    {
        return [
            'id'         => 'id',
            'state'      => 'state',
            'amount'     => 'amount',
            'reader'     => 'reader',
            'can_cancel' => 'canCancel',
        ];
    }

    protected static function getDefaultNotConstructableException(
        string $msg,
        ?\Throwable $previous = null,
    ): ApiResponseDtoNotConstructableException {
        return new TerminalPaymentDtoNotConstructableException($msg, previous: $previous);
    }
}
