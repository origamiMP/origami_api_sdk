<?php

namespace Tests\TestUtils;

trait TestsStatisticDtos
{
    protected function mockAccountSourceSummaryApiData(array $override = []): array
    {
        $baseData = [
            'range'                 => ['from' => '2024-05-01', 'to' => '2024-05-31'],
            'signups_total'         => 40,
            'signups_sso'           => 10,
            'signups_sso_share_pct' => 25.0,
            'logins_total'          => 300,
            'logins_sso'            => 100,
            'logins_sso_share_pct'  => 33.33,
            'users_total'           => 1200,
        ];

        return [...$baseData, ...$override];
    }

    /**
     * The series is a map of sources, each a map of dates: build it by override with
     * `mockAccountSourceTimeseriesPointApiData()`.
     */
    protected function mockAccountSourceTimeseriesApiData(array $override = []): array
    {
        $baseData = [
            'range'   => ['from' => '2024-05-01', 'to' => '2024-05-02'],
            'sources' => [],
            // No source with data on the period: the API sends an empty list, not an object.
            'series' => [],
        ];

        return [...$baseData, ...$override];
    }

    protected function mockAccountSourceTimeseriesPointApiData(array $override = []): array
    {
        $baseData = [
            'signups' => 0,
            'logins'  => 0,
        ];

        return [...$baseData, ...$override];
    }

    protected function mockAccountSourceEngagementApiData(array $override = []): array
    {
        $baseData = [
            'source'         => 'sso_google',
            'users'          => 200,
            'buyers'         => 20,
            'conversion_pct' => 10.0,
            'orders'         => 30,
            'revenue'        => 1234.5,
            'avg_basket'     => 41.15,
        ];

        return [...$baseData, ...$override];
    }
}
