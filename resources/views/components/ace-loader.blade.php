@props(['label' => 'در حال بارگذاری'])

<div {{ $attributes->merge(['class' => 'ace-orb-loader', 'role' => 'status', 'aria-label' => $label]) }}>
    <div class="ace-orb-loader__glow" aria-hidden="true"></div>
    <div class="ace-orb-loader__ring ace-orb-loader__ring--outer" aria-hidden="true"></div>
    <div class="ace-orb-loader__ring ace-orb-loader__ring--inner" aria-hidden="true"></div>
    <div class="ace-orb-loader__core" aria-hidden="true">
        <span class="ace-orb-loader__letter">A</span>
    </div>
    <span class="ace-orb-loader__dot ace-orb-loader__dot--1" aria-hidden="true"></span>
    <span class="ace-orb-loader__dot ace-orb-loader__dot--2" aria-hidden="true"></span>
    <span class="ace-orb-loader__dot ace-orb-loader__dot--3" aria-hidden="true"></span>
</div>
