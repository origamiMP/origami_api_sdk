<?php

namespace OrigamiMp\OrigamiApiSdk\Dtos\Module;

use OrigamiMp\OrigamiApiSdk\Dtos\ApiResponseDto;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\ApiResponseDtoNotConstructableException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\Module\PaymentScheduleTranslationDtoNotConstructableException;

class PaymentScheduleTranslationDto extends ApiResponseDto
{
    public string $name;

    public bool $default;

    public string $locale;

    public int $languageId;

    protected function getDefaultDataStructureToProperties(): array
    {
        return [
            'name'        => 'name',
            'default'     => 'default',
            'locale'      => 'locale',
            'language_id' => 'languageId',
        ];
    }

    protected static function getDefaultNotConstructableException(
        string $msg,
        ?\Throwable $previous = null,
    ): ApiResponseDtoNotConstructableException {
        return new PaymentScheduleTranslationDtoNotConstructableException($msg, previous: $previous);
    }
}
