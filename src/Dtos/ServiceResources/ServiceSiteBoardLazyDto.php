<?php

namespace OrigamiMp\OrigamiApiSdk\Dtos\ServiceResources;

use Illuminate\Support\Collection;
use Illuminate\Support\LazyCollection;
use OrigamiMp\OrigamiApiSdk\Dtos\ApiResponseDto;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\ApiResponseDtoNotConstructableException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\ServiceResources\ServiceSiteBoardLazyDtoNotConstructableException;

/**
 * The board of a place read slot by slot: a place with thousands of slots over a period holds one slot DTO at a time
 * instead of all of them, which `ServiceSiteBoardDto` builds at once.
 */
class ServiceSiteBoardLazyDto extends ApiResponseDto
{
    public ServiceSiteBoardSiteDto $site;

    /** @var Collection<int, ServiceSiteBoardResourceDto> */
    public Collection $resources;

    /**
     * Each iteration builds the slot DTOs again, so a slot the API sends wrongly throws its
     * `ServiceSiteBoardSlotDtoNotConstructableException` when it is read, not when this DTO is built.
     *
     * @var LazyCollection<int, ServiceSiteBoardSlotDto>
     */
    public LazyCollection $slots;

    /** @var Collection<int, ServiceSiteBoardEventDto> */
    public Collection $events;

    protected function getDefaultDataStructureToProperties(): array
    {
        return [
            'site'      => fn (object $site) => $this->site = new ServiceSiteBoardSiteDto($site),
            'resources' => fn (array $resources) => $this->initResources($resources),
            'slots'     => fn (array $slots) => $this->initSlots($slots),
            'events'    => fn (array $events) => $this->initEvents($events),
        ];
    }

    protected static function getDefaultNotConstructableException(
        string $msg,
        ?\Throwable $previous = null,
    ): ApiResponseDtoNotConstructableException {
        return new ServiceSiteBoardLazyDtoNotConstructableException($msg, previous: $previous);
    }

    protected function initResources(array $resources): void
    {
        $this->resources = collect($resources)->map(fn (object $resource) => new ServiceSiteBoardResourceDto($resource));
    }

    protected function initSlots(array $slots): void
    {
        // Static, so that the slots do not keep this DTO alive through the closure.
        $this->slots = LazyCollection::make(static function () use ($slots) {
            foreach ($slots as $slot) {
                yield new ServiceSiteBoardSlotDto($slot);
            }
        });
    }

    protected function initEvents(array $events): void
    {
        $this->events = collect($events)->map(fn (object $event) => new ServiceSiteBoardEventDto($event));
    }
}
