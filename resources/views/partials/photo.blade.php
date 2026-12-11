@if($url)
    <img src="{{ $url }}" alt="" class="w-100" style="height: {{ $height }}px; object-fit: cover;">
@else
    <div class="d-flex align-items-center justify-content-center bg-secondary-subtle" style="height: {{ $height }}px; font-size: 48px;">🏀</div>
@endif
