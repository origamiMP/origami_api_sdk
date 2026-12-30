<?php

namespace OrigamiMp\OrigamiApiSdk\Repositories\Api\Data\Statistic;

use OrigamiMp\OrigamiApiSdk\Dtos\Statistic\AccountSourceEngagementListDto;
use OrigamiMp\OrigamiApiSdk\Dtos\Statistic\AccountSourceSummaryDto;
use OrigamiMp\OrigamiApiSdk\Dtos\Statistic\AccountSourceTimeseriesDto;
use OrigamiMp\OrigamiApiSdk\Exceptions\Api\OrigamiApiClientErrorException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Api\OrigamiApiUnknownException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Client\HttpClientException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\Statistic\AccountSourceEngagementListDtoNotConstructableException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\Statistic\AccountSourceSummaryDtoNotConstructableException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\Statistic\AccountSourceTimeseriesDtoNotConstructableException;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\Statistic\GetAccountSourceEngagementRequestParamBag;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\Statistic\GetAccountSourceSummaryRequestParamBag;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\Statistic\GetAccountSourceTimeseriesRequestParamBag;
use OrigamiMp\OrigamiApiSdk\Repositories\Api\Data\OrigamiDataApiRepository;

/**
 * Statistics on the sources of the user accounts (classic signup, SSO providers…). The API answers a 400 when a date
 * is not `Y-m-d`, or when the end date is before the start date.
 */
class OrigamiAccountSourceStatisticDataApiRepository extends OrigamiDataApiRepository
{
    /**
     * @throws HttpClientException
     * @throws OrigamiApiUnknownException
     * @throws AccountSourceSummaryDtoNotConstructableException
     * @throws OrigamiApiClientErrorException
     */
    public function getSummary(?GetAccountSourceSummaryRequestParamBag $paramBag = null): AccountSourceSummaryDto
    {
        $response = $this->restClient->get('stats/account_sources/summary', $paramBag);
        $responseContent = $this->decodeResponse($response);

        return new AccountSourceSummaryDto($responseContent);
    }

    /**
     * @throws HttpClientException
     * @throws OrigamiApiUnknownException
     * @throws AccountSourceTimeseriesDtoNotConstructableException
     * @throws OrigamiApiClientErrorException
     */
    public function getTimeseries(?GetAccountSourceTimeseriesRequestParamBag $paramBag = null): AccountSourceTimeseriesDto
    {
        $response = $this->restClient->get('stats/account_sources/timeseries', $paramBag);
        $responseContent = $this->decodeResponse($response);

        return new AccountSourceTimeseriesDto($responseContent);
    }

    /**
     * One item per source.
     *
     * @throws HttpClientException
     * @throws OrigamiApiUnknownException
     * @throws AccountSourceEngagementListDtoNotConstructableException
     * @throws OrigamiApiClientErrorException
     */
    public function getEngagement(?GetAccountSourceEngagementRequestParamBag $paramBag = null): AccountSourceEngagementListDto
    {
        $response = $this->restClient->get('stats/account_sources/engagement', $paramBag);
        $responseContent = $this->decodeResponse($response);

        return new AccountSourceEngagementListDto($responseContent);
    }
}
