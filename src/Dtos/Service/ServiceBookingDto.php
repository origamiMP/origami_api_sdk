<?php

namespace OrigamiMp\OrigamiApiSdk\Dtos\Service;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use OrigamiMp\OrigamiApiSdk\Dtos\ApiResponseDto;
use OrigamiMp\OrigamiApiSdk\Dtos\Product\ProductDto;
use OrigamiMp\OrigamiApiSdk\Dtos\Product\ProductOfferDto;
use OrigamiMp\OrigamiApiSdk\Dtos\Workflow\StateDto;
use OrigamiMp\OrigamiApiSdk\Enums\Dtos\Service\ServiceBookingDtoFeeTypeEnum;
use OrigamiMp\OrigamiApiSdk\Enums\Dtos\Service\ServiceBookingDtoOriginEnum;
use OrigamiMp\OrigamiApiSdk\Enums\Dtos\Service\ServiceBookingDtoStatusEnum;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\ApiResponseDtoNotConstructableException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\Service\ServiceBookingDtoNotConstructableException;
use OrigamiMp\OrigamiApiSdk\Traits\Dtos\HasIncludes;
use OrigamiMp\OrigamiApiSdk\Traits\Dtos\HasTimestamps;

class ServiceBookingDto extends ApiResponseDto
{
    use HasIncludes, HasTimestamps;

    public int $id;

    public ?int $serviceSlotId;

    /** Null when the offer is gone. */
    public ?int $productOfferId;

    public ?int $servicePlanningId;

    public int $sellerId;

    public int $productId;

    public string $timezone;

    /** Wall-clock time in `$timezone`. */
    public Carbon $startsAt;

    /** Wall-clock time in `$timezone`. */
    public Carbon $endsAt;

    public ?int $orderLineId;

    public ?int $userId;

    public ?string $reference;

    public int $quantity;

    public ?Carbon $startsOn;

    public ?Carbon $endsOn;

    public ServiceBookingDtoStatusEnum $status;

    public ?int $stateId;

    /** Null while the booking is a cart. */
    public ?Carbon $confirmedAt;

    /** The price and the conditions below are null until the booking is confirmed. */
    public ?string $unitPriceTaxInc;

    public ?int $freeCancellationHours;

    public ?ServiceBookingDtoFeeTypeEnum $lateCancellationFeeType;

    public ?string $lateCancellationFeeValue;

    public ?ServiceBookingDtoFeeTypeEnum $noShowFeeType;

    public ?string $noShowFeeValue;

    public ?string $noShowFeeAmount;

    public ?ServiceBookingDtoOriginEnum $origin;

    public ?string $originDetail;

    public ?string $lateCancellationFeeAmount;

    // What chargeFee() would charge, null when nothing is left to charge.
    public ?string $feeToCharge;

    public ?Carbon $holdExpiresAt;

    /** Null when not included, when the booking, over a range of days, has none, or when the slot is gone. */
    public ?ServiceSlotDto $slot = null;

    /** Null when not included, or when the offer is gone. */
    public ?ProductOfferDto $offer = null;

    /** Null when not included, when the current user may not see it, or when the booking has none. */
    public ?ServiceBookingCustomerDto $customer = null;

    /** Null when not included, or when the booking has none. */
    public ?ServiceBookingSellerDto $seller = null;

    /** Null when not included, or when the booking has none. */
    public ?StateDto $state = null;

    /**
     * The states the current user can move the booking to. May be undefined if the corresponding data was not included.
     *
     * @var Collection<int, StateDto>
     */
    public Collection $availableStates;

    /**
     * The slots of a booking over a range of days. May be undefined if the corresponding data was not included.
     *
     * @var Collection<int, ServiceSlotDto>
     */
    public Collection $rangeSlots;

    /** Null when not included, or when the booking has none. */
    public ?ServiceBookingOrderDto $order = null;

    /** Null when not included, or when the planning is gone. */
    public ?ServicePlanningDto $planning = null;

    /** Null when not included, or when the product is gone. */
    public ?ProductDto $product = null;

    public static function getAvailableIncludes(): array
    {
        return [
            'slot'             => ServiceSlotDto::class,
            'offer'            => ProductOfferDto::class,
            'rangeSlots'       => ServiceSlotDto::class,
            'customer'         => ServiceBookingCustomerDto::class,
            'seller'           => ServiceBookingSellerDto::class,
            'state'            => StateDto::class,
            'available_states' => StateDto::class,
            'order'            => ServiceBookingOrderDto::class,
            // 'site',
            'planning' => ServicePlanningDto::class,
            'product'  => ProductDto::class,
        ];
    }

    protected function getDefaultDataStructureToProperties(): array
    {
        return [
            'id'                           => 'id',
            'service_slot_id'              => 'serviceSlotId',
            'product_offer_id'             => 'productOfferId',
            'service_planning_id'          => 'servicePlanningId',
            'seller_id'                    => 'sellerId',
            'product_id'                   => 'productId',
            'timezone'                     => 'timezone',
            'starts_at'                    => fn (string $startsAt) => $this->startsAt = Carbon::parse($startsAt),
            'ends_at'                      => fn (string $endsAt) => $this->endsAt = Carbon::parse($endsAt),
            'order_line_id'                => 'orderLineId',
            'user_id'                      => 'userId',
            'reference'                    => 'reference',
            'quantity'                     => 'quantity',
            'starts_on'                    => fn (?string $startsOn) => $this->startsOn = is_null($startsOn) ? null : Carbon::parse($startsOn),
            'ends_on'                      => fn (?string $endsOn) => $this->endsOn = is_null($endsOn) ? null : Carbon::parse($endsOn),
            'status'                       => fn ($status) => $this->status = ServiceBookingDtoStatusEnum::from($status),
            'state_id'                     => 'stateId',
            'confirmed_at'                 => fn (?string $confirmedAt) => $this->confirmedAt = is_null($confirmedAt) ? null : Carbon::parse($confirmedAt),
            'unit_price_tax_inc'           => 'unitPriceTaxInc',
            'free_cancellation_hours'      => 'freeCancellationHours',
            'late_cancellation_fee_type'   => fn (?string $type) => $this->lateCancellationFeeType = is_null($type) ? null : ServiceBookingDtoFeeTypeEnum::from($type),
            'late_cancellation_fee_value'  => 'lateCancellationFeeValue',
            'no_show_fee_type'             => fn (?string $type) => $this->noShowFeeType = is_null($type) ? null : ServiceBookingDtoFeeTypeEnum::from($type),
            'no_show_fee_value'            => 'noShowFeeValue',
            'no_show_fee_amount'           => 'noShowFeeAmount',
            'origin'                       => fn (?string $origin) => $this->origin = is_null($origin) ? null : ServiceBookingDtoOriginEnum::from($origin),
            'origin_detail'                => 'originDetail',
            'late_cancellation_fee_amount' => 'lateCancellationFeeAmount',
            'fee_to_charge'                => 'feeToCharge',
            'hold_expires_at'              => fn (?string $holdExpiresAt) => $this->holdExpiresAt = is_null($holdExpiresAt) ? null : Carbon::parse($holdExpiresAt),
            ...$this->getTimestampsAsDataStructureToProperties(),
            'slot'             => fn (object $slot) => $this->slot = $this->makeIncluded($slot, ServiceSlotDto::class),
            'offer'            => fn (object $offer) => $this->offer = $this->makeIncluded($offer, ProductOfferDto::class),
            'customer'         => fn (object $customer) => $this->customer = $this->makeIncluded($customer, ServiceBookingCustomerDto::class),
            'seller'           => fn (object $seller) => $this->seller = $this->makeIncluded($seller, ServiceBookingSellerDto::class),
            'state'            => fn (object $state) => $this->state = $this->makeIncluded($state, StateDto::class),
            'rangeSlots'       => fn (object $rangeSlots) => $this->rangeSlots = $this->collectIncluded($rangeSlots, ServiceSlotDto::class),
            'available_states' => fn (object $states) => $this->availableStates = $this->collectIncluded($states, StateDto::class),
            'order'            => fn (object $order) => $this->order = $this->makeIncluded($order, ServiceBookingOrderDto::class),
            'planning'         => fn (object $planning) => $this->planning = $this->makeIncluded($planning, ServicePlanningDto::class),
            'product'          => fn (object $product) => $this->product = $this->makeIncluded($product, ProductDto::class),
        ];
    }

    protected static function getDefaultNotConstructableException(
        string $msg,
        ?\Throwable $previous = null,
    ): ApiResponseDtoNotConstructableException {
        return new ServiceBookingDtoNotConstructableException($msg, previous: $previous);
    }
}
