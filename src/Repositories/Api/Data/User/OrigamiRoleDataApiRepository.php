<?php

namespace OrigamiMp\OrigamiApiSdk\Repositories\Api\Data\User;

use OrigamiMp\OrigamiApiSdk\Dtos\User\RoleListDto;
use OrigamiMp\OrigamiApiSdk\Exceptions\Api\OrigamiApiForbiddenException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Api\OrigamiApiUnknownException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Client\HttpClientException;
use OrigamiMp\OrigamiApiSdk\Exceptions\Dtos\User\RoleListDtoNotConstructableException;
use OrigamiMp\OrigamiApiSdk\ParamBags\Data\User\ListRoleRequestParamBag;
use OrigamiMp\OrigamiApiSdk\Repositories\Api\Data\OrigamiDataApiRepository;

class OrigamiRoleDataApiRepository extends OrigamiDataApiRepository
{
    /**
     * The filter `user_group_id` gives the roles assignable to the users of this user group.
     *
     * @throws HttpClientException
     * @throws OrigamiApiUnknownException
     * @throws RoleListDtoNotConstructableException
     * @throws OrigamiApiForbiddenException
     */
    public function list(?ListRoleRequestParamBag $paramBag = null): RoleListDto
    {
        $response = $this->restClient->get('roles', $paramBag);
        $responseContent = $this->decodeResponse($response);

        return new RoleListDto($responseContent);
    }
}
