<?php

namespace OrigamiMp\OrigamiApiSdk\Dtos\Module;

use Illuminate\Support\Collection;
use OrigamiMp\OrigamiApiSdk\Dtos\ApiResponseDto;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\ApiResponseDtoNotConstructableException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\Module\PaymentScheduleDtoNotConstructableException;
use OrigamiMp\OrigamiApiSdk\Traits\Dtos\HasIncludes;
use OrigamiMp\OrigamiApiSdk\Traits\Dtos\HasTimestamps;

class PaymentScheduleDto extends ApiResponseDto
{
    use HasIncludes, HasTimestamps;

    public int $id;

    public int $moduleId;

    /** The payment method offered to the customers for this schedule (`DEBIT_SCHEDULE_{id}`). */
    public string $paymentMethod;

    public bool $isActive;

    /** @var Collection<int, PaymentScheduleStepDto> */
    public Collection $steps;

    /**
     * May be undefined if the corresponding data was not included.
     *
     * @var Collection<int, PaymentScheduleTranslationDto>
     */
    public Collection $translations;

    public static function getAvailableIncludes(): array
    {
        return [
            'translations' => PaymentScheduleTranslationDto::class,
        ];
    }

    protected function getDefaultDataStructureToProperties(): array
    {
        return [
            'id'             => 'id',
            'module_id'      => 'moduleId',
            'payment_method' => 'paymentMethod',
            'is_active'      => 'isActive',
            'steps'          => fn ($steps) => $this->initSteps($steps),
            'translations'   => fn (object $translations) => $this->translations = $this->collectIncluded($translations, PaymentScheduleTranslationDto::class),
            ...$this->getTimestampsAsDataStructureToProperties(),
        ];
    }

    protected static function getDefaultNotConstructableException(
        string $msg,
        ?\Throwable $previous = null,
    ): ApiResponseDtoNotConstructableException {
        return new PaymentScheduleDtoNotConstructableException($msg, previous: $previous);
    }

    protected function initSteps(array $steps): void
    {
        $this->steps = collect($steps)->map(fn ($step) => new PaymentScheduleStepDto($step));
    }
}
