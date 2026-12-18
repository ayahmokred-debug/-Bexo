<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Laravel\Jetstream\Jetstream;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        
        Validator::make($input, [
            'name'  => ['required', 'string', 'max:255'],
            'father_name' => ['required', 'string', 'max:255'],
            'GF_name'     => ['required', 'string', 'max:255'],
            'surname'     => ['required', 'string', 'max:255'],
            'gender'      => ['required', 'string', 'max:255'],
   
            'country'     => ['required', 'string', 'max:255'],
            'city'        => ['required', 'string', 'max:255'],
            'street'      => ['required', 'string', 'max:255'],
            'note'        => ['nullable', 'string', 'max:255'],
            'zip_code'    => ['nullable', 'string', 'max:255'],
   
            'phone'       => ['required', 'string', 'numeric', 'unique:users'],
            'email'       => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password'    => $this->passwordRules(),
            'terms'       => Jetstream::hasTermsAndPrivacyPolicyFeature() ? ['accepted', 'required'] : '',
        ])->validate();

        return User::create([
            'name'  => $input['name'],
            'father_name' => $input['father_name'],
            'GF_name'     => $input['GF_name'],
            'surname'     => $input['surname'],
            'gender'      => $input['gender'],
            'country'     => $input['country'],
            'city'        => $input['city'],
            'street'      => $input['street'],
            'note'        => $input['note'],
            'zip_code'    => $input['zip_code'],
            'phone'       => $input['phone'],
            'email'       => $input['email'],
            'password'    => Hash::make($input['password']),
        ]);
    }
}
