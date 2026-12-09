<?php

namespace Tests\Unit\Repositories\Api\Data\ServiceResources;

use OrigamiMp\OrigamiApiSdk\Dtos\ServiceResources\ServiceResourceTypeDto;
use OrigamiMp\OrigamiApiSdk\Dtos\ServiceResources\ServiceResourceTypeListDto;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\ServiceResources\CreateServiceResourceTypeRequestParamBag;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\ServiceResources\UpdateServiceResourceTypeRequestParamBag;
use OrigamiMp\OrigamiApiSdk\Repositories\Api\Data\ServiceResources\OrigamiServiceResourceTypeDataApiRepository;
use Tests\TestCase;

class OrigamiServiceResourceTypeDataApiRepositoryTest extends TestCase
{
    public function test_list_case_1(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse($this->mockApiPaginatedListData([$this->mockServiceResourceTypeApiData(['id' => 1])])));

        $types = (new OrigamiServiceResourceTypeDataApiRepository($restClient))->list();

        $this->assertLastApiRequestWas('GET', 'modules/service_resources/resource-types');
        $this->assertInstanceOf(ServiceResourceTypeListDto::class, $types);
        $this->assertSame([1], $types->data->pluck('id')->all());
    }

    public function test_create_case_1(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse(['data' => $this->mockServiceResourceTypeApiData(['id' => 42])], 201));
        $paramBag = new CreateServiceResourceTypeRequestParamBag;
        $paramBag->name = 'Room';

        $type = (new OrigamiServiceResourceTypeDataApiRepository($restClient))->create($paramBag);

        $this->assertLastApiRequestWas('POST', 'modules/service_resources/resource-types');
        $this->assertLastApiRequestJsonWas(['name' => 'Room']);
        $this->assertInstanceOf(ServiceResourceTypeDto::class, $type);
        $this->assertSame(42, $type->id);
    }

    public function test_update_case_1(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse(['data' => $this->mockServiceResourceTypeApiData(['id' => 42, 'name' => 'Armchair'])]));
        $paramBag = new UpdateServiceResourceTypeRequestParamBag;
        $paramBag->name = 'Armchair';

        $type = (new OrigamiServiceResourceTypeDataApiRepository($restClient))->update(42, $paramBag);

        $this->assertLastApiRequestWas('PATCH', 'modules/service_resources/resource-types/42');
        $this->assertLastApiRequestJsonWas(['name' => 'Armchair']);
        $this->assertSame('Armchair', $type->name);
    }

    public function test_delete_case_1(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->emptyResponse());

        (new OrigamiServiceResourceTypeDataApiRepository($restClient))->delete(42);

        $this->assertLastApiRequestWas('DELETE', 'modules/service_resources/resource-types/42');
    }
}
