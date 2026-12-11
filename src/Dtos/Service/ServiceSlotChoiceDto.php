<?php

namespace OrigamiMp\OrigamiApiSdk\Dtos\Service;

use OrigamiMp\OrigamiApiSdk\Dtos\ApiResponseDto;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\ApiResponseDtoNotConstructableException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\Service\ServiceSlotChoiceDtoNotConstructableException;

class ServiceSlotChoiceDto extends ApiResponseDto
{
    public int $id;

    public string $startsAt;

    protected function getDefaultDataStructureToProperties(): array
    {
        return [
            'id'        => 'id',
            'starts_at' => 'startsAt',
        ];
    }

    protected static function getDefaultNotConstructableException(
        string $msg,
        ?\Throwable $previous = null,
    ): ApiResponseDtoNotConstructableException {
        return new ServiceSlotChoiceDtoNotConstructableException($msg, previous: $previous);
    }
}
