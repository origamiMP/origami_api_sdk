<?php

namespace Tests\Unit\Dtos\ServiceResources;

use OrigamiMp\OrigamiApiSdk\Dtos\ServiceResources\ServiceSiteDto;
use OrigamiMp\OrigamiApiSdk\Helpers\Support\Obj;
use Tests\TestCase;

class ServiceSiteDtoTest extends TestCase
{
    /**
     * A planning booking no type yet should still be read, without type.
     */
    public function test_plannings_case_1(): void
    {
        $site = $this->mockServiceSiteDto(['plannings' => [[
            'id'                        => 42,
            'service_resource_type_id'  => null,
            'resource_type'             => null,
            'service_resource_type_ids' => [],
            'resource_types'            => [],
            'buffer_before_minutes'     => 0,
            'buffer_after_minutes'      => 0,
        ]]]);

        $planning = $site->plannings->first();
        $this->assertSame(42, $planning->id);
        $this->assertNull($planning->serviceResourceTypeId);
        $this->assertNull($planning->resourceType);
        $this->assertSame([], $planning->serviceResourceTypeIds);
    }

    /**
     * A response of an API older than the step of the slots, without slot_step_minutes, should give a null step.
     */
    public function test_slot_step_minutes_case_1(): void
    {
        $apiData = $this->mockServiceSiteApiData();
        unset($apiData['slot_step_minutes']);

        $site = new ServiceSiteDto(Obj::fromArray($apiData));

        $this->assertNull($site->slotStepMinutes);
    }

    /**
     * A place whose slots follow one another should have a null step.
     */
    public function test_slot_step_minutes_case_2(): void
    {
        $site = $this->mockServiceSiteDto(['slot_step_minutes' => null]);

        $this->assertNull($site->slotStepMinutes);
    }
}
