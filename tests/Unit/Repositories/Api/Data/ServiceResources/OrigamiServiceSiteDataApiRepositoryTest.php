<?php

namespace Tests\Unit\Repositories\Api\Data\ServiceResources;

use Carbon\Carbon;
use OrigamiMp\OrigamiApiSdk\Dtos\Address\AddressDto;
use OrigamiMp\OrigamiApiSdk\Dtos\ServiceResources\ServiceSiteBoardDto;
use OrigamiMp\OrigamiApiSdk\Dtos\ServiceResources\ServiceSiteBoardLazyDto;
use OrigamiMp\OrigamiApiSdk\Dtos\ServiceResources\ServiceSiteBoardLazyListDto;
use OrigamiMp\OrigamiApiSdk\Dtos\ServiceResources\ServiceSiteBoardListDto;
use OrigamiMp\OrigamiApiSdk\Dtos\ServiceResources\ServiceSiteDto;
use OrigamiMp\OrigamiApiSdk\Dtos\ServiceResources\ServiceSiteListDto;
use OrigamiMp\OrigamiApiSdk\Enums\Dtos\Service\ServiceBookingDtoStatusEnum;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\ServiceResources\ServiceSiteBoardSlotDtoNotConstructableException;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\ServiceResources\CreateServiceSiteRequestParamBag;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\ServiceResources\GetServiceSiteBoardRequestParamBag;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\ServiceResources\GetServiceSiteBoardsRequestParamBag;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\ServiceResources\ListServiceSiteRequestParamBag;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\ServiceResources\ServiceSiteAddressParamBag;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\ServiceResources\ServiceSiteOpeningHourParamBag;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\ServiceResources\UpdateServiceSiteRequestParamBag;
use OrigamiMp\OrigamiApiSdk\Repositories\Api\Data\ServiceResources\OrigamiServiceSiteDataApiRepository;
use Tests\TestCase;

class OrigamiServiceSiteDataApiRepositoryTest extends TestCase
{
    /**
     * `GET modules/service_resources/sites` should send its filters and pagination, and read each place.
     */
    public function test_list_case_1(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse($this->mockApiPaginatedListData([
            $this->mockServiceSiteApiData(['id' => 1]),
            $this->mockServiceSiteApiData(['id' => 2]),
        ])));
        $paramBag = new ListServiceSiteRequestParamBag;
        $paramBag->setFilters(['is_active' => 1, 'unknown_filter' => 'value']);
        $paramBag->setWithoutPagination(true);

        $sites = (new OrigamiServiceSiteDataApiRepository($restClient))->list($paramBag);

        $this->assertLastApiRequestWas('GET', 'modules/service_resources/sites');
        $this->assertLastApiRequestQueryWas(['filter' => ['is_active' => '1'], 'page' => '1', 'item_per_page' => '20', 'without_pagination' => '1']);
        $this->assertInstanceOf(ServiceSiteListDto::class, $sites);
        $this->assertSame([1, 2], $sites->data->pluck('id')->all());
    }

    public function test_list_case_2(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse($this->mockApiPaginatedListData([])));

        $sites = (new OrigamiServiceSiteDataApiRepository($restClient))->list();

        $this->assertLastApiRequestQueryWas([]);
        $this->assertCount(0, $sites->data);
    }

    /**
     * A list mixing a place answered with a custom field without value, a place answered by an API older than the
     * custom fields of the places, and places without custom fields answered as `[]` or `{}`, should read them all.
     */
    public function test_list_case_3(): void
    {
        $siteOfOlderApi = $this->mockServiceSiteApiData(['id' => 2]);
        unset($siteOfOlderApi['additional_information']);
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse($this->mockApiPaginatedListData([
            $this->mockServiceSiteApiData(['id' => 1, 'additional_information' => [
                'accroche' => $this->mockCustomFieldModelValueApiData(['value' => null]),
            ]]),
            $siteOfOlderApi,
            $this->mockServiceSiteApiData(['id' => 3, 'additional_information' => []]),
            $this->mockServiceSiteApiData(['id' => 4, 'additional_information' => (object) []]),
        ])));

        $sites = (new OrigamiServiceSiteDataApiRepository($restClient))->list();

        $this->assertLastApiRequestWas('GET', 'modules/service_resources/sites');
        $this->assertLastApiRequestHadNoBody();
        $this->assertSame([1, 2, 3, 4], $sites->data->pluck('id')->all());
        $this->assertSame(['accroche'], $sites->data->first()->additionalInformation->keys()->all());
        $this->assertNull($sites->data->first()->additionalInformation->get('accroche')->value);
        $this->assertSame([0, 0, 0], $sites->data->slice(1)->map(fn (ServiceSiteDto $site) => $site->additionalInformation->count())->values()->all());
    }

    /**
     * `GET modules/service_resources/sites/{id}` should read the place with its address, opening hours, providers,
     * resources and attached plannings.
     */
    public function test_get_case_1(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse(['data' => $this->mockServiceSiteApiData(['id' => 42, 'seller_ids' => [8, 9]])]));

        $site = (new OrigamiServiceSiteDataApiRepository($restClient))->get(42);

        $this->assertLastApiRequestWas('GET', 'modules/service_resources/sites/42');
        $this->assertInstanceOf(ServiceSiteDto::class, $site);
        $this->assertSame(42, $site->id);
        $this->assertInstanceOf(AddressDto::class, $site->address);
        $this->assertSame('Paris', $site->address->city);
        $this->assertSame('09:00', $site->openingHours->first()->opensAt);
        $this->assertSame([8, 9], $site->sellerIds);
        $this->assertSame(15, $site->slotStepMinutes);
        $this->assertSame('Chair 1', $site->resources->first()->name);
        $this->assertSame(10, $site->plannings->first()->bufferAfterMinutes);
    }

    /**
     * A place without address should have a null address.
     */
    public function test_get_case_2(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse(['data' => $this->mockServiceSiteApiData(['address' => null])]));

        $site = (new OrigamiServiceSiteDataApiRepository($restClient))->get(42);

        $this->assertNull($site->address);
    }

    /**
     * A place answered by an API older than the custom fields of the places should be read without custom fields.
     */
    public function test_get_case_3(): void
    {
        $siteOfOlderApi = $this->mockServiceSiteApiData(['id' => 42]);
        unset($siteOfOlderApi['additional_information']);
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse(['data' => $siteOfOlderApi]));

        $site = (new OrigamiServiceSiteDataApiRepository($restClient))->get(42);

        $this->assertLastApiRequestWas('GET', 'modules/service_resources/sites/42');
        $this->assertLastApiRequestHadNoBody();
        $this->assertSame(42, $site->id);
        $this->assertTrue($site->additionalInformation->isEmpty());
    }

    /**
     * `POST modules/service_resources/sites` should send the place with its address and opening hours.
     */
    public function test_create_case_1(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse(['data' => $this->mockServiceSiteApiData(['id' => 42])], 201));
        $address = new ServiceSiteAddressParamBag;
        $address->addressLine1 = '10 rue de Rivoli';
        $address->postcode = '75004';
        $address->city = 'Paris';
        $address->country = 'France';
        $monday = new ServiceSiteOpeningHourParamBag;
        $monday->weekday = 1;
        $monday->opensAt = '09:00';
        $monday->closesAt = '19:00';
        $paramBag = new CreateServiceSiteRequestParamBag;
        $paramBag->name = 'Marais';
        $paramBag->timezone = 'Europe/Paris';
        $paramBag->slotStepMinutes = 15;
        $paramBag->address = $address;
        $paramBag->openingHours = [$monday];

        $site = (new OrigamiServiceSiteDataApiRepository($restClient))->create($paramBag);

        $this->assertLastApiRequestWas('POST', 'modules/service_resources/sites');
        $this->assertLastApiRequestJsonWas([
            'name'              => 'Marais',
            'timezone'          => 'Europe/Paris',
            'slot_step_minutes' => 15,
            'address'           => ['address_line1' => '10 rue de Rivoli', 'postcode' => '75004', 'city' => 'Paris', 'country' => 'France'],
            'opening_hours'     => [['weekday' => 1, 'opens_at' => '09:00', 'closes_at' => '19:00']],
        ]);
        $this->assertSame(42, $site->id);
    }

    /**
     * `POST modules/service_resources/sites` should send custom fields when set on the param bag.
     */
    public function test_create_case_2(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse(['data' => $this->mockServiceSiteApiData([
            'id'                     => 42,
            'additional_information' => [
                'accroche' => $this->mockCustomFieldModelValueApiData(['value' => 'Au coin du Pont Neuf']),
            ],
        ])], 201));
        $paramBag = new CreateServiceSiteRequestParamBag;
        $paramBag->name = 'Marais';
        $paramBag->timezone = 'Europe/Paris';
        $paramBag->additionalInformation = ['accroche' => 'Au coin du Pont Neuf'];

        $site = (new OrigamiServiceSiteDataApiRepository($restClient))->create($paramBag);

        $this->assertLastApiRequestWas('POST', 'modules/service_resources/sites');
        $this->assertLastApiRequestJsonWas([
            'name'                   => 'Marais',
            'timezone'               => 'Europe/Paris',
            'additional_information' => ['accroche' => 'Au coin du Pont Neuf'],
        ]);
        $this->assertSame('Au coin du Pont Neuf', $site->additionalInformation->get('accroche')->value);
    }

    /**
     * `POST modules/service_resources/sites` should send custom fields explicitly emptied, and read a place answered by
     * an API older than the custom fields of the places, with a single request.
     */
    public function test_create_case_3(): void
    {
        $siteOfOlderApi = $this->mockServiceSiteApiData(['id' => 42]);
        unset($siteOfOlderApi['additional_information']);
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse(['data' => $siteOfOlderApi], 201));
        $paramBag = new CreateServiceSiteRequestParamBag;
        $paramBag->name = 'Marais';
        $paramBag->timezone = 'Europe/Paris';
        $paramBag->additionalInformation = [];

        $site = (new OrigamiServiceSiteDataApiRepository($restClient))->create($paramBag);

        $this->assertCount(1, $this->apiRequestHistory);
        $this->assertLastApiRequestWas('POST', 'modules/service_resources/sites');
        // the raw body, assertLastApiRequestJsonWas() reading [] and {} alike
        $this->assertSame('{"name":"Marais","timezone":"Europe\/Paris","additional_information":[]}', (string) $this->lastApiRequest()->getBody());
        $this->assertTrue($site->additionalInformation->isEmpty());
    }

    /**
     * `PATCH modules/service_resources/sites/{id}` should send the providers of the place, and a step of its slots set to
     * null, and read it back.
     */
    public function test_update_case_1(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse(['data' => $this->mockServiceSiteApiData(['id' => 42, 'seller_ids' => [8, 9]])]));
        $paramBag = new UpdateServiceSiteRequestParamBag;
        $paramBag->sellerIds = [8, 9];
        $paramBag->slotStepMinutes = null;

        $site = (new OrigamiServiceSiteDataApiRepository($restClient))->update(42, $paramBag);

        $this->assertLastApiRequestWas('PATCH', 'modules/service_resources/sites/42');
        $this->assertLastApiRequestJsonWas(['seller_ids' => [8, 9], 'slot_step_minutes' => null]);
        $this->assertSame([8, 9], $site->sellerIds);
    }

    /**
     * `PATCH modules/service_resources/sites/{id}` should send custom fields when set on the param bag and read them
     * back.
     */
    public function test_update_case_2(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse(['data' => $this->mockServiceSiteApiData([
            'id'                     => 42,
            'additional_information' => [
                'accroche' => $this->mockCustomFieldModelValueApiData(['value' => 'Au coin du Pont Neuf']),
            ],
        ])]));
        $paramBag = new UpdateServiceSiteRequestParamBag;
        $paramBag->additionalInformation = ['accroche' => 'Au coin du Pont Neuf'];

        $site = (new OrigamiServiceSiteDataApiRepository($restClient))->update(42, $paramBag);

        $this->assertLastApiRequestWas('PATCH', 'modules/service_resources/sites/42');
        $this->assertLastApiRequestJsonWas(['additional_information' => ['accroche' => 'Au coin du Pont Neuf']]);
        $this->assertSame('Au coin du Pont Neuf', $site->additionalInformation->get('accroche')->value);
    }

    /**
     * `PATCH modules/service_resources/sites/{id}` should send a custom field set to null, and read a place answered by
     * an API older than the custom fields of the places, with a single request.
     */
    public function test_update_case_3(): void
    {
        $siteOfOlderApi = $this->mockServiceSiteApiData(['id' => 42]);
        unset($siteOfOlderApi['additional_information']);
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse(['data' => $siteOfOlderApi]));
        $paramBag = new UpdateServiceSiteRequestParamBag;
        $paramBag->additionalInformation = ['accroche' => null];

        $site = (new OrigamiServiceSiteDataApiRepository($restClient))->update(42, $paramBag);

        $this->assertCount(1, $this->apiRequestHistory);
        $this->assertLastApiRequestWas('PATCH', 'modules/service_resources/sites/42');
        // the raw body, assertLastApiRequestJsonWas() comparing loosely null with an empty string
        $this->assertSame('{"additional_information":{"accroche":null}}', (string) $this->lastApiRequest()->getBody());
        $this->assertTrue($site->additionalInformation->isEmpty());
    }

    public function test_delete_case_1(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->emptyResponse());

        (new OrigamiServiceSiteDataApiRepository($restClient))->delete(42);

        $this->assertLastApiRequestWas('DELETE', 'modules/service_resources/sites/42');
    }

    /**
     * `GET modules/service_resources/sites/{id}/board` should send the period, and read the slots with their bookings.
     */
    public function test_get_board_case_1(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse(['data' => $this->mockServiceSiteBoardApiData([
            'events' => [['id' => 5, 'label' => 'Works', 'starts_at' => '2024-05-12 09:00:00', 'ends_at' => '2024-05-12 13:00:00', 'all_resources' => false, 'resource_ids' => [3]]],
        ])]));
        $paramBag = new GetServiceSiteBoardRequestParamBag;
        $paramBag->from = '2024-05-12';
        $paramBag->to = '2024-05-12';

        $board = (new OrigamiServiceSiteDataApiRepository($restClient))->getBoard(42, $paramBag);

        $this->assertLastApiRequestWas('GET', 'modules/service_resources/sites/42/board');
        $this->assertLastApiRequestQueryWas(['from' => '2024-05-12', 'to' => '2024-05-12']);
        $this->assertInstanceOf(ServiceSiteBoardDto::class, $board);
        $slot = $board->slots->first();
        $this->assertEquals(Carbon::parse('2024-05-12 10:00:00'), $slot->startsAt);
        $this->assertSame(ServiceBookingDtoStatusEnum::CONFIRMED, $slot->bookings->first()->status);
        $this->assertSame([3], $board->events->first()->resourceIds);
    }

    /**
     * `GET modules/service_resources/sites/boards` should send the places and the period, and read the board of each.
     */
    public function test_get_boards_case_1(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse(['data' => [
            $this->mockServiceSiteBoardApiData(['site' => ['id' => 42, 'name' => 'Marais', 'timezone' => 'Europe/Paris']]),
            $this->mockServiceSiteBoardApiData(['site' => ['id' => 43, 'name' => 'Bastille', 'timezone' => 'Europe/Paris']]),
        ]]));
        $paramBag = new GetServiceSiteBoardsRequestParamBag;
        $paramBag->ids = [42, 43];
        $paramBag->from = '2024-05-12';
        $paramBag->to = '2024-05-13';

        $boards = (new OrigamiServiceSiteDataApiRepository($restClient))->getBoards($paramBag);

        $this->assertLastApiRequestWas('GET', 'modules/service_resources/sites/boards');
        $this->assertLastApiRequestQueryWas(['ids' => ['42', '43'], 'from' => '2024-05-12', 'to' => '2024-05-13']);
        $this->assertInstanceOf(ServiceSiteBoardListDto::class, $boards);
        $this->assertContainsOnlyInstancesOf(ServiceSiteBoardDto::class, $boards->data);
        $this->assertSame([42, 43], $boards->data->map(fn ($board) => $board->site->id)->all());
        $this->assertSame(ServiceBookingDtoStatusEnum::CONFIRMED, $boards->data->first()->slots->first()->bookings->first()->status);
    }

    /**
     * `GET modules/service_resources/sites/boards` should send only the places when the period is not set.
     */
    public function test_get_boards_case_2(): void
    {
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse(['data' => []]));
        $paramBag = new GetServiceSiteBoardsRequestParamBag;
        $paramBag->ids = [42];

        $boards = (new OrigamiServiceSiteDataApiRepository($restClient))->getBoards($paramBag);

        $this->assertLastApiRequestQueryWas(['ids' => ['42']]);
        $this->assertCount(0, $boards->data);
    }

    public function test_provider_membership_case_1(): void
    {
        $repo = new OrigamiServiceSiteDataApiRepository($this->mockDataRestClientReturning($this->emptyResponse(), $this->emptyResponse()));
        $repo->attachSeller(4, 8);
        $this->assertLastApiRequestWas('POST', 'modules/service_resources/sites/4/sellers/8');
        $repo->detachSeller(4, 8);
        $this->assertLastApiRequestWas('DELETE', 'modules/service_resources/sites/4/sellers/8');
    }

    /**
     * `GET modules/service_resources/sites/{id}/board` read lazily should give the same board, its slots built while they are read.
     */
    public function test_get_lazy_board_case_1(): void
    {
        $data = $this->mockServiceSiteBoardApiData();
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse(['data' => $data]));
        $paramBag = new GetServiceSiteBoardRequestParamBag;
        $paramBag->from = '2024-05-12';
        $paramBag->to = '2024-05-12';

        $board = (new OrigamiServiceSiteDataApiRepository($restClient))->getLazyBoard(42, $paramBag);

        $this->assertLastApiRequestWas('GET', 'modules/service_resources/sites/42/board');
        $this->assertLastApiRequestQueryWas(['from' => '2024-05-12', 'to' => '2024-05-12']);
        $this->assertInstanceOf(ServiceSiteBoardLazyDto::class, $board);
        $eager = new ServiceSiteBoardDto(json_decode(json_encode($data)));
        $this->assertSame(json_encode($eager->toArray()), json_encode($board->toArray()));
        $this->assertSame(ServiceBookingDtoStatusEnum::CONFIRMED, $board->slots->first()->bookings->first()->status);
    }

    /**
     * `GET modules/service_resources/sites/boards` read lazily should give the board of each place, and a slot
     * sent wrongly should throw when it is read.
     */
    public function test_get_lazy_boards_case_1(): void
    {
        $wrongSlot = [...$this->mockServiceSiteBoardApiData()['slots'][0], 'starts_at' => null];
        $restClient = $this->mockDataRestClientReturning($this->jsonResponse(['data' => [
            $this->mockServiceSiteBoardApiData(['site' => ['id' => 42, 'name' => 'Marais', 'timezone' => 'Europe/Paris']]),
            $this->mockServiceSiteBoardApiData(['site' => ['id' => 43, 'name' => 'Bastille', 'timezone' => 'Europe/Paris'], 'slots' => [$wrongSlot]]),
        ]]));
        $paramBag = new GetServiceSiteBoardsRequestParamBag;
        $paramBag->ids = [42, 43];

        $boards = (new OrigamiServiceSiteDataApiRepository($restClient))->getLazyBoards($paramBag);

        $this->assertLastApiRequestWas('GET', 'modules/service_resources/sites/boards');
        $this->assertInstanceOf(ServiceSiteBoardLazyListDto::class, $boards);
        $read = $boards->data->all();
        $this->assertSame([42, 43], array_map(fn (ServiceSiteBoardLazyDto $board) => $board->site->id, $read));

        $this->expectException(ServiceSiteBoardSlotDtoNotConstructableException::class);
        $read[1]->slots->all();
    }
}
