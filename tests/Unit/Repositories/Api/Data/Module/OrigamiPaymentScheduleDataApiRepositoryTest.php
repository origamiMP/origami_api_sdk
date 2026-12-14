<?php

namespace Tests\Unit\Repositories\Api\Data\Module;

use OrigamiMp\OrigamiApiSdk\Dtos\Module\PaymentScheduleListDto;
use OrigamiMp\OrigamiApiSdk\Dtos\Module\PaymentScheduleTranslationDto;
use OrigamiMp\OrigamiApiSdk\Enums\Dtos\Module\PaymentScheduleStepDtoTriggerTypeEnum;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\Module\ListPaymentScheduleRequestParamBag;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\Module\SyncPaymentSchedule\SyncPaymentScheduleParamBag;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\Module\SyncPaymentSchedule\SyncPaymentScheduleStepParamBag;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\Module\SyncPaymentSchedule\SyncPaymentScheduleTranslationParamBag;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\Module\SyncPaymentScheduleRequestParamBag;
use OrigamiMp\OrigamiApiSdk\Repositories\Api\Data\Module\OrigamiPaymentScheduleDataApiRepository;
use Tests\TestCase;

class OrigamiPaymentScheduleDataApiRepositoryTest extends TestCase
{
    /**
     * `GET modules/{id}/payment_schedules` answers a non-paginated list: each schedule should be read with its steps,
     * the percentage of the last one being null, and the translations the API includes by default.
     */
    public function test_list_case_1(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse(['data' => [
            $this->mockPaymentScheduleApiData([
                'id'           => 1,
                'translations' => ['data' => [$this->mockPaymentScheduleTranslationApiData(['name' => 'Payer en 2 fois'])]],
            ]),
            $this->mockPaymentScheduleApiData(['id' => 2, 'is_active' => false]),
        ]]));

        $paymentSchedules = (new OrigamiPaymentScheduleDataApiRepository($restClient))->list(42);

        $this->assertLastApiRequestWas('GET', 'modules/42/payment_schedules');
        $this->assertLastApiRequestQueryWas([]);
        $this->assertInstanceOf(PaymentScheduleListDto::class, $paymentSchedules);
        $this->assertSame([1, 2], $paymentSchedules->data->pluck('id')->all());
        $this->assertSame(['DEBIT_SCHEDULE_1', 'DEBIT_SCHEDULE_2'], $paymentSchedules->data->pluck('paymentMethod')->all());
        $this->assertSame([true, false], $paymentSchedules->data->pluck('isActive')->all());

        $paymentSchedule = $paymentSchedules->data->first();
        $this->assertSame([1, 2], $paymentSchedule->steps->pluck('position')->all());
        $this->assertSame(['30.00', null], $paymentSchedule->steps->pluck('percentage')->all());
        $this->assertSame(
            [PaymentScheduleStepDtoTriggerTypeEnum::STATE, PaymentScheduleStepDtoTriggerTypeEnum::DELAY],
            $paymentSchedule->steps->pluck('triggerType')->all(),
        );
        $this->assertSame([null, 30], $paymentSchedule->steps->pluck('delayDays')->all());
        $this->assertSame(['At state "Shipped"', '30 days after installment 1'], $paymentSchedule->steps->pluck('label')->all());
        $this->assertContainsOnlyInstancesOf(PaymentScheduleTranslationDto::class, $paymentSchedule->translations);
        $this->assertSame(['Payer en 2 fois'], $paymentSchedule->translations->pluck('name')->all());
    }

    /**
     * `GET modules/{id}/payment_schedules` should only send the available includes.
     */
    public function test_list_case_2(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse(['data' => [
            $this->mockPaymentScheduleApiData(['translations' => ['data' => [$this->mockPaymentScheduleTranslationApiData(['language_id' => 43])]]]),
        ]]));
        $paramBag = new ListPaymentScheduleRequestParamBag;
        $paramBag->setIncludes(['translations', 'module']);

        $paymentSchedules = (new OrigamiPaymentScheduleDataApiRepository($restClient))->list(42, $paramBag);

        $this->assertLastApiRequestWas('GET', 'modules/42/payment_schedules');
        $this->assertLastApiRequestQueryWas(['include' => ['translations']]);
        $this->assertInstanceOf(PaymentScheduleTranslationDto::class, $paymentSchedules->data->first()->translations->first());
        $this->assertSame(43, $paymentSchedules->data->first()->translations->first()->languageId);
    }

    /**
     * `GET modules/{id}/payment_schedules` for a module without schedules should give an empty list.
     */
    public function test_list_case_3(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse(['data' => []]));

        $paymentSchedules = (new OrigamiPaymentScheduleDataApiRepository($restClient))->list(42);

        $this->assertTrue($paymentSchedules->data->isEmpty());
    }

    /**
     * `PUT modules/{id}/payment_schedules` should send every schedule as JSON, a schedule to create without id and a
     * step without the properties of the other trigger type, and read the schedules saved.
     */
    public function test_sync_case_1(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse(['data' => [
            $this->mockPaymentScheduleApiData(['id' => 1]),
            $this->mockPaymentScheduleApiData(['id' => 2]),
        ]]));
        $translation = new SyncPaymentScheduleTranslationParamBag;
        $translation->languageId = 43;
        $translation->name = 'Payer en 2 fois';
        $firstStep = new SyncPaymentScheduleStepParamBag;
        $firstStep->percentage = '30.00';
        $firstStep->triggerType = PaymentScheduleStepDtoTriggerTypeEnum::STATE;
        $firstStep->stateId = 44;
        $lastStep = new SyncPaymentScheduleStepParamBag;
        $lastStep->percentage = null;
        $lastStep->triggerType = PaymentScheduleStepDtoTriggerTypeEnum::DELAY;
        $lastStep->delayDays = 30;
        $updatedSchedule = new SyncPaymentScheduleParamBag;
        $updatedSchedule->id = 1;
        $updatedSchedule->translations = [$translation];
        $updatedSchedule->isActive = true;
        $updatedSchedule->steps = [$firstStep, $lastStep];
        $createdSchedule = new SyncPaymentScheduleParamBag;
        $createdSchedule->translations = [$translation];
        $createdSchedule->isActive = false;
        $createdSchedule->steps = [$lastStep];
        $paramBag = new SyncPaymentScheduleRequestParamBag;
        $paramBag->schedules = [$updatedSchedule, $createdSchedule];

        $paymentSchedules = (new OrigamiPaymentScheduleDataApiRepository($restClient))->sync(42, $paramBag);

        $this->assertLastApiRequestWas('PUT', 'modules/42/payment_schedules');
        $this->assertLastApiRequestJsonWas(['schedules' => [
            [
                'id'           => 1,
                'translations' => [['language_id' => 43, 'name' => 'Payer en 2 fois']],
                'is_active'    => true,
                'steps'        => [
                    ['percentage' => '30.00', 'trigger_type' => 'state', 'state_id' => 44],
                    ['percentage' => null, 'trigger_type' => 'delay', 'delay_days' => 30],
                ],
            ],
            [
                'translations' => [['language_id' => 43, 'name' => 'Payer en 2 fois']],
                'is_active'    => false,
                'steps'        => [['percentage' => null, 'trigger_type' => 'delay', 'delay_days' => 30]],
            ],
        ]]);
        $this->assertInstanceOf(PaymentScheduleListDto::class, $paymentSchedules);
        $this->assertSame([1, 2], $paymentSchedules->data->pluck('id')->all());
    }

    /**
     * `PUT modules/{id}/payment_schedules` with an empty list should send it as such, so that the API deletes every
     * schedule of the module.
     */
    public function test_sync_case_2(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse(['data' => []]));
        $paramBag = new SyncPaymentScheduleRequestParamBag;
        $paramBag->schedules = [];

        $paymentSchedules = (new OrigamiPaymentScheduleDataApiRepository($restClient))->sync(42, $paramBag);

        $this->assertLastApiRequestJsonWas(['schedules' => []]);
        $this->assertTrue($paymentSchedules->data->isEmpty());
    }

    /**
     * `PUT modules/{id}/payment_schedules` should round the percentages half up to 2 decimals, the only precision the
     * API accepts.
     */
    public function test_sync_case_3(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse(['data' => [$this->mockPaymentScheduleApiData()]]));
        $step = new SyncPaymentScheduleStepParamBag;
        $step->percentage = '33.335';
        $step->triggerType = PaymentScheduleStepDtoTriggerTypeEnum::DELAY;
        $step->delayDays = 0;
        $schedule = new SyncPaymentScheduleParamBag;
        $schedule->steps = [$step];
        $paramBag = new SyncPaymentScheduleRequestParamBag;
        $paramBag->schedules = [$schedule];

        (new OrigamiPaymentScheduleDataApiRepository($restClient))->sync(42, $paramBag);

        $this->assertLastApiRequestJsonWas(['schedules' => [['steps' => [['percentage' => '33.34', 'trigger_type' => 'delay', 'delay_days' => 0]]]]]);
    }

    /**
     * `PUT modules/{id}/payment_schedules` should only send the available includes as query, next to the schedules.
     */
    public function test_sync_case_4(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse(['data' => [
            $this->mockPaymentScheduleApiData(['translations' => ['data' => [$this->mockPaymentScheduleTranslationApiData(['language_id' => 43])]]]),
        ]]));
        $paramBag = new SyncPaymentScheduleRequestParamBag;
        $paramBag->schedules = [];
        $paramBag->setIncludes(['translations', 'module']);

        $paymentSchedules = (new OrigamiPaymentScheduleDataApiRepository($restClient))->sync(42, $paramBag);

        $this->assertLastApiRequestQueryWas(['include' => ['translations']]);
        $this->assertLastApiRequestJsonWas(['schedules' => []]);
        $this->assertSame(43, $paymentSchedules->data->first()->translations->first()->languageId);
    }
}
