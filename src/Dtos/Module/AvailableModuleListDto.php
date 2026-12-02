<?php

namespace OrigamiMp\OrigamiApiSdk\Dtos\Module;

use Illuminate\Support\Collection;
use OrigamiMp\OrigamiApiSdk\Dtos\ApiResponseDto;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\ApiResponseDtoNotConstructableException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\Module\AvailableModuleListDtoNotConstructableException;
use OrigamiMp\OrigamiApiSdk\Traits\Dtos\HasIncludes;

class AvailableModuleListDto extends ApiResponseDto
{
    use HasIncludes;

    /** @var Collection<int, AvailableModuleDto> */
    public Collection $data;

    public static function getAvailableIncludes(): array
    {
        return AvailableModuleDto::getAvailableIncludes();
    }

    protected function getDefaultDataStructureToProperties(): array
    {
        return [
            'data' => fn ($data) => $this->initData($data),
        ];
    }

    protected static function getDefaultNotConstructableException(
        string $msg,
        ?\Throwable $previous = null,
    ): ApiResponseDtoNotConstructableException {
        return new AvailableModuleListDtoNotConstructableException($msg, previous: $previous);
    }

    protected function initData(array $data): void
    {
        $this->data = collect($data)->map(fn ($module) => new AvailableModuleDto($module));
    }
}
