<?php

namespace Tests\Unit\Dtos\ServiceResources;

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
}
