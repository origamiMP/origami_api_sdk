<?php

namespace Tests\Unit\Dtos\ServiceResources;

use OrigamiMp\OrigamiApiSdk\Dtos\ServiceResources\ServiceSiteDto;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\ServiceResources\ServiceSiteDtoNotConstructableException;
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

    /**
     * The content of a place should be read from its custom fields.
     */
    public function test_additional_information_case_1(): void
    {
        $site = $this->mockServiceSiteDto(['additional_information' => [
            'accroche' => $this->mockCustomFieldModelValueApiData(['value' => 'Au coin du Pont Neuf']),
        ]]);

        $this->assertSame(['accroche'], $site->additionalInformation->keys()->all());
        $this->assertSame('Au coin du Pont Neuf', $site->additionalInformation->get('accroche')->value);
        $this->assertSame('Au coin du Pont Neuf', $site->toArray()['additionalInformation']['accroche']['value']);
    }

    /**
     * A place without custom fields, answered as `[]`, should be read as an empty collection.
     */
    public function test_additional_information_case_2(): void
    {
        $site = $this->mockServiceSiteDto(['additional_information' => []]);

        $this->assertTrue($site->additionalInformation->isEmpty());
        $this->assertNull($site->additionalInformation->get('accroche'));
        $this->assertSame([], $site->toArray()['additionalInformation']);
    }

    /**
     * A response of an API older than the custom fields of the places, without additional_information, should be read
     * as a place without custom fields.
     */
    public function test_additional_information_case_3(): void
    {
        $apiData = $this->mockServiceSiteApiData();
        unset($apiData['additional_information']);

        $site = new ServiceSiteDto(Obj::fromArray($apiData));

        $this->assertTrue($site->additionalInformation->isEmpty());
        $this->assertNull($site->additionalInformation->get('accroche'));
        $this->assertSame([], $site->toArray()['additionalInformation']);
    }

    /**
     * Custom fields answered as an empty object `{}` should be read as an empty collection.
     */
    public function test_additional_information_case_4(): void
    {
        $site = $this->mockServiceSiteDto(['additional_information' => (object) []]);

        $this->assertTrue($site->additionalInformation->isEmpty());
    }

    /**
     * Custom fields answered as null are not a place without custom fields: the place should not be constructable.
     */
    public function test_additional_information_case_5(): void
    {
        $this->assertThatExceptionWasThrown(
            fn () => $this->mockServiceSiteDto(['additional_information' => null]),
            ServiceSiteDtoNotConstructableException::class,
        );
    }
}
