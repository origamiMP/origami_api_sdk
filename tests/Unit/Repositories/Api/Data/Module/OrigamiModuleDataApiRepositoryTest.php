<?php

namespace Tests\Unit\Repositories\Api\Data\Module;

use OrigamiMp\OrigamiApiSdk\Dtos\Module\AvailableModuleListDto;
use OrigamiMp\OrigamiApiSdk\Dtos\Module\AvailablePaymentMethodListDto;
use OrigamiMp\OrigamiApiSdk\Dtos\Module\ModuleDto;
use OrigamiMp\OrigamiApiSdk\Dtos\Module\ModuleListDto;
use OrigamiMp\OrigamiApiSdk\Dtos\Module\ModuleLogDto;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\Module\CreateModuleRequestParamBag;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\Module\GetAvailableModuleRequestParamBag;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\Module\GetModuleRequestParamBag;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\Module\ListModuleRequestParamBag;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\Module\UpdateModuleRequestParamBag;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\Module\UpdatePrestashopModuleRequestParamBag;
use OrigamiMp\OrigamiApiSdk\Repositories\Api\Data\Module\OrigamiModuleDataApiRepository;
use Tests\TestCase;

class OrigamiModuleDataApiRepositoryTest extends TestCase
{
    /**
     * `GET modules` answers a non-paginated list: each of its items should be read as a module.
     */
    public function test_list_case_1(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse(['data' => [
            $this->mockModuleApiData(['name' => 'payment']),
            $this->mockModuleApiData(['name' => 'shipping', 'is_active' => false]),
        ]]));

        $modules = (new OrigamiModuleDataApiRepository($restClient))->list(new ListModuleRequestParamBag);

        $this->assertLastApiRequestWas('GET', 'modules');
        $this->assertInstanceOf(ModuleListDto::class, $modules);
        $this->assertSame(['payment', 'shipping'], $modules->data->pluck('name')->all());
        $this->assertSame([true, false], $modules->data->pluck('isActive')->all());
    }

    /**
     * `GET modules` should be callable without param bag, then sending no query.
     */
    public function test_list_case_2(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse(['data' => [$this->mockModuleApiData(['id' => 42])]]));

        $modules = (new OrigamiModuleDataApiRepository($restClient))->list();

        $this->assertLastApiRequestWas('GET', 'modules');
        $this->assertLastApiRequestQueryWas([]);
        $this->assertInstanceOf(ModuleListDto::class, $modules);
        $this->assertSame(42, $modules->data->first()->id);
    }

    /**
     * `GET modules` sends a seller or a customer their configurations as empty JSON lists: they should be read as
     * empty objects.
     */
    public function test_list_case_3(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse(['data' => [$this->mockModuleApiData([
            'configurations'           => [],
            'available_configurations' => [],
        ])]]));

        $modules = (new OrigamiModuleDataApiRepository($restClient))->list();

        $this->assertInstanceOf(ModuleListDto::class, $modules);
        $this->assertEquals((object) [], $modules->data->first()->configurations);
        $this->assertEquals((object) [], $modules->data->first()->availableConfigurations);
    }

    /**
     * `GET modules` should only send the available includes, and read the logs of each module.
     */
    public function test_list_case_4(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse(['data' => [
            $this->mockModuleApiData(['logs' => ['data' => [$this->mockModuleLogApiData(['id' => 42])]]]),
        ]]));
        $paramBag = new ListModuleRequestParamBag;
        $paramBag->setIncludes(['logs', 'webhooks']);

        $modules = (new OrigamiModuleDataApiRepository($restClient))->list($paramBag);

        $this->assertLastApiRequestWas('GET', 'modules');
        $this->assertLastApiRequestQueryWas(['include' => ['logs']]);
        $this->assertInstanceOf(ModuleListDto::class, $modules);
        $this->assertContainsOnlyInstancesOf(ModuleLogDto::class, $modules->data->first()->logs);
        $this->assertSame([42], $modules->data->first()->logs->pluck('id')->all());
    }

    /**
     * `GET modules/{id}` should read the module from the `data` key of the response.
     */
    public function test_get_case_1(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse(['data' => $this->mockModuleApiData(['id' => 42])]));

        $module = (new OrigamiModuleDataApiRepository($restClient))->get(42, new GetModuleRequestParamBag);

        $this->assertLastApiRequestWas('GET', 'modules/42');
        $this->assertInstanceOf(ModuleDto::class, $module);
        $this->assertSame(42, $module->id);
        $this->assertSame(['canTrackPackages' => false], $module->abilities);
        $this->assertFalse(isset($module->logs));
    }

    /**
     * `GET modules/{id}` for a module declaring no ability, sent as an empty JSON object, should give an empty map.
     */
    public function test_get_case_4(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse(['data' => $this->mockModuleApiData(['abilities' => (object) []])]));

        $module = (new OrigamiModuleDataApiRepository($restClient))->get(42);

        $this->assertSame([], $module->abilities);
    }

    /**
     * `GET modules/{id}` should be callable without param bag, then sending no query.
     */
    public function test_get_case_2(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse(['data' => $this->mockModuleApiData(['id' => 42])]));

        $module = (new OrigamiModuleDataApiRepository($restClient))->get(42);

        $this->assertLastApiRequestWas('GET', 'modules/42');
        $this->assertLastApiRequestQueryWas([]);
        $this->assertSame(42, $module->id);
    }

    /**
     * `GET modules/{id}` should only send the available includes (`webhooks` has no DTO yet), and read the logs.
     */
    public function test_get_case_3(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse(['data' => $this->mockModuleApiData([
            'logs' => ['data' => [$this->mockModuleLogApiData(['id' => 42]), $this->mockModuleLogApiData(['id' => 43])]],
        ])]));
        $paramBag = new GetModuleRequestParamBag;
        $paramBag->setIncludes(['logs', 'webhooks']);

        $module = (new OrigamiModuleDataApiRepository($restClient))->get(42, $paramBag);

        $this->assertLastApiRequestWas('GET', 'modules/42');
        $this->assertLastApiRequestQueryWas(['include' => ['logs']]);
        $this->assertContainsOnlyInstancesOf(ModuleLogDto::class, $module->logs);
        $this->assertSame([42, 43], $module->logs->pluck('id')->all());
    }

    /**
     * `POST modules` should send the name and the configurations as JSON, and read the installed module from the
     * `data` key of the response.
     */
    public function test_create_case_1(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse(['data' => $this->mockModuleApiData([
            'id'   => 42,
            'name' => 'send_cloud',
        ])], 201));
        $paramBag = new CreateModuleRequestParamBag;
        $paramBag->name = 'send_cloud';
        $paramBag->configurations = ['user' => 'john@doe.com', 'eligible_states' => [12, 13]];

        $module = (new OrigamiModuleDataApiRepository($restClient))->create($paramBag);

        $this->assertLastApiRequestWas('POST', 'modules');
        $this->assertLastApiRequestJsonWas([
            'name'           => 'send_cloud',
            'configurations' => ['user' => 'john@doe.com', 'eligible_states' => [12, 13]],
        ]);
        $this->assertInstanceOf(ModuleDto::class, $module);
        $this->assertSame(42, $module->id);
        $this->assertSame('send_cloud', $module->name);
    }

    /**
     * `POST modules` should not send configurations left unset, for a module without configuration.
     */
    public function test_create_case_2(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse(['data' => $this->mockModuleApiData(['id' => 42])], 201));
        $paramBag = new CreateModuleRequestParamBag;
        $paramBag->name = 'accounting_export';

        $module = (new OrigamiModuleDataApiRepository($restClient))->create($paramBag);

        $this->assertLastApiRequestWas('POST', 'modules');
        $this->assertLastApiRequestJsonWas(['name' => 'accounting_export']);
        $this->assertSame(42, $module->id);
    }

    /**
     * `POST modules` should only send the available includes as query, along with the module as JSON, and read the
     * logs.
     */
    public function test_create_case_3(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse(['data' => $this->mockModuleApiData([
            'logs' => ['data' => [$this->mockModuleLogApiData(['id' => 42])]],
        ])], 201));
        $paramBag = new CreateModuleRequestParamBag;
        $paramBag->name = 'send_cloud';
        $paramBag->setIncludes(['logs', 'webhooks']);

        $module = (new OrigamiModuleDataApiRepository($restClient))->create($paramBag);

        $this->assertLastApiRequestWas('POST', 'modules');
        $this->assertLastApiRequestQueryWas(['include' => ['logs']]);
        $this->assertLastApiRequestJsonWas(['name' => 'send_cloud']);
        $this->assertContainsOnlyInstancesOf(ModuleLogDto::class, $module->logs);
        $this->assertSame([42], $module->logs->pluck('id')->all());
    }

    /**
     * `PATCH modules/{id}` should send the configurations as JSON, nested ones included.
     */
    public function test_update_case_1(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->emptyResponse());
        $paramBag = new UpdateModuleRequestParamBag;
        $paramBag->configurations = [
            'api_url'         => 'https://example.com/api',
            'payment_methods' => ['PAYIN', 'DEBIT_AGREEMENT'],
            'PAYIN'           => ['customer_group_id' => [1, 2]],
        ];

        (new OrigamiModuleDataApiRepository($restClient))->update(42, $paramBag);

        $this->assertLastApiRequestWas('PATCH', 'modules/42');
        $this->assertLastApiRequestJsonWas(['configurations' => [
            'api_url'         => 'https://example.com/api',
            'payment_methods' => ['PAYIN', 'DEBIT_AGREEMENT'],
            'PAYIN'           => ['customer_group_id' => [1, 2]],
        ]]);
    }

    /**
     * `PATCH modules/{id}` should send an emptied multiple field as an empty list, so that the API clears it.
     */
    public function test_update_case_2(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->emptyResponse());
        $paramBag = new UpdateModuleRequestParamBag;
        $paramBag->configurations = ['payment_methods' => []];

        (new OrigamiModuleDataApiRepository($restClient))->update(42, $paramBag);

        $this->assertLastApiRequestWas('PATCH', 'modules/42');
        $this->assertLastApiRequestJsonWas(['configurations' => ['payment_methods' => []]]);
    }

    /**
     * `PATCH modules/{id}` should send the id of the PrestaShop shop to update next to its configurations.
     */
    public function test_update_case_3(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->emptyResponse());
        $paramBag = new UpdatePrestashopModuleRequestParamBag;
        $paramBag->shopId = 7;
        $paramBag->configurations = ['api_url' => 'https://example.com/api'];

        (new OrigamiModuleDataApiRepository($restClient))->update(42, $paramBag);

        $this->assertLastApiRequestWas('PATCH', 'modules/42');
        $this->assertLastApiRequestJsonWas([
            'configurations' => ['api_url' => 'https://example.com/api'],
            'shop_id'        => 7,
        ]);
    }

    /**
     * `PATCH modules/{id}` should tell the API to connect a new PrestaShop shop with the configurations.
     */
    public function test_update_case_4(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->emptyResponse());
        $paramBag = new UpdatePrestashopModuleRequestParamBag;
        $paramBag->newPrestashop = true;
        $paramBag->configurations = ['api_url' => 'https://example.com/api'];

        (new OrigamiModuleDataApiRepository($restClient))->update(42, $paramBag);

        $this->assertLastApiRequestWas('PATCH', 'modules/42');
        $this->assertLastApiRequestJsonWas([
            'configurations' => ['api_url' => 'https://example.com/api'],
            'new_prestashop' => true,
        ]);
    }

    public function test_delete_case_1(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->emptyResponse());

        (new OrigamiModuleDataApiRepository($restClient))->delete(42);

        $this->assertLastApiRequestWas('DELETE', 'modules/42');
        $this->assertLastApiRequestHadNoBody();
    }

    /**
     * `GET modules/available` answers a non-paginated list of the modules, installed or not: each item should be
     * read as an available module, with or without id.
     */
    public function test_get_available_case_1(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse(['data' => [
            $this->mockAvailableModuleApiData(['name' => 'accounting_export']),
            $this->mockAvailableModuleApiData([
                'id'              => 42,
                'name'            => 'send_cloud',
                'current_version' => '1.0',
                'is_active'       => true,
                'abilities'       => ['canTrackPackages' => true],
            ]),
        ]]));

        $modules = (new OrigamiModuleDataApiRepository($restClient))->getAvailable(new GetAvailableModuleRequestParamBag);

        $this->assertLastApiRequestWas('GET', 'modules/available');
        $this->assertLastApiRequestQueryWas([]);
        $this->assertInstanceOf(AvailableModuleListDto::class, $modules);
        $this->assertSame([null, 42], $modules->data->pluck('id')->all());
        $this->assertSame(['accounting_export', 'send_cloud'], $modules->data->pluck('name')->all());
        $this->assertSame([false, true], $modules->data->pluck('isActive')->all());
        $this->assertSame([[], ['canTrackPackages' => true]], $modules->data->pluck('abilities')->all());
    }

    /**
     * `GET modules/available` should send the type and the search as query.
     */
    public function test_get_available_case_2(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse(['data' => [
            $this->mockAvailableModuleApiData(['name' => 'send_cloud', 'type' => 'shipping']),
        ]]));
        $paramBag = new GetAvailableModuleRequestParamBag;
        $paramBag->type = 'shipping';
        $paramBag->searchQuery = 'cloud';

        $modules = (new OrigamiModuleDataApiRepository($restClient))->getAvailable($paramBag);

        $this->assertLastApiRequestWas('GET', 'modules/available');
        $this->assertLastApiRequestQueryWas(['type' => 'shipping', 'searchQuery' => 'cloud']);
        $this->assertSame(['send_cloud'], $modules->data->pluck('name')->all());
    }

    /**
     * `GET modules/available` should be callable without param bag, then sending no query, and read empty available
     * configurations as an empty object.
     */
    public function test_get_available_case_3(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse(['data' => [$this->mockAvailableModuleApiData()]]));

        $modules = (new OrigamiModuleDataApiRepository($restClient))->getAvailable();

        $this->assertLastApiRequestWas('GET', 'modules/available');
        $this->assertLastApiRequestQueryWas([]);
        $this->assertEquals((object) [], $modules->data->first()->availableConfigurations);
    }

    /**
     * `GET modules/available` should only send the available includes, and read the logs of each module.
     */
    public function test_get_available_case_4(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse(['data' => [
            $this->mockAvailableModuleApiData(['id' => 42, 'logs' => ['data' => [$this->mockModuleLogApiData(['id' => 43])]]]),
        ]]));
        $paramBag = new GetAvailableModuleRequestParamBag;
        $paramBag->setIncludes(['logs', 'webhooks']);

        $modules = (new OrigamiModuleDataApiRepository($restClient))->getAvailable($paramBag);

        $this->assertLastApiRequestWas('GET', 'modules/available');
        $this->assertLastApiRequestQueryWas(['include' => ['logs']]);
        $this->assertContainsOnlyInstancesOf(ModuleLogDto::class, $modules->data->first()->logs);
        $this->assertSame([43], $modules->data->first()->logs->pluck('id')->all());
    }

    /**
     * `GET modules/{id}/payment_methods` should read the keys of the payment methods the module can offer.
     */
    public function test_get_available_payment_methods_case_1(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse(['data' => ['PAYIN', 'DEBIT_AGREEMENT', 'DEBIT_SCHEDULE_43']]));

        $paymentMethods = (new OrigamiModuleDataApiRepository($restClient))->getAvailablePaymentMethods(42);

        $this->assertLastApiRequestWas('GET', 'modules/42/payment_methods');
        $this->assertLastApiRequestHadNoBody();
        $this->assertInstanceOf(AvailablePaymentMethodListDto::class, $paymentMethods);
        $this->assertSame(['PAYIN', 'DEBIT_AGREEMENT', 'DEBIT_SCHEDULE_43'], $paymentMethods->data);
    }
}
