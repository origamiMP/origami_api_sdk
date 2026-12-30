<?php

namespace OrigamiMp\OrigamiApiSdk\Repositories\Api\Data\User;

use OrigamiMp\OrigamiApiSdk\Dtos\User\UserGroupListDto;
use OrigamiMp\OrigamiApiSdk\Exceptions\Api\OrigamiApiForbiddenException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Api\OrigamiApiUnknownException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Client\HttpClientException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\User\UserGroupListDtoNotConstructableException;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\User\ListUserGroupRequestParamBag;
use OrigamiMp\OrigamiApiSdk\Repositories\Api\Data\OrigamiDataApiRepository;

class OrigamiUserGroupDataApiRepository extends OrigamiDataApiRepository
{
    /**
     * The search looks into the names and the email of the user groups.
     *
     * @throws HttpClientException
     * @throws OrigamiApiUnknownException
     * @throws UserGroupListDtoNotConstructableException
     * @throws OrigamiApiForbiddenException
     */
    public function list(?ListUserGroupRequestParamBag $paramBag = null): UserGroupListDto
    {
        $response = $this->restClient->get('users/groups', $paramBag);
        $responseContent = $this->decodeResponse($response);

        return new UserGroupListDto($responseContent);
    }
}
