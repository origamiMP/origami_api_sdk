<?php

namespace Tests\TestUtils;

use OrigamiMp\OrigamiApiSdk\Dtos\Module\AvailableModuleDto;
use OrigamiMp\OrigamiApiSdk\Dtos\Module\ModuleLogDto;
use OrigamiMp\OrigamiApiSdk\Enums\Dtos\Module\ModuleLogDtoTypeEnum;
use OrigamiMp\OrigamiApiSdk\Helpers\Support\Obj;
use Tests\TestCase;

trait TestsModuleDtos
{
    /**
     * A module not installed, as most of the available modules: the API sends it without id, current version nor
     * dates. An installed one is sent like `mockModuleApiData()`.
     */
    protected function mockAvailableModuleApiData(array $override = []): array
    {
        $baseData = [
            'id'                       => null,
            'name'                     => 'accounting_export',
            'is_active'                => false,
            'current_version'          => null,
            'configurations'           => [],
            'type'                     => 'accounting',
            'version'                  => '1.0',
            'author'                   => 'Origami Marketplace',
            'display_name'             => 'Accounting Export',
            'description'              => 'Module for Accounting Export',
            'image'                    => 'https://example.com/accounting.png',
            'available_configurations' => [],
            'abilities'                => [],
            'created_at'               => null,
            'updated_at'               => null,
            'deleted_at'               => null,
        ];

        return [...$baseData, ...$override];
    }

    protected function mockAvailableModuleDto(array $override = []): AvailableModuleDto
    {
        return new AvailableModuleDto(Obj::fromArray($this->mockAvailableModuleApiData($override)));
    }

    protected function mockModuleApiData(array $override = []): array
    {
        $baseData = [
            'id'              => TestCase::unique(),
            'name'            => 'payment',
            'current_version' => '1.0.0',
            // Associative (not a list) : encoded as a JSON object, so it decodes back into a stdClass
            // to match ModuleDto's typed `object` properties.
            'configurations'           => ['is_enabled' => true],
            'type'                     => 'payment',
            'version'                  => '1.0.0',
            'author'                   => 'Origami',
            'display_name'             => 'Payment',
            'description'              => 'Payment module.',
            'image'                    => 'https://example.com/module.png',
            'available_configurations' => ['is_enabled' => true],
            'is_active'                => true,
            // A map of the abilities the module declares, sent as a JSON object (an empty one for most modules).
            'abilities'  => ['canTrackPackages' => false],
            'created_at' => '2024-05-12 16:12:56',
            'updated_at' => '2024-05-12 16:12:56',
        ];

        return [...$baseData, ...$override];
    }

    protected function mockModuleLogApiData(array $override = []): array
    {
        $baseData = [
            'id'   => TestCase::unique(),
            'type' => ModuleLogDtoTypeEnum::ERROR->value,
            // Associative (not a list) : encoded as a JSON object, so it decodes back into a stdClass.
            'log'        => ['message' => 'Unable to reach the PSP', 'order_id' => TestCase::unique()],
            'created_at' => '2024-05-12 16:12:56',
            'updated_at' => '2024-05-12 16:12:56',
        ];

        return [...$baseData, ...$override];
    }

    protected function mockModuleLogDto(array $override = []): ModuleLogDto
    {
        return new ModuleLogDto(Obj::fromArray($this->mockModuleLogApiData($override)));
    }

    protected function mockPaymentMethodRuleApiData(array $override = []): array
    {
        $baseData = [
            'id'             => TestCase::unique(),
            'module_id'      => TestCase::unique(),
            'payment_method' => 'PAYIN',
            // The amounts are sent as strings with 2 decimals.
            'min_amount'         => '100.00',
            'max_amount'         => null,
            'customer_group_ids' => [TestCase::unique()],
            'created_at'         => '2024-05-12 16:12:56',
            'updated_at'         => '2024-05-12 16:12:56',
        ];

        return [...$baseData, ...$override];
    }
}
