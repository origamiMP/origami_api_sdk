<?php

namespace OrigamiMp\OrigamiApiSdk\Dtos\ServiceResources;

use Illuminate\Support\LazyCollection;
use OrigamiMp\OrigamiApiSdk\Dtos\ApiResponseDto;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\ApiResponseDtoNotConstructableException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\ServiceResources\ServiceSiteBoardLazyListDtoNotConstructableException;

/**
 * The boards of several places, each read when it is its turn: only the board being read is kept in memory.
 */
class ServiceSiteBoardLazyListDto extends ApiResponseDto
{
    /** @var LazyCollection<int, ServiceSiteBoardLazyDto> Each board is dropped from the response once read: read it once. */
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
        // Static, and holding the response rather than this DTO, to drop each board from it once handed over.
        $apiResponse = $this->apiResponse;

        $this->data = LazyCollection::make(static function () use ($apiResponse) {
            foreach (array_keys($apiResponse->data) as $key) {
                $board = $apiResponse->data[$key];
                unset($apiResponse->data[$key]);

                yield new ServiceSiteBoardLazyDto($board);
            }
        });
    }
}
