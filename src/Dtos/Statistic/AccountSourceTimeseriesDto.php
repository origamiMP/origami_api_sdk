<?php

namespace OrigamiMp\OrigamiApiSdk\Dtos\Statistic;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use OrigamiMp\OrigamiApiSdk\Dtos\ApiResponseDto;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\ApiResponseDtoNotConstructableException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\Statistic\AccountSourceTimeseriesDtoNotConstructableException;

/**
 * The signups and logins of each day of the period, per source: every day of the period is there, with zeros when
 * nothing happened.
 */
class AccountSourceTimeseriesDto extends ApiResponseDto
{
    public Carbon $rangeFrom;

    public Carbon $rangeTo;

    /** @var array<int, string> The sources having data on the period. */
    public array $sources;

    /**
     * The points of each source, keyed by source, then by date (`Y-m-d`).
     *
     * @var Collection<string, Collection<string, AccountSourceTimeseriesPointDto>>
     */
    public Collection $series;

    protected function getDefaultDataStructureToProperties(): array
    {
        return [
            'range.from' => fn (string $from) => $this->rangeFrom = Carbon::parse($from),
            'range.to'   => fn (string $to) => $this->rangeTo = Carbon::parse($to),
            'sources'    => 'sources',
            'series'     => fn ($series) => $this->initSeries($series),
        ];
    }

    protected static function getDefaultNotConstructableException(
        string $msg,
        ?\Throwable $previous = null,
    ): ApiResponseDtoNotConstructableException {
        return new AccountSourceTimeseriesDtoNotConstructableException($msg, previous: $previous);
    }

    /**
     * A map of sources, or `[]` when no source has data on the period.
     */
    protected function initSeries(object|array $series): void
    {
        $this->series = collect((array) $series)->map(
            fn (object $points) => collect((array) $points)->map(fn (object $point) => new AccountSourceTimeseriesPointDto($point)),
        );
    }
}
