<?php

namespace OrigamiMp\OrigamiApiSdk\Enums\Error;

enum OrigamiApiErrorCodeEnum: string
{
    case UNAUTHORIZED = '030101';
    case SERVICE_CUSTOMER_ALREADY_BOOKED = '130042';
    case REVIEW_NOT_PENDING = '130105';
    case RESOURCE_TAKEN = '130108';
    case SELLER_ALREADY_PRESENT = '130109';
    case RESOURCE_BOOKED = '130110';
    case BOOKINGS_CANNOT_FOLLOW = '130111';
    case FORM_IN_USE = '140003';
    case FORM_DEFINITION_INVALID = '140011';
}
