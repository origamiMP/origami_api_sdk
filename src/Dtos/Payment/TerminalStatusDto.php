<?php

namespace OrigamiMp\OrigamiApiSdk\Dtos\Payment;

use OrigamiMp\OrigamiApiSdk\Dtos\ApiResponseDto;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\ApiResponseDtoNotConstructableException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\Payment\TerminalStatusDtoNotConstructableException;

class TerminalStatusDto extends ApiResponseDto
{
    public string $currency;

    public string $available;

    /** @var string[] */
    public array $readers;

    public bool $wholeOrder;

    public bool $orderHasGuarantee;

    public bool $pending;

    public ?TerminalPaymentDto $lastPayment;

    protected function getDefaultDataStructureToProperties(): array
    {
        return [
            'currency'            => 'currency',
            'available'           => 'available',
            'readers'             => 'readers',
            'whole_order'         => 'wholeOrder',
            'order_has_guarantee' => 'orderHasGuarantee',
            'pending'             => 'pending',
            'last_payment'        => fn (?object $value) => $this->lastPayment = $value === null ? null : new TerminalPaymentDto($value),
        ];
    }

    protected static function getDefaultNotConstructableException(
        string $msg,
        ?\Throwable $previous = null,
    ): ApiResponseDtoNotConstructableException {
        return new TerminalStatusDtoNotConstructableException($msg, previous: $previous);
    }
}
