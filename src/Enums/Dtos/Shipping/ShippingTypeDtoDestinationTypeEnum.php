<?php

namespace OrigamiMp\OrigamiApiSdk\Enums\Dtos\Shipping;

enum ShippingTypeDtoDestinationTypeEnum: string
{
    case CUSTOMER_ADDRESS = 'customer_address';

    case PICKUP_POINT = 'pickup_point';

    case LOCKER = 'locker';
}
