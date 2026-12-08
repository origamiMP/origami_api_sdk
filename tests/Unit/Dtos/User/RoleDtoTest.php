<?php

namespace Tests\Unit\Dtos\User;

use OrigamiMp\OrigamiApiSdk\Dtos\User\RolePermissionDto;
use OrigamiMp\OrigamiApiSdk\Dtos\User\UserDto;
use OrigamiMp\OrigamiApiSdk\Enums\Dtos\User\RoleDtoTypeEnum;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class RoleDtoTest extends TestCase
{
    /**
     * The `permissions` include should be read as a collection of permissions.
     */
    public function test_permissions_case_1(): void
    {
        $roleDto = $this->mockRoleDto(['permissions' => ['data' => [
            $this->mockRolePermissionApiData(['permission' => 'products.read']),
            $this->mockRolePermissionApiData(['permission' => 'orders.read', 'associated_permissions' => ['orders.export']]),
        ]]]);

        $this->assertContainsOnlyInstancesOf(RolePermissionDto::class, $roleDto->permissions);
        $this->assertSame(['products.read', 'orders.read'], $roleDto->permissions->pluck('permission')->all());
        $this->assertSame(['orders.export'], $roleDto->permissions[1]->associatedPermissions);
    }

    /**
     * The `users` include should be read as a collection of users.
     */
    public function test_users_case_1(): void
    {
        $roleDto = $this->mockRoleDto(['users' => ['data' => [
            $this->mockUserApiData(['id' => 1]),
            $this->mockUserApiData(['id' => 2]),
        ]]]);

        $this->assertContainsOnlyInstancesOf(UserDto::class, $roleDto->users);
        $this->assertSame([1, 2], $roleDto->users->pluck('id')->all());
    }

    /**
     * Every type of role the API can send should be read: an unknown one makes the role, and the user holding it, unreadable.
     */
    #[DataProvider('typeProvider')]
    public function test_type_case_1(string $type, RoleDtoTypeEnum $expected): void
    {
        $roleDto = $this->mockRoleDto(['type' => $type]);

        $this->assertSame($expected, $roleDto->type);
    }

    public static function typeProvider(): array
    {
        return [
            'operator'                 => ['operator', RoleDtoTypeEnum::OPERATOR],
            'seller'                   => ['seller', RoleDtoTypeEnum::SELLER],
            'customer'                 => ['customer', RoleDtoTypeEnum::CUSTOMER],
            'connector'                => ['connector', RoleDtoTypeEnum::CONNECTOR],
            'root'                     => ['root', RoleDtoTypeEnum::ROOT],
            'withdrawal point manager' => ['withdrawal_point_manager', RoleDtoTypeEnum::WITHDRAWAL_POINT_MANAGER],
            'fulfillment manager'      => ['fulfillment_manager', RoleDtoTypeEnum::FULFILLMENT_MANAGER],
        ];
    }
}
