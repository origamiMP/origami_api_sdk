<?php

namespace OrigamiMp\OrigamiApiSdk\Repositories\Api\Data\ServiceResources;

use OrigamiMp\OrigamiApiSdk\Dtos\ServiceResources\ServiceSiteBoardDto;
use OrigamiMp\OrigamiApiSdk\Dtos\ServiceResources\ServiceSiteBoardLazyDto;
use OrigamiMp\OrigamiApiSdk\Dtos\ServiceResources\ServiceSiteBoardListDto;
use OrigamiMp\OrigamiApiSdk\Dtos\ServiceResources\ServiceSiteDto;
use OrigamiMp\OrigamiApiSdk\Dtos\ServiceResources\ServiceSiteListDto;
use OrigamiMp\OrigamiApiSdk\Exceptions\Api\OrigamiApiResponseWithoutDataException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Api\OrigamiApiUnknownException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Client\HttpClientException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\ServiceResources\ServiceSiteBoardDtoNotConstructableException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\ServiceResources\ServiceSiteBoardLazyDtoNotConstructableException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\ServiceResources\ServiceSiteBoardListDtoNotConstructableException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\ServiceResources\ServiceSiteDtoNotConstructableException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\ServiceResources\ServiceSiteListDtoNotConstructableException;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\ServiceResources\CreateServiceSiteRequestParamBag;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\ServiceResources\GetServiceSiteBoardRequestParamBag;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\ServiceResources\GetServiceSiteBoardsRequestParamBag;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\ServiceResources\ListServiceSiteRequestParamBag;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\ServiceResources\UpdateServiceSiteRequestParamBag;
use OrigamiMp\OrigamiApiSdk\Repositories\Api\Data\OrigamiDataApiRepository;

class OrigamiServiceSiteDataApiRepository extends OrigamiDataApiRepository
{
    /**
     * @throws HttpClientException
     * @throws OrigamiApiUnknownException
     * @throws ServiceSiteListDtoNotConstructableException
     */
    public function list(?ListServiceSiteRequestParamBag $paramBag = null): ServiceSiteListDto
    {
        $response = $this->restClient->get('modules/service_resources/sites', $paramBag);
        $responseContent = $this->decodeResponse($response);

        return new ServiceSiteListDto($responseContent);
    }

    /**
     * @throws HttpClientException
     * @throws OrigamiApiUnknownException
     * @throws OrigamiApiResponseWithoutDataException
     * @throws ServiceSiteDtoNotConstructableException
     */
    public function get(int $id): ServiceSiteDto
    {
        $response = $this->restClient->get("modules/service_resources/sites/{$id}");
        $responseContent = $this->decodeResponse($response);

        return new ServiceSiteDto($this->getResponseContentData($responseContent));
    }

    /**
     * @throws HttpClientException
     * @throws OrigamiApiUnknownException
     * @throws OrigamiApiResponseWithoutDataException
     * @throws ServiceSiteDtoNotConstructableException
     */
    public function create(CreateServiceSiteRequestParamBag $paramBag): ServiceSiteDto
    {
        $response = $this->restClient->post('modules/service_resources/sites', $paramBag);
        $responseContent = $this->decodeResponse($response);

        return new ServiceSiteDto($this->getResponseContentData($responseContent));
    }

    /**
     * Opening hours and providers sent replace those of the place.
     *
     * @throws HttpClientException
     * @throws OrigamiApiUnknownException
     * @throws OrigamiApiResponseWithoutDataException
     * @throws ServiceSiteDtoNotConstructableException
     */
    public function update(int $id, UpdateServiceSiteRequestParamBag $paramBag): ServiceSiteDto
    {
        $response = $this->restClient->patch("modules/service_resources/sites/{$id}", $paramBag);
        $responseContent = $this->decodeResponse($response);

        return new ServiceSiteDto($this->getResponseContentData($responseContent));
    }

    /**
     * @throws HttpClientException
     * @throws OrigamiApiUnknownException
     */
    public function delete(int $id): void
    {
        $this->restClient->delete("modules/service_resources/sites/{$id}");
    }

    /**
     * @throws HttpClientException
     * @throws OrigamiApiUnknownException
     * @throws OrigamiApiResponseWithoutDataException
     * @throws ServiceSiteBoardDtoNotConstructableException
     */
    public function getBoard(int $id, ?GetServiceSiteBoardRequestParamBag $paramBag = null): ServiceSiteBoardDto
    {
        $response = $this->restClient->get("modules/service_resources/sites/{$id}/board", $paramBag);
        $responseContent = $this->decodeResponse($response);

        return new ServiceSiteBoardDto($this->getResponseContentData($responseContent));
    }

    /**
     * The board of each place asked, in the format of `getBoard()`.
     *
     * @throws HttpClientException
     * @throws OrigamiApiUnknownException
     * @throws ServiceSiteBoardListDtoNotConstructableException
     */
    public function getBoards(GetServiceSiteBoardsRequestParamBag $paramBag): ServiceSiteBoardListDto
    {
        $response = $this->restClient->get('modules/service_resources/sites/boards', $paramBag);
        $responseContent = $this->decodeResponse($response);

        return new ServiceSiteBoardListDto($responseContent);
    }

    /**
     * @throws HttpClientException
     * @throws OrigamiApiUnknownException
     */
    public function attachSeller(int $siteId, int $sellerId): void
    {
        $this->restClient->post("modules/service_resources/sites/{$siteId}/sellers/{$sellerId}");
    }

    /**
     * @throws HttpClientException
     * @throws OrigamiApiUnknownException
     */
    public function detachSeller(int $siteId, int $sellerId): void
    {
        $this->restClient->delete("modules/service_resources/sites/{$siteId}/sellers/{$sellerId}");
    }

    /**
     * The board of a place in the format of `getBoard()`, its slots built one at a time while they are read.
     *
     * @throws HttpClientException
     * @throws OrigamiApiUnknownException
     * @throws OrigamiApiResponseWithoutDataException
     * @throws ServiceSiteBoardLazyDtoNotConstructableException
     */
    public function getLazyBoard(int $id, ?GetServiceSiteBoardRequestParamBag $paramBag = null): ServiceSiteBoardLazyDto
    {
        $response = $this->restClient->get("modules/service_resources/sites/{$id}/board", $paramBag);
        $responseContent = $this->decodeResponse($response);

        return new ServiceSiteBoardLazyDto($this->getResponseContentData($responseContent));
    }

    /**
     * The board of each place asked, one at a time, in the format of `getLazyBoard()`.
     *
     * @return iterable<int, ServiceSiteBoardLazyDto> A generator, the places read one at a time.
     *
     * @throws HttpClientException
     * @throws OrigamiApiUnknownException
     * @throws ServiceSiteBoardListDtoNotConstructableException
     * @throws ServiceSiteBoardLazyDtoNotConstructableException
     */
    public function getLazyBoards(GetServiceSiteBoardsRequestParamBag $paramBag): iterable
    {
        $response = $this->restClient->get('modules/service_resources/sites/boards', $paramBag);
        $responseContent = $this->decodeResponse($response);

        if (! is_array($responseContent->data ?? null)) {
            throw new ServiceSiteBoardListDtoNotConstructableException('[ServiceSiteBoardListDto] Missing key \'data\' in the API response');
        }

        foreach (array_keys($responseContent->data) as $key) {
            $board = $responseContent->data[$key];
            // The decoded response drops each board once handed over, so that only the board being read stays in memory.
            unset($responseContent->data[$key]);

            yield new ServiceSiteBoardLazyDto($board);
        }
    }
}
