<?php

namespace OrigamiMp\OrigamiApiSdk\Dtos\ServiceResources;

use OrigamiMp\OrigamiApiSdk\Dtos\ApiResponseDto;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\ApiResponseDtoNotConstructableException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\ServiceResources\ServiceResourceTypeDtoNotConstructableException;

class ServiceResourceTypeDto extends ApiResponseDto
{
    public int $id;

    public string $name;

    protected function getDefaultDataStructureToProperties(): array
    {
        return [
            'id'   => 'id',
            'name' => 'name',
        ];
    }

    protected static function getDefaultNotConstructableException(
        string $msg,
        ?\Throwable $previous = null,
    ): ApiResponseDtoNotConstructableException {
        return new ServiceResourceTypeDtoNotConstructableException($msg, previous: $previous);
    }
}
