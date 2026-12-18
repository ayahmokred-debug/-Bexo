@if ($errors->any())
    <div {{ $attributes }}  dir="rtl">
        <div class="font-medium My-text">{{ __('عذراً !! لقد حدث خطأ ما.') }}</div>

        <ul class="mt-3 list-disc list-inside text-sm My-text">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
