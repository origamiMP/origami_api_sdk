<?php

namespace OrigamiMp\OrigamiApiSdk\Repositories\Api\Data\Service;

use OrigamiMp\OrigamiApiSdk\Dtos\Service\ServiceBookingDto;
use OrigamiMp\OrigamiApiSdk\Dtos\Service\ServiceBookingListDto;
use OrigamiMp\OrigamiApiSdk\Dtos\Service\ServiceSlotOptionsListDto;
use OrigamiMp\OrigamiApiSdk\Exceptions\Api\OrigamiApiClientErrorException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Api\OrigamiApiResponseWithoutDataException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Api\OrigamiApiUnknownException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Client\HttpClientException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\Service\ServiceBookingDtoNotConstructableException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\Service\ServiceBookingListDtoNotConstructableException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\Service\ServiceSlotOptionsListDtoNotConstructableException;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\Service\ConfirmServiceBookingRequestParamBag;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\Service\CreateServiceBookingRequestParamBag;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\Service\GetBookableSlotsRequestParamBag;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\Service\GetRescheduleSlotsRequestParamBag;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\Service\GetServiceBookingRequestParamBag;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\Service\ListServiceBookingRequestParamBag;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\Service\RescheduleServiceBookingRequestParamBag;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\Service\UpdateServiceBookingRequestParamBag;
use OrigamiMp\OrigamiApiSdk\Repositories\Api\Data\OrigamiDataApiRepository;

class OrigamiServiceBookingDataApiRepository extends OrigamiDataApiRepository
{
    /**
     * @throws HttpClientException
     * @throws OrigamiApiUnknownException
     * @throws ServiceBookingListDtoNotConstructableException
     * @throws OrigamiApiClientErrorException
     */
    public function list(?ListServiceBookingRequestParamBag $paramBag = null): ServiceBookingListDto
    {
        $response = $this->restClient->get('catalog/service-bookings', $paramBag);
        $responseContent = $this->decodeResponse($response);

        return new ServiceBookingListDto($responseContent);
    }

    /**
     * @throws HttpClientException
     * @throws OrigamiApiUnknownException
     * @throws OrigamiApiResponseWithoutDataException
     * @throws ServiceBookingDtoNotConstructableException
     * @throws OrigamiApiClientErrorException
     */
    public function get(int $id, ?GetServiceBookingRequestParamBag $paramBag = null): ServiceBookingDto
    {
        $response = $this->restClient->get("catalog/service-bookings/{$id}", $paramBag);
        $responseContent = $this->decodeResponse($response);

        return new ServiceBookingDto($this->getResponseContentData($responseContent));
    }

    /**
     * Charges the fee of a no-show or of a late cancellation on the last card the customer saved, then puts the booking
     * in its fee state. True once charged; false while the payment provider has not confirmed the payment yet, a new
     * call then ends it.
     *
     * @throws HttpClientException
     * @throws OrigamiApiUnknownException
     * @throws OrigamiApiClientErrorException
     */
    public function chargeFee(int $id): bool
    {
        $response = $this->restClient->post("catalog/service-bookings/{$id}/charge-fee");

        return $response->getStatusCode() === 200;
    }

    /**
     * Holds the places of a slot until the booking is confirmed or its hold expires (`holdDurationMinutes`, 15 by
     * default): the booking is pending, without order nor payment.
     *
     * @throws HttpClientException
     * @throws OrigamiApiUnknownException
     * @throws OrigamiApiResponseWithoutDataException
     * @throws ServiceBookingDtoNotConstructableException
     * @throws OrigamiApiClientErrorException
     */
    public function create(CreateServiceBookingRequestParamBag $paramBag): ServiceBookingDto
    {
        $response = $this->restClient->post('catalog/service-bookings', $paramBag);
        $responseContent = $this->decodeResponse($response);

        return new ServiceBookingDto($this->getResponseContentData($responseContent));
    }

    /**
     * Moves the booking to one of its available states (`available_states` include), along the transitions of its
     * workflow. The API answers without content.
     *
     * @throws HttpClientException
     * @throws OrigamiApiUnknownException
     * @throws OrigamiApiClientErrorException
     */
    public function update(int $id, UpdateServiceBookingRequestParamBag $paramBag): void
    {
        $this->restClient->patch("catalog/service-bookings/{$id}", $paramBag);
    }

    /**
     * Confirms a pending booking: its places stay booked for good.
     *
     * @throws HttpClientException
     * @throws OrigamiApiUnknownException
     * @throws OrigamiApiResponseWithoutDataException
     * @throws ServiceBookingDtoNotConstructableException
     * @throws OrigamiApiClientErrorException
     */
    public function confirm(int $id, ?ConfirmServiceBookingRequestParamBag $paramBag = null): ServiceBookingDto
    {
        $response = $this->restClient->post("catalog/service-bookings/{$id}/confirm", $paramBag);
        $responseContent = $this->decodeResponse($response);

        return new ServiceBookingDto($this->getResponseContentData($responseContent));
    }

    /**
     * Moves a confirmed booking not begun yet to another slot of the same offer.
     *
     * @throws HttpClientException
     * @throws OrigamiApiUnknownException
     * @throws OrigamiApiResponseWithoutDataException
     * @throws ServiceBookingDtoNotConstructableException
     * @throws OrigamiApiClientErrorException
     */
    public function reschedule(int $id, RescheduleServiceBookingRequestParamBag $paramBag): ServiceBookingDto
    {
        $response = $this->restClient->post("catalog/service-bookings/{$id}/reschedule", $paramBag);
        $responseContent = $this->decodeResponse($response);

        return new ServiceBookingDto($this->getResponseContentData($responseContent));
    }

    /**
     * @throws HttpClientException
     * @throws OrigamiApiUnknownException
     * @throws ServiceSlotOptionsListDtoNotConstructableException
     * @throws OrigamiApiClientErrorException
     */
    public function getRescheduleSlots(int $id, GetRescheduleSlotsRequestParamBag $paramBag): ServiceSlotOptionsListDto
    {
        $response = $this->restClient->get("catalog/service-bookings/{$id}/reschedule-slots", $paramBag);

        return new ServiceSlotOptionsListDto($this->decodeResponse($response));
    }

    /**
     * @throws HttpClientException
     * @throws OrigamiApiUnknownException
     * @throws ServiceSlotOptionsListDtoNotConstructableException
     * @throws OrigamiApiClientErrorException
     */
    public function getBookableSlots(GetBookableSlotsRequestParamBag $paramBag): ServiceSlotOptionsListDto
    {
        $response = $this->restClient->get('catalog/service-bookings/bookable-slots', $paramBag);

        return new ServiceSlotOptionsListDto($this->decodeResponse($response));
    }
}
