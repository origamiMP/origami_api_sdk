<?php

namespace Tests\Unit\Repositories\Api\Data\Order;

use OrigamiMp\OrigamiApiSdk\Repositories\Api\Data\Order\OrigamiOrderSellerDataApiRepository;
use Tests\TestCase;

class OrigamiOrderSellerDataApiRepositoryTest extends TestCase
{
    public function test_track_all_case_1(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->emptyResponse());

        (new OrigamiOrderSellerDataApiRepository($restClient))->trackAll();

        $this->assertLastApiRequestWas('GET', 'orders/trackAll');
        $this->assertLastApiRequestQueryWas([]);
        $this->assertLastApiRequestHadNoBody();
    }
}
