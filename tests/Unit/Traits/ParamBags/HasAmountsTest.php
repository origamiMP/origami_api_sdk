<?php

namespace Tests\Unit\Traits\ParamBags;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Fixtures\AmountsParamBagFixture;
use Tests\TestCase;

/**
 * Behavior shared by every param bag with amounts, tested through a fixture (which adds nothing to it).
 */
class HasAmountsTest extends TestCase
{
    /**
     * An amount should be sent with 2 decimals, rounded half up when it has more.
     */
    #[DataProvider('roundAmountProvider')]
    public function test_round_amount_case_1(string $amount, string $expectedAmount): void
    {
        $roundedAmount = (new AmountsParamBagFixture)->roundAmount($amount);

        $this->assertSame($expectedAmount, $roundedAmount);
    }

    public static function roundAmountProvider(): array
    {
        return [
            'no decimals'        => ['100', '100.00'],
            'two decimals'       => ['500.50', '500.50'],
            'rounded down'       => ['0.314', '0.31'],
            'rounded half up'    => ['0.315', '0.32'],
            'rounded to integer' => ['99.999', '100.00'],
        ];
    }

    /**
     * A null amount should stay null.
     */
    public function test_round_amount_case_2(): void
    {
        $roundedAmount = (new AmountsParamBagFixture)->roundAmount(null);

        $this->assertNull($roundedAmount);
    }

    /**
     * A value that is not a number should be returned as is, for the API to refuse it.
     */
    public function test_round_amount_case_3(): void
    {
        $roundedAmount = (new AmountsParamBagFixture)->roundAmount('12,50');

        $this->assertSame('12,50', $roundedAmount);
    }
}
