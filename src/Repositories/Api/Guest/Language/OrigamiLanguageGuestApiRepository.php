<?php

namespace OrigamiMp\OrigamiApiSdk\Repositories\Api\Guest\Language;

use OrigamiMp\OrigamiApiSdk\Dtos\Language\LanguageListDto;
use OrigamiMp\OrigamiApiSdk\Exceptions\Api\OrigamiApiClientErrorException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Api\OrigamiApiUnknownException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Client\HttpClientException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\Language\LanguageListDtoNotConstructableException;
use OrigamiMp\OrigamiApiSdk\Repositories\Api\Guest\OrigamiGuestApiRepository;

class OrigamiLanguageGuestApiRepository extends OrigamiGuestApiRepository
{
    /**
     * @throws HttpClientException
     * @throws OrigamiApiUnknownException
     * @throws LanguageListDtoNotConstructableException
     * @throws OrigamiApiClientErrorException
     */
    public function list(): LanguageListDto
    {
        $response = $this->restClient->get('languages');
        $responseContent = $this->decodeResponse($response);

        return new LanguageListDto($responseContent);
    }
}
