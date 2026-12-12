<?php

namespace Tests\Unit\Repositories\Api\Data\ServiceResources;

use OrigamiMp\OrigamiApiSdk\Dtos\ServiceResources\ServicePlanningSiteDto;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\ServiceResources\AttachServicePlanningsRequestParamBag;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\ServiceResources\UpdateServicePlanningSiteRequestParamBag;
use OrigamiMp\OrigamiApiSdk\Repositories\Api\Data\ServiceResources\OrigamiServicePlanningSiteDataApiRepository;
use Tests\TestCase;

class OrigamiServicePlanningSiteDataApiRepositoryTest extends TestCase
{
    /**
     * `PATCH modules/service_resources/plannings/{id}/site` should send the place, the id of the resource type and the breaks.
     */
    public function test_update_case_1(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse(['data' => [
            'service_site_id' => 7, 'service_resource_type_id' => 3, 'resource_type' => 'chair', 'service_resource_type_ids' => [3, 4], 'resource_types' => ['chair', 'room'], 'buffer_before_minutes' => 0, 'buffer_after_minutes' => 10,
        ]]));
        $paramBag = new UpdateServicePlanningSiteRequestParamBag;
        $paramBag->serviceSiteId = 7;
        $paramBag->serviceResourceTypeIds = [3, 4];
        $paramBag->bufferAfterMinutes = 10;

        $attachment = (new OrigamiServicePlanningSiteDataApiRepository($restClient))->update(42, $paramBag);

        $this->assertLastApiRequestWas('PATCH', 'modules/service_resources/plannings/42/site');
        $this->assertLastApiRequestJsonWas(['service_site_id' => 7, 'service_resource_type_ids' => [3, 4], 'buffer_after_minutes' => 10]);
        $this->assertInstanceOf(ServicePlanningSiteDto::class, $attachment);
        $this->assertSame(10, $attachment->bufferAfterMinutes);
        $this->assertSame(['chair', 'room'], $attachment->resourceTypes);
    }

    public function test_delete_case_1(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->emptyResponse());

        (new OrigamiServicePlanningSiteDataApiRepository($restClient))->delete(42);

        $this->assertLastApiRequestWas('DELETE', 'modules/service_resources/plannings/42/site');
    }

    public function test_attach_many_case_1(): void
    {
        $repo = new OrigamiServicePlanningSiteDataApiRepository($this->mockDataRestClientReturning($this->emptyResponse()));
        $params = new AttachServicePlanningsRequestParamBag;
        $params->servicePlanningIds = [7, 8];
        $params->serviceSiteId = 4;
        $params->serviceResourceTypeIds = [2];
        $repo->attachMany($params);
        $this->assertLastApiRequestWas('POST', 'modules/service_resources/plannings/attach-to-site');
        $this->assertLastApiRequestJsonWas(['service_planning_ids' => [7, 8], 'service_site_id' => 4, 'service_resource_type_ids' => [2]]);
    }
}
