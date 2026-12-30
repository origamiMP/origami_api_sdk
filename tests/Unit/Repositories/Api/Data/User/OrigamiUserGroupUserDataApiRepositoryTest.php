<?php

namespace Tests\Unit\Repositories\Api\Data\User;

use OrigamiMp\OrigamiApiSdk\Dtos\User\UserGroupDto;
use OrigamiMp\OrigamiApiSdk\Dtos\User\UserGroupUserDto;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\User\CreateUserGroupUserRequestParamBag;
use OrigamiMp\OrigamiApiSdk\Repositories\Api\Data\User\OrigamiUserGroupUserDataApiRepository;
use Tests\TestCase;

class OrigamiUserGroupUserDataApiRepositoryTest extends TestCase
{
    /**
     * `POST users/groups/users` should send the user, the user group and each role as an object holding its id, and read
     * the created membership.
     */
    public function test_create_case_1(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse(['data' => $this->mockUserGroupUserApiData(['id' => 42])], 201));
        $paramBag = new CreateUserGroupUserRequestParamBag;
        $paramBag->userId = 1;
        $paramBag->userGroupId = 2;
        $paramBag->roleIds = [3, 4];

        $userGroupUser = (new OrigamiUserGroupUserDataApiRepository($restClient))->create($paramBag);

        $this->assertLastApiRequestWas('POST', 'users/groups/users');
        $this->assertLastApiRequestJsonWas([
            'user_id'       => 1,
            'user_group_id' => 2,
            'roles'         => [['id' => 3], ['id' => 4]],
        ]);
        $this->assertInstanceOf(UserGroupUserDto::class, $userGroupUser);
        $this->assertSame(42, $userGroupUser->id);
    }

    /**
     * `POST users/groups/users` should send the available includes only, and read the included user group. The roles not
     * set are not sent.
     */
    public function test_create_case_2(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse(['data' => $this->mockUserGroupUserApiData([
            'user_group' => ['data' => $this->mockUserGroupApiData(['id' => 42])],
        ])], 201));
        $paramBag = new CreateUserGroupUserRequestParamBag;
        $paramBag->userId = 1;
        $paramBag->userGroupId = 42;
        $paramBag->setIncludes(['user_group', 'unknown']);

        $userGroupUser = (new OrigamiUserGroupUserDataApiRepository($restClient))->create($paramBag);

        $this->assertLastApiRequestWas('POST', 'users/groups/users');
        $this->assertLastApiRequestQueryWas(['include' => ['user_group']]);
        $this->assertLastApiRequestJsonWas(['user_id' => 1, 'user_group_id' => 42]);
        $this->assertInstanceOf(UserGroupDto::class, $userGroupUser->userGroup);
        $this->assertSame(42, $userGroupUser->userGroup->id);
    }

    /**
     * `DELETE users/groups/users/{id}` should be called without body.
     */
    public function test_delete_case_1(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->emptyResponse());

        (new OrigamiUserGroupUserDataApiRepository($restClient))->delete(42);

        $this->assertLastApiRequestWas('DELETE', 'users/groups/users/42');
        $this->assertLastApiRequestHadNoBody();
    }
}
