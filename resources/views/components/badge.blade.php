@props(['type' => 'playing'])
<span {{ $attributes->merge(['class' => 'badge-status badge-'.$type]) }}>{{ str_replace('_', ' ', $slot ?: $type) }}</span>
