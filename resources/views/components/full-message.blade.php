@props(['text' => '', 'limit' => 160])
@php($text = (string) $text)
<div {{ $attributes->merge(['class' => 'full-message', 'style' => 'overflow-wrap: anywhere;']) }}>
    @if(mb_strlen($text) > $limit)
        <span class="full-message-short">{{ Str::limit($text, $limit) }}</span>
        <span class="full-message-text d-none" style="white-space: pre-line;">{{ $text }}</span>
        <button type="button" class="btn btn-link btn-sm p-0 align-baseline fw-semibold full-message-toggle" aria-expanded="false"
            data-label-more="{{ __('ops.request_read_full') }}" data-label-less="{{ __('ops.request_show_less') }}">{{ __('ops.request_read_full') }}</button>
    @else
        <span style="white-space: pre-line;">{{ $text }}</span>
    @endif
</div>
