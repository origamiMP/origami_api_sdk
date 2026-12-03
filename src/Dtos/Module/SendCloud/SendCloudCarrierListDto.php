<?php

namespace OrigamiMp\OrigamiApiSdk\Dtos\Module\SendCloud;

use Illuminate\Support\Collection;
use OrigamiMp\OrigamiApiSdk\Dtos\ApiResponseDto;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\ApiResponseDtoNotConstructableException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\Module\SendCloud\SendCloudCarrierListDtoNotConstructableException;

class SendCloudCarrierListDto extends ApiResponseDto
{
    /**
     * Keyed by a unique name of the carrier service (`postnl_pickup`, `mondial_relay_locker`). Find a service by this
     * key or by its `id`, never by its `code` (the services of a same carrier share the same code).
     *
     * @var Collection<string, SendCloudCarrierDto>
     */
    public Collection $data;

    /**
     * The API answers a map of the carrier services, without `data` key.
     */
    public function __construct(object $apiResponse)
    {
        parent::__construct((object) ['data' => (array) $apiResponse]);
    }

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
        return new SendCloudCarrierListDtoNotConstructableException($msg, previous: $previous);
    }

    protected function initData(array $data): void
    {
        $this->data = collect($data)->map(fn ($carrier) => new SendCloudCarrierDto($carrier));
    }
}
