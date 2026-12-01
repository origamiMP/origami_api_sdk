<?php

namespace Tests\Unit\Traits\Dtos;

use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\ApiResponseDtoNotConstructableException;
use OrigamiMp\OrigamiApiSdk\Helpers\Support\Obj;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Fixtures\AmountsDtoFixture;
use Tests\TestCase;

/**
 * Behavior shared by every Dto with amounts, tested through a fixture (which adds nothing to it).
 */
class HasAmountsTest extends TestCase
{
    /**
     * An amount sent as a JSON number should be exposed as a string with its 2 decimals.
     */
    #[DataProvider('formatAmountProvider')]
    public function test_format_amount_case_1(int|float $apiAmount, string $expectedAmount): void
    {
        $dto = $this->makeFixture(['amount' => $apiAmount]);

        $this->assertSame($expectedAmount, $dto->amount);
    }

    public static function formatAmountProvider(): array
    {
        return [
            'int'              => [1234, '1234.00'],
            'one decimal'      => [1234.5, '1234.50'],
            'two decimals'     => [1234.56, '1234.56'],
            'zero'             => [0, '0.00'],
            'negative'         => [-12.3, '-12.30'],
            'no thousands sep' => [1234567.89, '1234567.89'],
        ];
    }

    /**
     * A null amount should make the Dto not constructable, rather than being exposed as `'0.00'`.
     */
    public function test_format_amount_case_2(): void
    {
        $this->assertThatExceptionWasThrown(
            fn () => $this->makeFixture(['amount' => null]),
            ApiResponseDtoNotConstructableException::class,
            "Could not assign data 'amount'",
        );
    }

    private function makeFixture(array $apiData): AmountsDtoFixture
    {
        return new AmountsDtoFixture(Obj::fromArray($apiData));
    }
}
