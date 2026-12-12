<?php

namespace Tests\Unit\Repositories\Api\Data\Payment;

use OrigamiMp\OrigamiApiSdk\ParamBags\Data\Payment\CancelTerminalPaymentRequestParamBag;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\Payment\CollectTerminalPaymentRequestParamBag;
use OrigamiMp\OrigamiApiSdk\Repositories\Api\Data\Payment\OrigamiTerminalPaymentDataApiRepository;
use Tests\TestCase;

class OrigamiTerminalPaymentDataApiRepositoryTest extends TestCase
{
    public function test_status_case_1(): void
    {
        $base = ['currency' => 'EUR', 'available' => '40.00', 'readers' => ['reader-1'], 'whole_order' => true, 'order_has_guarantee' => true, 'pending' => false];
        $paid = ['id' => 11, 'state' => 'SUCCESS', 'amount' => '20.00', 'reader' => 'reader-1', 'can_cancel' => false];
        $client = $this->mockDataRestClientReturning($this->jsonResponse(['data' => $base + ['last_payment' => null]]), $this->jsonResponse(['data' => $base + ['last_payment' => $paid]]));
        $terminal = new OrigamiTerminalPaymentDataApiRepository($client);
        $this->assertNull($terminal->getStatus(9)->lastPayment);
        $this->assertLastApiRequestWas('GET', 'modules/stripe/terminal/orders/9');
        $this->assertSame('20.00', $terminal->getStatus(9, 8)->lastPayment->amount);
        $this->assertLastApiRequestWas('GET', 'modules/stripe/terminal/orders/9/8');
    }

    public function test_collect_case_1(): void
    {
        $terminal = new OrigamiTerminalPaymentDataApiRepository($this->mockDataRestClientReturning($this->jsonResponse(['data' => ['id' => 12]])));
        $params = new CollectTerminalPaymentRequestParamBag;
        $params->reader = 'reader-1';
        $params->previousPaymentId = 11;
        $params->amount = '10.047';
        $params->currency = 'EUR';
        $this->assertSame(12, $terminal->collect(9, 8, $params));
        $this->assertLastApiRequestWas('POST', 'modules/stripe/terminal/orders/9/8');
        $this->assertLastApiRequestJsonWas(['reader' => 'reader-1', 'previous_payment_id' => 11, 'amount' => '10.05', 'currency' => 'EUR']);
    }

    public function test_cancel_case_1(): void
    {
        $terminal = new OrigamiTerminalPaymentDataApiRepository($this->mockDataRestClientReturning($this->jsonResponse(['data' => ['state' => 'SUCCESS']])));
        $params = new CancelTerminalPaymentRequestParamBag;
        $params->orderId = 9;
        $this->assertSame('SUCCESS', $terminal->cancel(12, $params));
        $this->assertLastApiRequestWas('POST', 'modules/stripe/terminal/payments/12/cancel');
        $this->assertLastApiRequestJsonWas(['order_id' => 9]);
    }
}
