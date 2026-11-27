@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($data =  [])
@useState($open, $data['open'] ?? false)
@useState($active, $data['active'] ?? '')
@useState($expanded, $data['expanded'] ?? [])
@useState($visible, true)
@wrapper
@startMarker('reactive', 'r1', ['stateKey' => ['visible'], 'type' => 'if'])
@if($visible)
        <div @class([$__VIEW_ID__ . '-r1k11', 'alert', 'alert-'.($data['color'] ?? 'primary'), (($data['borderLeft'] ?? false) ? 'alert-border-left' : ''), (($data['dismissible'] ?? false) ? 'alert-dismissible' : ''), 'fade', 'show']) @attr(['id' => $data['id'], 'role' => 'alert'])>
            @startMarker('reactive', 'r1k11r1', ['stateKey' => ['data'], 'type' => 'if'])
            @if(($data['icon'] ?? '') !== '')
<i @class([$__VIEW_ID__ . '-r1k11r1k11', ($data['icon']), 'me-2', 'align-middle']) @attr(['aria-hidden' => 'true'])></i>
@endif
@endMarker('reactive', 'r1k11r1')
            @startMarker('reactive', 'r1k11r2', ['stateKey' => ['data'], 'type' => 'if'])
            @if(($data['title'] ?? '') !== '')
<strong @class([$__VIEW_ID__ . '-r1k11r2k11'])>@startMarker('output', 'r1k11r2k11o1'){{ $data['title'] }}@endMarker('output', 'r1k11r2k11o1')</strong> 
@endif
@endMarker('reactive', 'r1k11r2')
@startMarker('output', 'r1k11o1'){{ $data['text'] ?? '' }}@endMarker('output', 'r1k11o1')
            @startMarker('reactive', 'r1k11r3', ['stateKey' => ['data'], 'type' => 'if'])
            @if($data['dismissible'] ?? false)
<button @class([$__VIEW_ID__ . '-r1k11r3k11', 'btn-close']) @attr(['type' => 'button', 'aria-label' => $data['closeLabel'] ?? ''])></button>
@endif
@endMarker('reactive', 'r1k11r3')
        </div>
    @endif
    @endMarker('reactive', 'r1')
@endWrapper
