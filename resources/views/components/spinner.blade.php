@props(['size' => 'md'])

@php
    $sizeClass = match ($size) {
        'sm' => 'ace-spinner ace-spinner--sm',
        'lg' => 'ace-spinner ace-spinner--lg',
        default => 'ace-spinner',
    };
@endphp

<span {{ $attributes->merge(['class' => $sizeClass, 'role' => 'status', 'aria-label' => 'در حال بارگذاری']) }}></span>
