@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($data =  [])
@php($href = (str_starts_with(($data['href'] ?? ''), '/') && !str_starts_with(($data['href'] ?? ''), '//')) || str_starts_with(($data['href'] ?? ''), 'https://') || str_starts_with(($data['href'] ?? ''), 'http://') || str_starts_with(($data['href'] ?? ''), '#') ? ($data['href'] ?? '') : '')
@wrapper
@startMarker('reactive', 'r1', ['stateKey' => ['data', 'href'], 'type' => 'if'])
@if($href !== '' && !($data['disabled'] ?? false) && !($data['loading'] ?? false))
        <a @class([$__VIEW_ID__ . '-r1k11', 'btn', (($data['variant'] ?? '') === 'outline' ? 'btn-outline-' : (($data['variant'] ?? '') === 'soft' ? 'btn-soft-' : (($data['variant'] ?? '') === 'ghost' ? 'btn-ghost-' : 'btn-'))).($data['color'] ?? 'primary'), (($data['size'] ?? '') === 'sm' ? 'btn-sm' : (($data['size'] ?? '') === 'lg' ? 'btn-lg' : '')), (($data['rounded'] ?? false) ? 'rounded-pill' : ''), (($data['iconOnly'] ?? false) ? 'btn-icon' : '')]) @attr(['href' => $href, 'aria-label' => $data['label'] ?? ''])>
            @startMarker('reactive', 'r1k11r1', ['stateKey' => ['data'], 'type' => 'if'])
            @if(($data['icon'] ?? '') !== '')
<i @class([$__VIEW_ID__ . '-r1k11r1k11', ($data['icon']), (($data['iconOnly'] ?? false) ? '' : 'align-bottom me-1')]) @attr(['aria-hidden' => 'true'])></i>
@endif
@endMarker('reactive', 'r1k11r1')
            @startMarker('reactive', 'r1k11r2', ['stateKey' => ['data'], 'type' => 'if'])
            @if(!($data['iconOnly'] ?? false))
@startMarker('output', 'r1k11r2k1o1'){{ $data['label'] ?? '' }}@endMarker('output', 'r1k11r2k1o1')
@endif
@endMarker('reactive', 'r1k11r2')
        </a>
    @else
        <button @class([$__VIEW_ID__ . '-r1k21', 'btn', (($data['variant'] ?? '') === 'outline' ? 'btn-outline-' : (($data['variant'] ?? '') === 'soft' ? 'btn-soft-' : (($data['variant'] ?? '') === 'ghost' ? 'btn-ghost-' : 'btn-'))).($data['color'] ?? 'primary'), (($data['size'] ?? '') === 'sm' ? 'btn-sm' : (($data['size'] ?? '') === 'lg' ? 'btn-lg' : '')), (($data['rounded'] ?? false) ? 'rounded-pill' : ''), (($data['iconOnly'] ?? false) ? 'btn-icon' : '')]) @attr(['type' => ($data['type'] ?? '') === 'submit' ? 'submit' : (($data['type'] ?? '') === 'reset' ? 'reset' : 'button'), 'aria-label' => $data['label'] ?? '', 'aria-busy' => ($data['loading'] ?? false) ? 'true' : 'false']) @disabled(($data['disabled'] ?? false) || ($data['loading'] ?? false))>
            @startMarker('reactive', 'r1k21r1', ['stateKey' => ['data'], 'type' => 'if'])
            @if($data['loading'] ?? false)
<span @class([$__VIEW_ID__ . '-r1k21r1k11', 'spinner-border', 'spinner-border-sm', (($data['iconOnly'] ?? false) ? '' : 'me-1')]) @attr(['aria-hidden' => 'true'])></span>
            @elseif(($data['icon'] ?? '') !== '')
<i @class([$__VIEW_ID__ . '-r1k21r1k21', ($data['icon']), (($data['iconOnly'] ?? false) ? '' : 'align-bottom me-1')]) @attr(['aria-hidden' => 'true'])></i>
@endif
@endMarker('reactive', 'r1k21r1')
            @startMarker('reactive', 'r1k21r2', ['stateKey' => ['data'], 'type' => 'if'])
            @if(!($data['iconOnly'] ?? false))
@startMarker('output', 'r1k21r2k1o1'){{ $data['label'] ?? '' }}@endMarker('output', 'r1k21r2k1o1')
@endif
@endMarker('reactive', 'r1k21r2')
        </button>
    @endif
    @endMarker('reactive', 'r1')
@endWrapper
