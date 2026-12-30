<?php

namespace Tests\Unit\Repositories\Api\Data\User;

use OrigamiMp\OrigamiApiSdk\Dtos\Module\ModuleDto;
use OrigamiMp\OrigamiApiSdk\Dtos\User\UserDto;
use OrigamiMp\OrigamiApiSdk\Dtos\User\UserGroupUserDto;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\User\GetCurrentUserRequestParamBag;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\User\UpdateUserRequestParamBag;
use OrigamiMp\OrigamiApiSdk\Repositories\Api\Data\User\OrigamiUserDataApiRepository;
use Tests\TestCase;

class OrigamiUserDataApiRepositoryTest extends TestCase
{
    /**
     * `GET me` should read the authenticated user from the `data` key of the response.
     */
    public function test_get_current_authenticated_user_case_1(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse(['data' => $this->mockUserApiData([
            'id'    => 42,
            'email' => 'jane@doe.com',
        ])]));

        $user = (new OrigamiUserDataApiRepository($restClient))->getCurrentAuthenticatedUser(new GetCurrentUserRequestParamBag);

        $this->assertLastApiRequestWas('GET', 'me');
        $this->assertInstanceOf(UserDto::class, $user);
        $this->assertSame(42, $user->id);
        $this->assertSame('jane@doe.com', $user->email);
    }

    /**
     * `GET me` should send the includes available on a user as query, and read the included roles.
     */
    public function test_get_current_authenticated_user_case_2(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse(['data' => $this->mockUserApiData([
            'roles' => ['data' => [$this->mockRoleApiData(['id' => 42])]],
        ])]));
        $paramBag = new GetCurrentUserRequestParamBag;
        $paramBag->setIncludes(['roles', 'unknown', 'user_groups']);

        $user = (new OrigamiUserDataApiRepository($restClient))->getCurrentAuthenticatedUser($paramBag);

        $this->assertLastApiRequestWas('GET', 'me');
        $this->assertLastApiRequestQueryWas(['include' => ['roles', 'user_groups']]);
        $this->assertInstanceOf(UserDto::class, $user);
        $this->assertSame([42], $user->roles->pluck('id')->all());
    }

    /**
     * `PATCH users/{id}` should send the external configuration as JSON.
     */
    public function test_update_case_1(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->emptyResponse());
        $paramBag = new UpdateUserRequestParamBag;
        $paramBag->externalConfiguration = '{"theme":"dark"}';

        (new OrigamiUserDataApiRepository($restClient))->update(42, $paramBag);

        $this->assertLastApiRequestWas('PATCH', 'users/42');
        $this->assertLastApiRequestJsonWas(['external_configuration' => '{"theme":"dark"}']);
    }

    /**
     * `PATCH users/{id}` should send the general information and the custom fields of the user, the null values included.
     */
    public function test_update_case_2(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->emptyResponse());
        $paramBag = new UpdateUserRequestParamBag;
        $paramBag->firstName = 'Jean';
        $paramBag->lastName = 'Dupont';
        $paramBag->email = 'jean@dupont.com';
        $paramBag->languageId = null;
        $paramBag->additionalInformation = ['twilio_device_token' => 'abc', 'twilio_device_token_type' => null];

        (new OrigamiUserDataApiRepository($restClient))->update(42, $paramBag);

        $this->assertLastApiRequestWas('PATCH', 'users/42');
        // the raw body, assertLastApiRequestJsonWas() reading null and '' alike
        $this->assertSame(
            '{"firstname":"Jean","lastname":"Dupont","email":"jean@dupont.com","language_id":null,"additional_information":{"twilio_device_token":"abc","twilio_device_token_type":null}}',
            (string) $this->lastApiRequest()->getBody(),
        );
    }

    /**
     * `PATCH users/{id}` should send a new password with the current one and its confirmation.
     */
    public function test_update_case_3(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->emptyResponse());
        $paramBag = new UpdateUserRequestParamBag;
        $paramBag->oldPassword = 'old-secret';
        $paramBag->newPassword = 'new-secret';
        $paramBag->newPasswordConfirmation = 'new-secret-confirmation';

        (new OrigamiUserDataApiRepository($restClient))->update(42, $paramBag);

        $this->assertLastApiRequestWas('PATCH', 'users/42');
        $this->assertLastApiRequestJsonWas([
            'old_password'              => 'old-secret',
            'new_password'              => 'new-secret',
            'new_password_confirmation' => 'new-secret-confirmation',
        ]);
    }

    /**
     * `PATCH users/{id}` should send the password alone, for an API without the new password security.
     */
    public function test_update_case_4(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->emptyResponse());
        $paramBag = new UpdateUserRequestParamBag;
        $paramBag->password = 'new-secret';

        (new OrigamiUserDataApiRepository($restClient))->update(42, $paramBag);

        $this->assertLastApiRequestWas('PATCH', 'users/42');
        $this->assertLastApiRequestJsonWas(['password' => 'new-secret']);
    }

    /**
     * `GET me` should send the includes available on a user as query (the commented ones being dropped), and read the
     * included module.
     */
    public function test_get_current_authenticated_user_case_3(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse(['data' => $this->mockUserApiData([
            'module' => ['data' => $this->mockModuleApiData(['id' => 42])],
        ])]));
        $paramBag = new GetCurrentUserRequestParamBag;
        $paramBag->setIncludes(['module', 'user_group_count']);

        $user = (new OrigamiUserDataApiRepository($restClient))->getCurrentAuthenticatedUser($paramBag);

        $this->assertLastApiRequestWas('GET', 'me');
        $this->assertLastApiRequestQueryWas(['include' => ['module']]);
        $this->assertInstanceOf(UserDto::class, $user);
        $this->assertInstanceOf(ModuleDto::class, $user->module);
        $this->assertSame(42, $user->module->id);
    }

    /**
     * `GET me` should be callable without param bag, then sending no query.
     */
    public function test_get_current_authenticated_user_case_4(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse(['data' => $this->mockUserApiData(['id' => 42])]));

        $user = (new OrigamiUserDataApiRepository($restClient))->getCurrentAuthenticatedUser();

        $this->assertLastApiRequestWas('GET', 'me');
        $this->assertLastApiRequestQueryWas([]);
        $this->assertInstanceOf(UserDto::class, $user);
        $this->assertSame(42, $user->id);
    }

    /**
     * `GET me` should send the `user_group_users` include and its nested includes as query, and read the user group
     * users with their roles and permissions.
     */
    public function test_get_current_authenticated_user_case_5(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse(['data' => $this->mockUserApiData([
            'user_group_users' => ['data' => [$this->mockUserGroupUserApiData([
                'id'    => 42,
                'roles' => ['data' => [$this->mockRoleApiData([
                    'id'          => 43,
                    'permissions' => ['data' => [$this->mockRolePermissionApiData(['permission' => 'all'])]],
                ])]],
            ])]],
        ])]));
        $paramBag = new GetCurrentUserRequestParamBag;
        $paramBag->setIncludes(['user_group_users.roles.permissions', 'user_group_users.unknown']);

        $user = (new OrigamiUserDataApiRepository($restClient))->getCurrentAuthenticatedUser($paramBag);

        $this->assertLastApiRequestWas('GET', 'me');
        $this->assertLastApiRequestQueryWas(['include' => ['user_group_users.roles.permissions']]);
        $this->assertInstanceOf(UserDto::class, $user);
        $this->assertContainsOnlyInstancesOf(UserGroupUserDto::class, $user->userGroupUsers);
        $this->assertSame([42], $user->userGroupUsers->pluck('id')->all());

        $role = $user->userGroupUsers->first()->roles->first();
        $this->assertSame(43, $role->id);
        $this->assertSame(['all'], $role->permissions->pluck('permission')->all());
    }
}
