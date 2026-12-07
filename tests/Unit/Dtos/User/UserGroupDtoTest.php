<?php

namespace Tests\Unit\Dtos\User;

use OrigamiMp\OrigamiApiSdk\Dtos\Customer\CustomerGroupDto;
use OrigamiMp\OrigamiApiSdk\Dtos\Seller\SellerBankAccountDto;
use OrigamiMp\OrigamiApiSdk\Dtos\Seller\SellerDocumentDto;
use OrigamiMp\OrigamiApiSdk\Dtos\User\UserDto;
use OrigamiMp\OrigamiApiSdk\Enums\Dtos\User\UserGroupDtoTypeEnum;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class UserGroupDtoTest extends TestCase
{
    /**
     * The `documents` include should be read as a collection of documents.
     */
    public function test_documents_case_1(): void
    {
        $userGroupDto = $this->mockUserGroupDto(['documents' => ['data' => [
            $this->mockSellerDocumentApiData(['id' => 1]),
            $this->mockSellerDocumentApiData(['id' => 2]),
        ]]]);

        $this->assertContainsOnlyInstancesOf(SellerDocumentDto::class, $userGroupDto->documents);
        $this->assertSame([1, 2], $userGroupDto->documents->pluck('id')->all());
    }

    /**
     * The `bank_accounts` include should be read as a collection of bank accounts.
     */
    public function test_bank_accounts_case_1(): void
    {
        $userGroupDto = $this->mockUserGroupDto(['bank_accounts' => ['data' => [
            $this->mockSellerBankAccountApiData(['id' => 1]),
        ]]]);

        $this->assertContainsOnlyInstancesOf(SellerBankAccountDto::class, $userGroupDto->bankAccounts);
        $this->assertSame([1], $userGroupDto->bankAccounts->pluck('id')->all());
    }

    /**
     * The `users` include should be read as a collection of users.
     */
    public function test_users_case_1(): void
    {
        $userGroupDto = $this->mockUserGroupDto(['users' => ['data' => [
            $this->mockUserApiData(['id' => 1]),
            $this->mockUserApiData(['id' => 2]),
        ]]]);

        $this->assertContainsOnlyInstancesOf(UserDto::class, $userGroupDto->users);
        $this->assertSame([1, 2], $userGroupDto->users->pluck('id')->all());
    }

    /**
     * The `customer_groups` include should be read as a collection of customer groups, with their default flag.
     */
    public function test_customer_groups_case_1(): void
    {
        $userGroupDto = $this->mockUserGroupDto(['customer_groups' => ['data' => [
            $this->mockCustomerGroupApiData(['id' => 1, 'is_default' => 1]),
            $this->mockCustomerGroupApiData(['id' => 2, 'is_default' => 0]),
        ]]]);

        $this->assertContainsOnlyInstancesOf(CustomerGroupDto::class, $userGroupDto->customerGroups);
        $this->assertSame([1, 2], $userGroupDto->customerGroups->pluck('id')->all());
        $this->assertSame([true, false], $userGroupDto->customerGroups->pluck('isDefault')->all());
    }

    /**
     * Without any include, the included collections should stay undefined.
     */
    public function test_includes_case_1(): void
    {
        $userGroupDto = $this->mockUserGroupDto();

        $this->assertFalse(isset($userGroupDto->users));
        $this->assertFalse(isset($userGroupDto->documents));
        $this->assertFalse(isset($userGroupDto->bankAccounts));
        $this->assertFalse(isset($userGroupDto->customerGroups));
    }

    /**
     * Every type of user group the API can send should be read: an unknown one makes the user group, and the user holding it, unreadable.
     */
    #[DataProvider('typeProvider')]
    public function test_type_case_1(string $type, UserGroupDtoTypeEnum $expected): void
    {
        $userGroupDto = $this->mockUserGroupDto(['type' => $type]);

        $this->assertSame($expected, $userGroupDto->type);
    }

    public static function typeProvider(): array
    {
        return [
            'operator'                 => ['operator', UserGroupDtoTypeEnum::OPERATOR],
            'seller'                   => ['seller', UserGroupDtoTypeEnum::SELLER],
            'customer'                 => ['customer', UserGroupDtoTypeEnum::CUSTOMER],
            'connector'                => ['connector', UserGroupDtoTypeEnum::CONNECTOR],
            'withdrawal point manager' => ['withdrawal_point_manager', UserGroupDtoTypeEnum::WITHDRAWAL_POINT_MANAGER],
            'fulfillment manager'      => ['fulfillment_manager', UserGroupDtoTypeEnum::FULFILLMENT_MANAGER],
        ];
    }
}
