<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            <x-authentication-card-logo />
        </x-slot>

        <x-validation-errors class="mb-4" />

        <form method="POST" dir="rtl" action="{{ route('register') }}">
            @csrf

            <div class="mt-4">
                <x-label for="name" value="{{ __('الاسم الاول') }}" />
                <x-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')"
                    required autofocus autocomplete="name" />
            </div>
            <div class="mt-4">
                <x-label for="father_name" value="{{ __('اسم الاب') }}" />
                <x-input id="father_name" class="block mt-1 w-full" type="text" name="father_name" :value="old('father_name')"
                    required autofocus autocomplete="father_name" />
            </div>
            <div class="mt-4">
                <x-label for="GF_name" value="{{ __('اسم الجد') }}" />
                <x-input id="GF_name" class="block mt-1 w-full" type="text" name="GF_name" :value="old('GF_name')"
                    required autofocus autocomplete="GF_name" />
            </div>
            <div class="mt-4">
                <x-label for="surname" value="{{ __('اللقب') }}" />
                <x-input id="surname" class="block mt-1 w-full" type="text" name="surname" :value="old('surname')"
                    required autofocus autocomplete="surname" />
            </div>
            <div class="mt-4">
                <x-label for="gender" value="{{ __('الجنس') }}" />
                <select list="gender" id="gender" class="block My-bg1 mt-1 w-full  border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" onkeydown="return false;"  name="gender" :value="old('gender')"
                    required autofocus autocomplete="gender"  >
                
                    <option value="ذكر">ذكر</option>
                    <option value="انثى">انثى</option>

                </select>
            </div>
            <div class="mt-4">
                <x-label for="country" value="{{ __('الدولة') }}" />
                <select id="country" class=" border-gray-300  My-bg1 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full" onkeydown="return false;" name="country" :value="old('country')"
                    required autofocus autocomplete="country" >
                    <option value="اليمن">اليمن</option>
                    <option value="السعودية">السعودية</option>

                </select>
            </div>
            <div class="mt-4">
                <x-label for="city" value="{{ __('المدينة') }}" />
                <x-input id="city" class="block mt-1 w-full" type="text" name="city" :value="old('city')"
                    required autofocus autocomplete="city" />
            </div>
            <div class="mt-4">
                <x-label for="street" value="{{ __('الشارع') }}" />
                <x-input id="street" class="block mt-1 w-full" type="text" name="street" :value="old('street')"
                    required autofocus autocomplete="GF_name" />
            </div>
             <div class="mt-4">
                <x-label for="zip_code" value="{{ __('الرقم البريدي') }}" />
                <x-input id="zip_code" class="block mt-1 w-full" type="text" name="zip_code" :value="old('zip_code')"
                     autofocus autocomplete="zip_code" />
            </div>
            <div class="mt-4">
                <x-label for="note" value="{{ __('معلومات إضافية') }}" />
                <x-input id="note" class="block mt-1 w-full" type="text" name="note" :value="old('note')"
                     autofocus autocomplete="note" />
            </div>
            <div class="mt-4">
                <x-label for="phone" value="{{ __('رقم الهاتف') }}" />
                <x-input id="phone" class="block mt-1 w-full" type="number" name="phone" :value="old('phone')"
                    required autocomplete="phone" />
            </div>
            <div class="mt-4">
                <x-label for="email" value="{{ __('site.email') }}" />
                <x-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')"
                    required autocomplete="username" />
            </div>

            <div class="mt-4">
                <x-label for="password" value="{{ __('site.password') }}" />
                <x-input id="password" class="block mt-1 w-full" type="password" name="password" required
                    autocomplete="new-password" />
            </div>

            <div class="mt-4">
                <x-label for="password_confirmation" value="{{ __('site.password_confirmation') }}" />
                <x-input id="password_confirmation" class="block mt-1 w-full" type="password"
                    name="password_confirmation" required autocomplete="new-password" />
            </div>

            @if (Laravel\Jetstream\Jetstream::hasTermsAndPrivacyPolicyFeature())
                <div class="mt-4">
                    <x-label for="terms">
                        <div class="flex items-center">
                            <x-checkbox name="terms" id="terms" required />

                            <div class="ml-2">
                                {!! __('I agree to the :terms_of_service and :privacy_policy', [
                                    'terms_of_service' =>
                                        '<a target="_blank" href="' .
                                        route('terms.show') .
                                        '" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">' .
                                        __('Terms of Service') .
                                        '</a>',
                                    'privacy_policy' =>
                                        '<a target="_blank" href="' .
                                        route('policy.show') .
                                        '" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">' .
                                        __('Privacy Policy') .
                                        '</a>',
                                ]) !!}
                            </div>
                        </div>
                    </x-label>
                </div>
            @endif

            <div dir="ltr" class="flex items-center justify-end mt-4">
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                    href="{{ route('login') }}">
                    {{ __('هل لديك حساب؟') }}
                </a>

                <x-button class="ml-4">
                    {{ __('site.register') }}
                </x-button>
            </div>
        </form>
    </x-authentication-card>
</x-guest-layout>
