@php $size = $size ?? 40; @endphp
@if($user->avatar_url)
    <img src="{{ $user->avatar_url }}" alt="" class="rounded-circle flex-shrink-0" style="width: {{ $size }}px; height: {{ $size }}px; object-fit: cover;">
@else
    <span class="rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0 fw-semibold text-white" style="width: {{ $size }}px; height: {{ $size }}px; background: var(--brand); font-size: {{ round($size * 0.4) }}px;">{{ $user->initials }}</span>
@endif
