<?php

namespace OrigamiMp\OrigamiApiSdk\ParamBags\Data\User;

use OrigamiMp\OrigamiApiSdk\Contracts\Traits\ParamBags\HasIncludes as HasIncludesContract;
use OrigamiMp\OrigamiApiSdk\Dtos\User\UserGroupUserDto;
use OrigamiMp\OrigamiApiSdk\ParamBags\RequestParamBag;
use OrigamiMp\OrigamiApiSdk\Traits\ParamBags\HasIncludes;

class CreateUserGroupUserRequestParamBag extends RequestParamBag implements HasIncludesContract
{
    use HasIncludes;

    public int $userId;

    public int $userGroupId;

    /**
     * Roles of the user in this user group. They must be assignable to it (see the filter `user_group_id` of
     * `ListRoleRequestParamBag`).
     *
     * @var array<int, int>
     */
    public array $roleIds;

    protected function getJsonRequestParamsList(): array
    {
        return [
            'userId'      => 'user_id',
            'userGroupId' => 'user_group_id',
            'roleIds'     => fn (array $roleIds) => ['roles' => array_map(fn (int $roleId) => ['id' => $roleId], $roleIds)],
        ];
    }

    protected function getQueryRequestParamsList(): array
    {
        return $this->getIncludesParamsList();
    }

    protected static function getRequestMainDto(): string
    {
        return UserGroupUserDto::class;
    }
}
