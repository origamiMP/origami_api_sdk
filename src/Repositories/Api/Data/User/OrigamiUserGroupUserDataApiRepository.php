<?php

namespace OrigamiMp\OrigamiApiSdk\Repositories\Api\Data\User;

use OrigamiMp\OrigamiApiSdk\Dtos\User\UserGroupUserDto;
use OrigamiMp\OrigamiApiSdk\Exceptions\Api\OrigamiApiForbiddenException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Api\OrigamiApiNotFoundException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Api\OrigamiApiResponseWithoutDataException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Api\OrigamiApiUnknownException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Api\OrigamiApiUnprocessableEntityException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Client\HttpClientException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\User\UserGroupUserDtoNotConstructableException;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\User\CreateUserGroupUserRequestParamBag;
use OrigamiMp\OrigamiApiSdk\Repositories\Api\Data\OrigamiDataApiRepository;

class OrigamiUserGroupUserDataApiRepository extends OrigamiDataApiRepository
{
    /**
     * Adds a user to a user group. The Origami API refuses a user already in it.
     *
     * @throws HttpClientException
     * @throws OrigamiApiUnknownException
     * @throws OrigamiApiResponseWithoutDataException
     * @throws UserGroupUserDtoNotConstructableException
     * @throws OrigamiApiForbiddenException
     * @throws OrigamiApiUnprocessableEntityException
     */
    public function create(CreateUserGroupUserRequestParamBag $paramBag): UserGroupUserDto
    {
        $response = $this->restClient->post('users/groups/users', $paramBag);
        $responseContent = $this->decodeResponse($response);

        return new UserGroupUserDto($this->getResponseContentData($responseContent));
    }

    /**
     * Removes a user from a user group.
     *
     * @param  int  $id  Id of the membership (UserGroupUserDto::$id), not the id of the user or of the user group
     *
     * @throws HttpClientException
     * @throws OrigamiApiUnknownException
     * @throws OrigamiApiForbiddenException
     * @throws OrigamiApiNotFoundException
     */
    public function delete(int $id): void
    {
        $this->restClient->delete("users/groups/users/{$id}");
    }
}
