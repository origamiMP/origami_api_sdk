<?php

namespace Tests\Unit\Dtos\Module;

use OrigamiMp\OrigamiApiSdk\Enums\Dtos\Module\PaymentScheduleStepDtoTriggerTypeEnum;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\Module\PaymentScheduleStepDtoNotConstructableException;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PaymentScheduleStepDtoTest extends TestCase
{
    /**
     * Each trigger type the API sends should be read as its enum case.
     */
    #[DataProvider('triggerTypeProvider')]
    public function test_trigger_type_case_1(string $triggerType, PaymentScheduleStepDtoTriggerTypeEnum $expected): void
    {
        $step = $this->mockPaymentScheduleStepDto(['trigger_type' => $triggerType]);

        $this->assertSame($expected, $step->triggerType);
    }

    public static function triggerTypeProvider(): array
    {
        return [
            'state' => ['state', PaymentScheduleStepDtoTriggerTypeEnum::STATE],
            'delay' => ['delay', PaymentScheduleStepDtoTriggerTypeEnum::DELAY],
        ];
    }

    /**
     * A trigger type unknown to the SDK should make the step not constructable.
     */
    public function test_trigger_type_case_2(): void
    {
        $this->assertThatExceptionWasThrown(
            fn () => $this->mockPaymentScheduleStepDto(['trigger_type' => 'manual']),
            PaymentScheduleStepDtoNotConstructableException::class,
            '[PaymentScheduleStepDto]',
        );
    }
}
