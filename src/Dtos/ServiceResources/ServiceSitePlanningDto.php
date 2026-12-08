<?php

namespace OrigamiMp\OrigamiApiSdk\Dtos\ServiceResources;

use OrigamiMp\OrigamiApiSdk\Dtos\ApiResponseDto;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\ApiResponseDtoNotConstructableException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\ServiceResources\ServiceSitePlanningDtoNotConstructableException;

/**
 * A planning attached to a place: the type of resource each of its bookings takes, and the breaks around them.
 */
class ServiceSitePlanningDto extends ApiResponseDto
{
    public int $id;

    // The first type it books, for the readers of a single one; null while it books none.
    public ?int $serviceResourceTypeId;

    public ?string $resourceType;

    /** @var array<int, int> */
    public array $serviceResourceTypeIds;

    /** @var array<int, string> */
    public array $resourceTypes;

    public int $bufferBeforeMinutes;

    public int $bufferAfterMinutes;

    protected function getDefaultDataStructureToProperties(): array
    {
        return [
            'id'                        => 'id',
            'service_resource_type_id'  => 'serviceResourceTypeId',
            'resource_type'             => 'resourceType',
            'service_resource_type_ids' => 'serviceResourceTypeIds',
            'resource_types'            => 'resourceTypes',
            'buffer_before_minutes'     => 'bufferBeforeMinutes',
            'buffer_after_minutes'      => 'bufferAfterMinutes',
        ];
    }

    protected static function getDefaultNotConstructableException(
        string $msg,
        ?\Throwable $previous = null,
    ): ApiResponseDtoNotConstructableException {
        return new ServiceSitePlanningDtoNotConstructableException($msg, previous: $previous);
    }
}
