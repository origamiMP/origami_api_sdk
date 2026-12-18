<?php

namespace OrigamiMp\OrigamiApiSdk\Dtos\ServiceResources;

use Illuminate\Support\LazyCollection;
use OrigamiMp\OrigamiApiSdk\Dtos\ApiResponseDto;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\ApiResponseDtoNotConstructableException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\ServiceResources\ServiceSiteBoardLazyListDtoNotConstructableException;

/**
 * The boards of several places, each built when it is read.
 */
class ServiceSiteBoardLazyListDto extends ApiResponseDto
{
    /** @var LazyCollection<int, ServiceSiteBoardLazyDto> */
    public LazyCollection $data;

    protected function getDefaultDataStructureToProperties(): array
    {
        return [
            'data' => fn (array $data) => $this->initData($data),
        ];
    }

    protected static function getDefaultNotConstructableException(
        string $msg,
        ?\Throwable $previous = null,
    ): ApiResponseDtoNotConstructableException {
        return new ServiceSiteBoardLazyListDtoNotConstructableException($msg, previous: $previous);
    }

    protected function initData(array $data): void
    {
        $this->data = LazyCollection::make($data)->map(static fn (object $board) => new ServiceSiteBoardLazyDto($board));
    }
}
