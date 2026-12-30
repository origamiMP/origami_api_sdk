<?php

namespace OrigamiMp\OrigamiApiSdk\ParamBags\Data\User;

use OrigamiMp\OrigamiApiSdk\ParamBags\RequestParamBag;

class UpdateUserRequestParamBag extends RequestParamBag
{
    public string $firstName;

    public string $lastName;

    public string $email;

    /**
     * Language of the notifications sent to the user. Null to use the default language of the marketplace.
     */
    public ?int $languageId;

    /**
     * JSON-encoded configuration used by Origami Back-office. The Origami API replaces it as a whole,
     * so the existing keys must be merged into it before sending.
     */
    public string $externalConfiguration;

    /**
     * Values of the custom fields by key. A custom field left out is not changed, a null value empties it.
     *
     * @var array<string, mixed>
     */
    public array $additionalInformation;

    /**
     * Former way to change the password. Use `$newPassword` when the API supports it.
     */
    public string $password;

    /**
     * Current password, required with `$newPassword`.
     */
    public string $oldPassword;

    /**
     * Sent with `$oldPassword` and `$newPasswordConfirmation`.
     */
    public string $newPassword;

    public string $newPasswordConfirmation;

    protected function getJsonRequestParamsList(): array
    {
        return [
            'firstName'               => 'firstname',
            'lastName'                => 'lastname',
            'email'                   => 'email',
            'languageId'              => 'language_id',
            'externalConfiguration'   => 'external_configuration',
            'additionalInformation'   => 'additional_information',
            'password'                => 'password',
            'oldPassword'             => 'old_password',
            'newPassword'             => 'new_password',
            'newPasswordConfirmation' => 'new_password_confirmation',
        ];
    }
}
