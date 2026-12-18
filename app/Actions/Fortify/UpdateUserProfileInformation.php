<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Laravel\Fortify\Contracts\UpdatesUserProfileInformation;

class UpdateUserProfileInformation implements UpdatesUserProfileInformation
{
    /**
     * Validate and update the given user's profile information.
     *
     * @param  array<string, mixed>  $input
     */
    public function update(User $user, array $input): void
    {
        Validator::make($input, [
            'name'  => ['required', 'string', 'max:255'],
            'father_name' => ['required', 'string', 'max:255'],
            'GF_name'     => ['required', 'string', 'max:255'],
            'surname'     => ['required', 'string', 'max:255'],
            'country'     => ['required', 'string', 'max:255'],
            'city'        => ['required', 'string', 'max:255'],
            'street'      => ['required', 'string', 'max:255'],
            'note'        => ['nullable', 'string', 'max:255'],
            'zip_code'    => ['nullable', 'string', 'max:255'],
   
            'phone'       => ['required', 'string', 'numeric', Rule::unique('users')->ignore($user->id)],
            'email'       => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'photo'       => ['nullable', 'mimes:jpg,jpeg,png', 'max:1024'],
        ])->validateWithBag('updateProfileInformation');

        if (isset($input['photo'])) {
            $user->updateProfilePhoto($input['photo']);
        }

        if ($input['email'] !== $user->email &&
            $user instanceof MustVerifyEmail) {
            $this->updateVerifiedUser($user, $input);
        } else {
            $user->forceFill([
                'name'  => $input['name'],
                'father_name' => $input['father_name'],
                'GF_name'     => $input['GF_name'],
                'surname'     => $input['surname'],
                'country'     => $input['country'],
                'city'        => $input['city'],
                'street'      => $input['street'],
                'note'        => $input['note'],
                'zip_code'    => $input['zip_code'],
                'phone'       => $input['phone'],
                'email'       => $input['email'],
            ])->save();
        }
    }

    /**
     * Update the given verified user's profile information.
     *
     * @param  array<string, string>  $input
     */
    protected function updateVerifiedUser(User $user, array $input): void
    {
        $user->forceFill([
            'name'  => $input['name'],
            'father_name' => $input['father_name'],
            'GF_name'     => $input['GF_name'],
            'surname'     => $input['surname'],
            'country'     => $input['country'],
            'city'        => $input['city'],
            'street'      => $input['street'],
            'note'        => $input['note'],
            'zip_code'    => $input['zip_code'],
            'phone'       => $input['phone'],
            'email'       => $input['email'],
            'email_verified_at' => null,
        ])->save();

        $user->sendEmailVerificationNotification();
    }
}
