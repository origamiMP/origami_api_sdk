<?php

namespace Tests\Unit\Repositories\Api\Data\User;

use OrigamiMp\OrigamiApiSdk\Dtos\User\UserDto;
use OrigamiMp\OrigamiApiSdk\Dtos\User\UserGroupListDto;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\User\ListUserGroupRequestParamBag;
use OrigamiMp\OrigamiApiSdk\Repositories\Api\Data\User\OrigamiUserGroupDataApiRepository;
use Tests\TestCase;

class OrigamiUserGroupDataApiRepositoryTest extends TestCase
{
    /**
     * `GET users/groups` should send the search, the pagination and the available filters only, and read each item of the page.
     */
    public function test_list_case_1(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse($this->mockApiPaginatedListData([
            $this->mockUserGroupApiData(['id' => 1]),
            $this->mockUserGroupApiData(['id' => 2]),
        ])));
        $paramBag = new ListUserGroupRequestParamBag;
        $paramBag->setSearch('jean');
        $paramBag->setPage(2);
        $paramBag->setFilters(['user_id' => 42, 'unknown' => 'value']);

        $userGroups = (new OrigamiUserGroupDataApiRepository($restClient))->list($paramBag);

        $this->assertLastApiRequestWas('GET', 'users/groups');
        $this->assertLastApiRequestQueryWas([
            'filter'        => ['user_id' => '42'],
            'page'          => '2',
            'item_per_page' => '20',
            'search'        => 'jean',
        ]);
        $this->assertInstanceOf(UserGroupListDto::class, $userGroups);
        $this->assertSame([1, 2], $userGroups->data->pluck('id')->all());
    }

    /**
     * `GET users/groups` should only request the available includes, and read them.
     */
    public function test_list_case_2(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse($this->mockApiPaginatedListData([
            $this->mockUserGroupApiData(['users' => ['data' => [$this->mockUserApiData(['id' => 42])]]]),
        ])));
        $paramBag = new ListUserGroupRequestParamBag;
        $paramBag->setIncludes(['users', 'unknown']);

        $userGroups = (new OrigamiUserGroupDataApiRepository($restClient))->list($paramBag);

        $this->assertLastApiRequestWas('GET', 'users/groups');
        $this->assertLastApiRequestQueryWas([
            'page'          => '1',
            'item_per_page' => '20',
            'include'       => ['users'],
        ]);
        $users = $userGroups->data->first()->users;
        $this->assertContainsOnlyInstancesOf(UserDto::class, $users);
        $this->assertSame([42], $users->pluck('id')->all());
    }

    /**
     * `GET users/groups` should be callable without param bag, then sending no query.
     */
    public function test_list_case_3(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse($this->mockApiPaginatedListData([
            $this->mockUserGroupApiData(['id' => 42]),
        ])));

        $userGroups = (new OrigamiUserGroupDataApiRepository($restClient))->list();

        $this->assertLastApiRequestWas('GET', 'users/groups');
        $this->assertLastApiRequestQueryWas([]);
        $this->assertSame([42], $userGroups->data->pluck('id')->all());
    }
}
