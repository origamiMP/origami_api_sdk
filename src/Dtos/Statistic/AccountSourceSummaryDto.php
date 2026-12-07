<?php

namespace OrigamiMp\OrigamiApiSdk\Dtos\Statistic;

use Carbon\Carbon;
use OrigamiMp\OrigamiApiSdk\Dtos\ApiResponseDto;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\ApiResponseDtoNotConstructableException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\Statistic\AccountSourceSummaryDtoNotConstructableException;

/**
 * The signups and logins of the period, for every source or the requested one.
 */
class AccountSourceSummaryDto extends ApiResponseDto
{
    public Carbon $rangeFrom;

    public Carbon $rangeTo;

    public int $signupsTotal;

    public int $signupsSso;

    public float $signupsSsoSharePct;

    public int $loginsTotal;

    public int $loginsSso;

    public float $loginsSsoSharePct;

    /** The number of user accounts of the source today, whatever the period. */
    public int $usersTotal;

    protected function getDefaultDataStructureToProperties(): array
    {
        return [
            'range.from'            => fn (string $from) => $this->rangeFrom = Carbon::parse($from),
            'range.to'              => fn (string $to) => $this->rangeTo = Carbon::parse($to),
            'signups_total'         => 'signupsTotal',
            'signups_sso'           => 'signupsSso',
            'signups_sso_share_pct' => 'signupsSsoSharePct',
            'logins_total'          => 'loginsTotal',
            'logins_sso'            => 'loginsSso',
            'logins_sso_share_pct'  => 'loginsSsoSharePct',
            'users_total'           => 'usersTotal',
        ];
    }

    protected static function getDefaultNotConstructableException(
        string $msg,
        ?\Throwable $previous = null,
    ): ApiResponseDtoNotConstructableException {
        return new AccountSourceSummaryDtoNotConstructableException($msg, previous: $previous);
    }
}
