<?php

namespace OrigamiMp\OrigamiApiSdk\ParamBags\Data\Statistic;

use Carbon\Carbon;
use OrigamiMp\OrigamiApiSdk\ParamBags\RequestParamBag;

/**
 * The period and the source shared by every statistic on account sources. Without dates, the API covers the last 30
 * days; without source, every source.
 */
abstract class GetAccountSourceStatisticRequestParamBag extends RequestParamBag
{
    public Carbon $startDate;

    public Carbon $endDate;

    /** The slug of a source (`classic`, `sso_…`), to only count this source. */
    public string $source;

    protected function getQueryRequestParamsList(): array
    {
        return [
            'startDate' => fn (Carbon $date) => ['start_date' => $date->format('Y-m-d')],
            'endDate'   => fn (Carbon $date) => ['end_date' => $date->format('Y-m-d')],
            'source'    => 'source',
        ];
    }
}
