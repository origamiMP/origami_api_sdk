<?php

namespace Tests\Unit\Dtos\Module;

use Tests\TestCase;

class AvailableModuleDtoTest extends TestCase
{
    /**
     * A module the API sends without id is not installed: it should be read without id nor current version.
     */
    public function test_is_installed_case_1(): void
    {
        $module = $this->mockAvailableModuleDto();

        $this->assertFalse($module->isInstalled());
        $this->assertNull($module->id);
        $this->assertNull($module->currentVersion);
    }

    public function test_is_installed_case_2(): void
    {
        $module = $this->mockAvailableModuleDto(['id' => 42, 'current_version' => '1.0']);

        $this->assertTrue($module->isInstalled());
        $this->assertSame(42, $module->id);
        $this->assertSame('1.0', $module->currentVersion);
    }
}
