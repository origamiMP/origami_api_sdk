<?php

namespace Tests\Unit\Dtos\Service;

use OrigamiMp\OrigamiApiSdk\Dtos\Service\ServiceSlotDto;
use OrigamiMp\OrigamiApiSdk\Enums\Dtos\Service\ServiceBookingDtoFeeTypeEnum;
use Tests\TestCase;

class ServiceBookingDtoTest extends TestCase
{
    /**
     * A booking without slot, offer, customer, seller, state nor order: the API leaves out an include without item, so
     * they should be null.
     */
    public function test_includes_case_1(): void
    {
        $booking = $this->mockServiceBookingDto();

        $this->assertNull($booking->slot);
        $this->assertNull($booking->offer);
        $this->assertNull($booking->customer);
        $this->assertNull($booking->seller);
        $this->assertNull($booking->state);
        $this->assertNull($booking->order);
        $this->assertFalse(isset($booking->rangeSlots));
    }

    /**
     * The fee left to charge should be read.
     */
    public function test_fee_to_charge_case_1(): void
    {
        $this->assertSame('15.30', $this->mockServiceBookingDto()->feeToCharge);
    }

    /**
     * The slots of a booking over a range of days should be read.
     */
    public function test_range_slots_case_1(): void
    {
        $booking = $this->mockServiceBookingDto(['rangeSlots' => ['data' => [$this->mockServiceSlotApiData(['id' => 7]), $this->mockServiceSlotApiData(['id' => 8])]]]);

        $this->assertContainsOnlyInstancesOf(ServiceSlotDto::class, $booking->rangeSlots);
        $this->assertSame([7, 8], $booking->rangeSlots->pluck('id')->all());
    }

    /**
     * The customer should keep its email and the one of its user null when the current user may not see them.
     */
    public function test_customer_case_1(): void
    {
        $booking = $this->mockServiceBookingDto(['customer' => ['data' => $this->mockServiceBookingCustomerApiData([
            'email' => null,
            'user'  => ['id' => 4, 'name' => 'Jane Doe', 'email' => null],
        ])]]);

        $this->assertNull($booking->customer->email);
        $this->assertNull($booking->customer->user->email);
        $this->assertSame('Jane Doe', $booking->customer->user->name);
    }

    /**
     * What the booking agreed on should be read: its planning, seller, product and time, then from its confirmation its
     * price and conditions.
     */
    public function test_agreed_case_1(): void
    {
        $booking = $this->mockServiceBookingDto([
            'service_planning_id'         => 42,
            'seller_id'                   => 43,
            'product_id'                  => 44,
            'timezone'                    => 'Europe/Paris',
            'starts_at'                   => '2024-05-12 10:00:00',
            'ends_at'                     => '2024-05-12 11:00:00',
            'confirmed_at'                => '2024-05-12T16:12:56.000000Z',
            'unit_price_tax_inc'          => '75.000000',
            'free_cancellation_hours'     => 24,
            'late_cancellation_fee_type'  => ServiceBookingDtoFeeTypeEnum::PERCENTAGE->value,
            'late_cancellation_fee_value' => '50.00',
            'no_show_fee_type'            => ServiceBookingDtoFeeTypeEnum::FLAT->value,
            'no_show_fee_value'           => '15.30',
        ]);

        $this->assertSame(42, $booking->servicePlanningId);
        $this->assertSame(43, $booking->sellerId);
        $this->assertSame(44, $booking->productId);
        $this->assertSame('Europe/Paris', $booking->timezone);
        $this->assertSame('2024-05-12 10:00:00', $booking->startsAt->toDateTimeString());
        $this->assertSame('2024-05-12 11:00:00', $booking->endsAt->toDateTimeString());
        $this->assertSame('2024-05-12 16:12:56', $booking->confirmedAt->toDateTimeString());
        $this->assertSame('75.000000', $booking->unitPriceTaxInc);
        $this->assertSame(24, $booking->freeCancellationHours);
        $this->assertSame(ServiceBookingDtoFeeTypeEnum::PERCENTAGE, $booking->lateCancellationFeeType);
        $this->assertSame('50.00', $booking->lateCancellationFeeValue);
        $this->assertSame(ServiceBookingDtoFeeTypeEnum::FLAT, $booking->noShowFeeType);
        $this->assertSame('15.30', $booking->noShowFeeValue);
    }

    /**
     * A booking whose slot and offer are gone should still be read, with its own copy of what was agreed.
     */
    public function test_agreed_case_2(): void
    {
        $booking = $this->mockServiceBookingDto(['service_slot_id' => null, 'product_offer_id' => null, 'seller_id' => 43]);

        $this->assertNull($booking->serviceSlotId);
        $this->assertNull($booking->productOfferId);
        $this->assertSame(43, $booking->sellerId);
    }

    /**
     * A booking imported from another tool has no planning: it should still be read.
     */
    public function test_agreed_case_3(): void
    {
        $booking = $this->mockServiceBookingDto(['service_planning_id' => null]);

        $this->assertNull($booking->servicePlanningId);
    }
}
