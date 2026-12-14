<?php

namespace OrigamiMp\OrigamiApiSdk\Dtos\Module;

use Illuminate\Support\Collection;
use OrigamiMp\OrigamiApiSdk\Dtos\ApiResponseDto;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\ApiResponseDtoNotConstructableException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\Module\ModuleDtoNotConstructableException;
use OrigamiMp\OrigamiApiSdk\Traits\Dtos\HasIncludes;
use OrigamiMp\OrigamiApiSdk\Traits\Dtos\HasTimestamps;

class ModuleDto extends ApiResponseDto
{
    use HasIncludes, HasTimestamps;

    public int $id;

    public string $name;

    public string $currentVersion;

    public object $configurations;

    public string $type;

    public string $version;

    public string $author;

    public string $displayName;

    public string $description;

    public string $imageUrl;

    public object $availableConfigurations;

    public bool $isActive;

    /** @var array<string, bool> What the module can do, by ability; a missing one is false. */
    public array $abilities;

    /**
     * May be undefined if the corresponding data was not included.
     *
     * @var Collection<int, ModuleLogDto>
     */
    public Collection $logs;

    public static function getAvailableIncludes(): array
    {
        return [
            // 'payment_psp',
            // 'webhooks',
            'logs' => ModuleLogDto::class,
        ];
    }

    protected function getDefaultDataStructureToProperties(): array
    {
        $structure = [
            'id'                       => 'id',
            'name'                     => 'name',
            'current_version'          => 'currentVersion',
            'configurations'           => fn (object|array $configurations) => $this->configurations = (object) $configurations,
            'type'                     => 'type',
            'version'                  => 'version',
            'author'                   => 'author',
            'display_name'             => 'displayName',
            'description'              => 'description',
            'image'                    => 'imageUrl',
            'available_configurations' => fn (object|array $availableConfigurations) => $this->availableConfigurations = (object) $availableConfigurations,
            'is_active'                => 'isActive',
            'abilities'                => fn (object|array $abilities) => $this->abilities = (array) $abilities,
            'logs'                     => fn (object $logs) => $this->logs = $this->collectIncluded($logs, ModuleLogDto::class),
        ];

        return [
            ...$structure,
            ...$this->getTimestampsAsDataStructureToProperties(),
        ];
    }

    protected static function getDefaultNotConstructableException(
        string $msg,
        ?\Throwable $previous = null,
    ): ApiResponseDtoNotConstructableException {
        return new ModuleDtoNotConstructableException($msg, previous: $previous);
    }
}
