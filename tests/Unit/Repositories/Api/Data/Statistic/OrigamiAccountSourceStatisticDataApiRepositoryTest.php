<?php

namespace Tests\Unit\Repositories\Api\Data\Statistic;

use Carbon\Carbon;
use OrigamiMp\OrigamiApiSdk\Dtos\Statistic\AccountSourceEngagementDto;
use OrigamiMp\OrigamiApiSdk\Dtos\Statistic\AccountSourceEngagementListDto;
use OrigamiMp\OrigamiApiSdk\Dtos\Statistic\AccountSourceSummaryDto;
use OrigamiMp\OrigamiApiSdk\Dtos\Statistic\AccountSourceTimeseriesDto;
use OrigamiMp\OrigamiApiSdk\Dtos\Statistic\AccountSourceTimeseriesPointDto;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\Statistic\GetAccountSourceEngagementRequestParamBag;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\Statistic\GetAccountSourceSummaryRequestParamBag;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\Statistic\GetAccountSourceTimeseriesRequestParamBag;
use OrigamiMp\OrigamiApiSdk\Repositories\Api\Data\Statistic\OrigamiAccountSourceStatisticDataApiRepository;
use Tests\TestCase;

class OrigamiAccountSourceStatisticDataApiRepositoryTest extends TestCase
{
    /**
     * `GET stats/account_sources/summary` should send the period as dates and the source, and read the counters.
     */
    public function test_get_summary_case_1(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse($this->mockAccountSourceSummaryApiData([
            'range'                 => ['from' => '2024-05-01', 'to' => '2024-05-31'],
            'signups_total'         => 40,
            'signups_sso_share_pct' => 25.0,
            'logins_sso_share_pct'  => 33.33,
        ])));
        $paramBag = new GetAccountSourceSummaryRequestParamBag;
        $paramBag->startDate = Carbon::parse('2024-05-01 16:12:56');
        $paramBag->endDate = Carbon::parse('2024-05-31');
        $paramBag->source = 'sso_google';

        $summary = (new OrigamiAccountSourceStatisticDataApiRepository($restClient))->getSummary($paramBag);

        $this->assertLastApiRequestWas('GET', 'stats/account_sources/summary');
        $this->assertLastApiRequestQueryWas([
            'start_date' => '2024-05-01',
            'end_date'   => '2024-05-31',
            'source'     => 'sso_google',
        ]);
        $this->assertInstanceOf(AccountSourceSummaryDto::class, $summary);
        $this->assertSame(['2024-05-01', '2024-05-31'], [$summary->rangeFrom->toDateString(), $summary->rangeTo->toDateString()]);
        $this->assertSame(40, $summary->signupsTotal);
        $this->assertSame([25.0, 33.33], [$summary->signupsSsoSharePct, $summary->loginsSsoSharePct]);
    }

    /**
     * `GET stats/account_sources/summary` should be callable without param bag, then sending no query.
     */
    public function test_get_summary_case_2(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse($this->mockAccountSourceSummaryApiData()));

        $summary = (new OrigamiAccountSourceStatisticDataApiRepository($restClient))->getSummary();

        $this->assertLastApiRequestWas('GET', 'stats/account_sources/summary');
        $this->assertLastApiRequestQueryWas([]);
        $this->assertInstanceOf(AccountSourceSummaryDto::class, $summary);
    }

    /**
     * `GET stats/account_sources/timeseries` should send the period, and read the points of each source, keyed by
     * source then by date.
     */
    public function test_get_timeseries_case_1(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse($this->mockAccountSourceTimeseriesApiData([
            'sources' => ['classic', 'sso_google'],
            'series'  => [
                'classic' => [
                    '2024-05-01' => $this->mockAccountSourceTimeseriesPointApiData(['signups' => 3, 'logins' => 12]),
                    '2024-05-02' => $this->mockAccountSourceTimeseriesPointApiData(),
                ],
                'sso_google' => [
                    '2024-05-01' => $this->mockAccountSourceTimeseriesPointApiData(['signups' => 1]),
                    '2024-05-02' => $this->mockAccountSourceTimeseriesPointApiData(['logins' => 4]),
                ],
            ],
        ])));
        $paramBag = new GetAccountSourceTimeseriesRequestParamBag;
        $paramBag->startDate = Carbon::parse('2024-05-01');
        $paramBag->endDate = Carbon::parse('2024-05-02');

        $timeseries = (new OrigamiAccountSourceStatisticDataApiRepository($restClient))->getTimeseries($paramBag);

        $this->assertLastApiRequestWas('GET', 'stats/account_sources/timeseries');
        $this->assertLastApiRequestQueryWas(['start_date' => '2024-05-01', 'end_date' => '2024-05-02']);
        $this->assertInstanceOf(AccountSourceTimeseriesDto::class, $timeseries);
        $this->assertSame(['classic', 'sso_google'], $timeseries->sources);
        $this->assertSame(['classic', 'sso_google'], $timeseries->series->keys()->all());

        $classicPoints = $timeseries->series->get('classic');
        $this->assertContainsOnlyInstancesOf(AccountSourceTimeseriesPointDto::class, $classicPoints);
        $this->assertSame(['2024-05-01', '2024-05-02'], $classicPoints->keys()->all());
        $this->assertSame([3, 0], $classicPoints->pluck('signups')->values()->all());
        $this->assertSame([12, 0], $classicPoints->pluck('logins')->values()->all());
    }

    /**
     * `GET stats/account_sources/timeseries` without data on the period answers an empty list of series: it should be
     * read as an empty collection.
     */
    public function test_get_timeseries_case_2(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse($this->mockAccountSourceTimeseriesApiData()));

        $timeseries = (new OrigamiAccountSourceStatisticDataApiRepository($restClient))->getTimeseries();

        $this->assertLastApiRequestQueryWas([]);
        $this->assertSame([], $timeseries->sources);
        $this->assertTrue($timeseries->series->isEmpty());
    }

    /**
     * `GET stats/account_sources/engagement` should send the source, and read the engagement of each source, its
     * amounts as strings with 2 decimals.
     */
    public function test_get_engagement_case_1(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse(['data' => [
            $this->mockAccountSourceEngagementApiData(['source' => 'sso_google', 'revenue' => 1234.5, 'avg_basket' => 41.15]),
        ]]));
        $paramBag = new GetAccountSourceEngagementRequestParamBag;
        $paramBag->source = 'sso_google';

        $engagements = (new OrigamiAccountSourceStatisticDataApiRepository($restClient))->getEngagement($paramBag);

        $this->assertLastApiRequestWas('GET', 'stats/account_sources/engagement');
        $this->assertLastApiRequestQueryWas(['source' => 'sso_google']);
        $this->assertInstanceOf(AccountSourceEngagementListDto::class, $engagements);
        $this->assertContainsOnlyInstancesOf(AccountSourceEngagementDto::class, $engagements->data);
        $engagement = $engagements->data->first();
        $this->assertSame('sso_google', $engagement->source);
        $this->assertSame(['1234.50', '41.15'], [$engagement->revenue, $engagement->avgBasket]);
    }

    /**
     * `GET stats/account_sources/engagement` for a source without any order sends its amounts and its conversion as
     * `0.0`: they should be read as `'0.00'` and `0.0`.
     */
    public function test_get_engagement_case_2(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse(['data' => [
            $this->mockAccountSourceEngagementApiData(['buyers' => 0, 'conversion_pct' => 0.0, 'orders' => 0, 'revenue' => 0.0, 'avg_basket' => 0.0]),
        ]]));

        $engagements = (new OrigamiAccountSourceStatisticDataApiRepository($restClient))->getEngagement();

        $this->assertLastApiRequestQueryWas([]);
        $engagement = $engagements->data->first();
        $this->assertSame(['0.00', '0.00'], [$engagement->revenue, $engagement->avgBasket]);
        $this->assertSame(0.0, $engagement->conversionPct);
    }
}
