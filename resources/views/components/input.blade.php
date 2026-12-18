@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'My-bg1 My-border focus:My-border focus:ring-indigo-500 rounded-md shadow-sm ']) !!}>
