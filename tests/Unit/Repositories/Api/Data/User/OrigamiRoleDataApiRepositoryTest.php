<?php

namespace Tests\Unit\Repositories\Api\Data\User;

use OrigamiMp\OrigamiApiSdk\Dtos\User\RoleListDto;
use OrigamiMp\OrigamiApiSdk\Dtos\User\RolePermissionDto;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\User\ListRoleRequestParamBag;
use OrigamiMp\OrigamiApiSdk\Repositories\Api\Data\User\OrigamiRoleDataApiRepository;
use Tests\TestCase;

class OrigamiRoleDataApiRepositoryTest extends TestCase
{
    /**
     * `GET roles` should send the search, the pagination and the available filters only, and read each item of the page.
     */
    public function test_list_case_1(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse($this->mockApiPaginatedListData([
            $this->mockRoleApiData(['id' => 1]),
            $this->mockRoleApiData(['id' => 2]),
        ])));
        $paramBag = new ListRoleRequestParamBag;
        $paramBag->setSearch('jean');
        $paramBag->setPage(2);
        $paramBag->setFilters(['user_group_id' => 42, 'unknown' => 'value']);

        $roles = (new OrigamiRoleDataApiRepository($restClient))->list($paramBag);

        $this->assertLastApiRequestWas('GET', 'roles');
        $this->assertLastApiRequestQueryWas([
            'filter'        => ['user_group_id' => '42'],
            'page'          => '2',
            'item_per_page' => '20',
            'search'        => 'jean',
        ]);
        $this->assertInstanceOf(RoleListDto::class, $roles);
        $this->assertSame([1, 2], $roles->data->pluck('id')->all());
    }

    /**
     * `GET roles` should only request the available includes, and read them.
     */
    public function test_list_case_2(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse($this->mockApiPaginatedListData([
            $this->mockRoleApiData(['permissions' => ['data' => [$this->mockRolePermissionApiData(['id' => 42])]]]),
        ])));
        $paramBag = new ListRoleRequestParamBag;
        $paramBag->setIncludes(['permissions', 'unknown']);

        $roles = (new OrigamiRoleDataApiRepository($restClient))->list($paramBag);

        $this->assertLastApiRequestWas('GET', 'roles');
        $this->assertLastApiRequestQueryWas([
            'page'          => '1',
            'item_per_page' => '20',
            'include'       => ['permissions'],
        ]);
        $permissions = $roles->data->first()->permissions;
        $this->assertContainsOnlyInstancesOf(RolePermissionDto::class, $permissions);
        $this->assertSame([42], $permissions->pluck('id')->all());
    }

    /**
     * `GET roles` should be callable without param bag, then sending no query.
     */
    public function test_list_case_3(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse($this->mockApiPaginatedListData([
            $this->mockRoleApiData(['id' => 42]),
        ])));

        $roles = (new OrigamiRoleDataApiRepository($restClient))->list();

        $this->assertLastApiRequestWas('GET', 'roles');
        $this->assertLastApiRequestQueryWas([]);
        $this->assertSame([42], $roles->data->pluck('id')->all());
    }
}
