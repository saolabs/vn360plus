@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($data =  [])
@php($src = (str_starts_with(($data['src'] ?? ''), '/') && !str_starts_with(($data['src'] ?? ''), '//')) || str_starts_with(($data['src'] ?? ''), 'https://') || str_starts_with(($data['src'] ?? ''), 'http://') ? ($data['src'] ?? '') : '')
@wrapper
<div @class([$__VIEW_ID__ . '-e1', (($data['size'] ?? '') === 'lg' ? 'avatar-lg' : (($data['size'] ?? '') === 'xs' ? 'avatar-xs' : (($data['size'] ?? '') === 'md' ? 'avatar-md' : 'avatar-sm')))])>
        @startMarker('reactive', 'e1r1', ['stateKey' => ['src'], 'type' => 'if'])
        @if($src !== '')
<img @class([$__VIEW_ID__ . '-e1r1k11', 'img-fluid', (($data['rounded'] ?? true) ? 'rounded-circle' : 'rounded')]) @attr(['src' => $src, 'alt' => $data['label'] ?? ''])>
        @else
<span @class([$__VIEW_ID__ . '-e1r1k21', 'avatar-title', 'bg-'.($data['color'] ?? 'primary').'-subtle', 'text-'.($data['color'] ?? 'primary'), (($data['rounded'] ?? true) ? 'rounded-circle' : 'rounded')]) @attr(['aria-label' => $data['label'] ?? ''])>
            @startMarker('reactive', 'e1r1k21r1', ['stateKey' => ['data'], 'type' => 'if'])
            @if(($data['icon'] ?? '') !== '')
<i @class([$__VIEW_ID__ . '-e1r1k21r1k11', ($data['icon']), 'fs-20']) @attr(['aria-hidden' => 'true'])></i>
@else
@startMarker('output', 'e1r1k21r1k2o1'){{ $data['initials'] ?? '' }}@endMarker('output', 'e1r1k21r1k2o1')
@endif
@endMarker('reactive', 'e1r1k21r1')
        </span>
@endif
@endMarker('reactive', 'e1r1')
    </div>
@endWrapper
