@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($data =  [])
@wrapper
<span @class([$__VIEW_ID__ . '-e1', 'badge', 'bg-'.($data['color'] ?? 'primary').(($data['soft'] ?? false) ? '-subtle text-' : '').(($data['soft'] ?? false) ? ($data['color'] ?? 'primary') : ''), (($data['rounded'] ?? false) ? 'rounded-pill' : '')])>
        @startMarker('reactive', 'e1r1', ['stateKey' => ['data'], 'type' => 'if'])
        @if(($data['icon'] ?? '') !== '')
<i @class([$__VIEW_ID__ . '-e1r1k11', ($data['icon']), 'me-1']) @attr(['aria-hidden' => 'true'])></i>
@endif
@endMarker('reactive', 'e1r1')
@startMarker('output', 'e1o1'){{ $data['label'] ?? '' }}@endMarker('output', 'e1o1')
    </span>
@endWrapper
