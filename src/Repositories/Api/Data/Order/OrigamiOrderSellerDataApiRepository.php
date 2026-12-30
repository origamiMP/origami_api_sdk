<?php

namespace OrigamiMp\OrigamiApiSdk\Repositories\Api\Data\Order;

use OrigamiMp\OrigamiApiSdk\Exceptions\Api\OrigamiApiClientErrorException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Api\OrigamiApiUnknownException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Client\HttpClientException;
use OrigamiMp\OrigamiApiSdk\Repositories\Api\Data\OrigamiDataApiRepository;

class OrigamiOrderSellerDataApiRepository extends OrigamiDataApiRepository
{
    /**
     * Updates the tracking of the packages of every shipping module. Answers 204. Reserved to operators.
     *
     * @throws HttpClientException
     * @throws OrigamiApiUnknownException
     * @throws OrigamiApiClientErrorException
     */
    public function trackAll(): void
    {
        $this->restClient->get('orders/trackAll');
    }
}
