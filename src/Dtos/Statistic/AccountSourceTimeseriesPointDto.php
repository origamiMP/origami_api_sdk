<?php

namespace OrigamiMp\OrigamiApiSdk\Dtos\Statistic;

use OrigamiMp\OrigamiApiSdk\Dtos\ApiResponseDto;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\ApiResponseDtoNotConstructableException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\Statistic\AccountSourceTimeseriesPointDtoNotConstructableException;

class AccountSourceTimeseriesPointDto extends ApiResponseDto
{
    public int $signups;

    public int $logins;

    protected function getDefaultDataStructureToProperties(): array
    {
        return [
            'signups' => 'signups',
            'logins'  => 'logins',
        ];
    }

    protected static function getDefaultNotConstructableException(
        string $msg,
        ?\Throwable $previous = null,
    ): ApiResponseDtoNotConstructableException {
        return new AccountSourceTimeseriesPointDtoNotConstructableException($msg, previous: $previous);
    }
}
