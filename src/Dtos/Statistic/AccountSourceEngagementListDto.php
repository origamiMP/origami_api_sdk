<?php

namespace OrigamiMp\OrigamiApiSdk\Dtos\Statistic;

use Illuminate\Support\Collection;
use OrigamiMp\OrigamiApiSdk\Dtos\ApiResponseDto;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\ApiResponseDtoNotConstructableException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\Statistic\AccountSourceEngagementListDtoNotConstructableException;

class AccountSourceEngagementListDto extends ApiResponseDto
{
    /** @var Collection<int, AccountSourceEngagementDto> */
    public Collection $data;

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
        return new AccountSourceEngagementListDtoNotConstructableException($msg, previous: $previous);
    }

    protected function initData(array $data): void
    {
        $this->data = collect($data)->map(fn ($engagement) => new AccountSourceEngagementDto($engagement));
    }
}
