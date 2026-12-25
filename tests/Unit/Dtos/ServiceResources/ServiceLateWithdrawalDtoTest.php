<?php

namespace Tests\Unit\Dtos\ServiceResources;

use OrigamiMp\OrigamiApiSdk\Dtos\ServiceResources\ServiceLateWithdrawalDto;
use OrigamiMp\OrigamiApiSdk\Helpers\Support\Obj;
use Tests\TestCase;

class ServiceLateWithdrawalDtoTest extends TestCase
{
    /**
     * A withdrawn range of a presence has no planning: it should still be read.
     */
    public function test_service_planning_id_case_1(): void
    {
        $withdrawal = new ServiceLateWithdrawalDto(Obj::fromArray($this->mockServiceLateWithdrawalApiData(['service_planning_id' => null])));

        $this->assertNull($withdrawal->servicePlanningId);
    }
}
