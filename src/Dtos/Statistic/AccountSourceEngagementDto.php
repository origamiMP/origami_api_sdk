<?php

namespace OrigamiMp\OrigamiApiSdk\Dtos\Statistic;

use OrigamiMp\OrigamiApiSdk\Dtos\ApiResponseDto;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\ApiResponseDtoNotConstructableException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\Statistic\AccountSourceEngagementDtoNotConstructableException;
use OrigamiMp\OrigamiApiSdk\Traits\Dtos\HasAmounts;

/**
 * The users of a source, and the orders of the period of those who bought.
 */
class AccountSourceEngagementDto extends ApiResponseDto
{
    use HasAmounts;

    public string $source;

    /** The number of user accounts of the source today, whatever the period. */
    public int $users;

    public int $buyers;

    public float $conversionPct;

    public int $orders;

    public string $revenue;

    public string $avgBasket;

    protected function getDefaultDataStructureToProperties(): array
    {
        return [
            'source'         => 'source',
            'users'          => 'users',
            'buyers'         => 'buyers',
            'conversion_pct' => 'conversionPct',
            'orders'         => 'orders',
            'revenue'        => fn (int|float $revenue) => $this->revenue = $this->formatAmount($revenue),
            'avg_basket'     => fn (int|float $avgBasket) => $this->avgBasket = $this->formatAmount($avgBasket),
        ];
    }

    protected static function getDefaultNotConstructableException(
        string $msg,
        ?\Throwable $previous = null,
    ): ApiResponseDtoNotConstructableException {
        return new AccountSourceEngagementDtoNotConstructableException($msg, previous: $previous);
    }
}
