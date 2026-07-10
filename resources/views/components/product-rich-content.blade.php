@props([
    'html' => '',
    'variant' => 'default',
    'emptyText' => 'Chưa có nội dung.',
])

@php
    // Strip out keywords section so it doesn't show in content
    $cleanHtml = preg_replace('/<p[^>]*>🔍\s*TỪ\s*KHÓA\s*LIÊN\s*QUAN\s*.+?<\/p>/ui', '', $html ?? '');
    $hasContent = trim(strip_tags($cleanHtml)) !== '';
    $class = 'product-rich-content product-rich-content--' . $variant;
@endphp

@if ($hasContent)
    <div {{ $attributes->merge(['class' => $class]) }}>
        {!! $cleanHtml !!}
    </div>
@else
    <p {{ $attributes->merge(['class' => 'text-muted fst-italic small mb-0']) }}>{{ $emptyText }}</p>
@endif
