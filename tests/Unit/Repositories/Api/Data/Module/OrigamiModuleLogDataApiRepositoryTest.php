<?php

namespace Tests\Unit\Repositories\Api\Data\Module;

use OrigamiMp\OrigamiApiSdk\Dtos\Module\ModuleLogDto;
use OrigamiMp\OrigamiApiSdk\Dtos\Module\ModuleLogListDto;
use OrigamiMp\OrigamiApiSdk\Enums\Dtos\Module\ModuleLogDtoTypeEnum;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\Module\ListModuleLogRequestParamBag;
use OrigamiMp\OrigamiApiSdk\Repositories\Api\Data\Module\OrigamiModuleLogDataApiRepository;
use Tests\TestCase;

class OrigamiModuleLogDataApiRepositoryTest extends TestCase
{
    /**
     * `GET modules/{id}/logs` should send the type and date filters with the pagination, and read each item of the
     * paginated list as a log.
     */
    public function test_list_case_1(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse($this->mockApiPaginatedListData([
            $this->mockModuleLogApiData(['id' => 2, 'type' => ModuleLogDtoTypeEnum::ERROR->value]),
            $this->mockModuleLogApiData(['id' => 1, 'type' => ModuleLogDtoTypeEnum::ERROR->value]),
        ])));
        $paramBag = new ListModuleLogRequestParamBag;
        $paramBag->setFilters([
            'type'          => ModuleLogDtoTypeEnum::ERROR->value,
            'createdAfter'  => '2024-05-12 00:00:00',
            'createdBefore' => '2024-05-12 23:59:59',
        ]);
        $paramBag->setPage(2);
        $paramBag->setPerPage(10);

        $moduleLogs = (new OrigamiModuleLogDataApiRepository($restClient))->list(42, $paramBag);

        $this->assertLastApiRequestWas('GET', 'modules/42/logs');
        $this->assertLastApiRequestQueryWas([
            'filter' => [
                'type'          => 'ERROR',
                'createdAfter'  => '2024-05-12 00:00:00',
                'createdBefore' => '2024-05-12 23:59:59',
            ],
            'page'          => '2',
            'item_per_page' => '10',
        ]);
        $this->assertInstanceOf(ModuleLogListDto::class, $moduleLogs);
        $this->assertContainsOnlyInstancesOf(ModuleLogDto::class, $moduleLogs->data);
        $this->assertSame([2, 1], $moduleLogs->data->pluck('id')->all());
        $this->assertSame([ModuleLogDtoTypeEnum::ERROR, ModuleLogDtoTypeEnum::ERROR], $moduleLogs->data->pluck('type')->all());
    }

    /**
     * A filter not available on `GET modules/{id}/logs` should not be sent.
     */
    public function test_list_case_2(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse($this->mockApiPaginatedListData([])));
        $paramBag = new ListModuleLogRequestParamBag;
        $paramBag->setFilters(['type' => ModuleLogDtoTypeEnum::SUCCESS->value, 'order_id' => '42']);

        (new OrigamiModuleLogDataApiRepository($restClient))->list(42, $paramBag);

        $this->assertLastApiRequestQueryWas([
            'filter'        => ['type' => 'SUCCESS'],
            'page'          => '1',
            'item_per_page' => '20',
        ]);
    }

    /**
     * `GET modules/{id}/logs` called without param bag should send no parameter, and an empty page should give an
     * empty list.
     */
    public function test_list_case_3(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse($this->mockApiPaginatedListData([])));

        $moduleLogs = (new OrigamiModuleLogDataApiRepository($restClient))->list(42);

        $this->assertLastApiRequestWas('GET', 'modules/42/logs');
        $this->assertLastApiRequestQueryWas([]);
        $this->assertInstanceOf(ModuleLogListDto::class, $moduleLogs);
        $this->assertTrue($moduleLogs->data->isEmpty());
    }

    /**
     * `GET modules/{id}/logs` should send the id of the log before which the logs are asked, with the other filters.
     */
    public function test_list_case_4(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse($this->mockApiPaginatedListData([
            $this->mockModuleLogApiData(['id' => 20]),
        ])));
        $paramBag = new ListModuleLogRequestParamBag;
        $paramBag->setFilters(['type' => ModuleLogDtoTypeEnum::ERROR->value, 'beforeId' => 21]);
        $paramBag->setPerPage(10);

        $moduleLogs = (new OrigamiModuleLogDataApiRepository($restClient))->list(42, $paramBag);

        $this->assertLastApiRequestWas('GET', 'modules/42/logs');
        $this->assertLastApiRequestQueryWas([
            'filter'        => ['type' => 'ERROR', 'beforeId' => '21'],
            'page'          => '1',
            'item_per_page' => '10',
        ]);
        $this->assertSame([20], $moduleLogs->data->pluck('id')->all());
    }
}
