<?php

namespace OrigamiMp\OrigamiApiSdk\Enums\Dtos\Module;

enum PaymentScheduleStepDtoTriggerTypeEnum: string
{
    case STATE = 'state';
    case DELAY = 'delay';
}
