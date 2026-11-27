@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($data =  [])
@useState($open, $data['open'] ?? false)
@useState($active, $data['active'] ?? '')
@useState($expanded, $data['expanded'] ?? [])
@useState($visible, true)
@wrapper
<div @class([$__VIEW_ID__ . '-e1', 'dropdown']) @attr(['id' => $data['id']])>
        <button @class([$__VIEW_ID__ . '-e11', 'btn', 'btn-'.($data['color'] ?? 'primary'), 'dropdown-toggle']) @attr(['type' => 'button', 'id' => ($data['id']).'-trigger', 'data-ui-trigger' => true, 'aria-expanded' => $open ? 'true' : 'false', 'aria-controls' => ($data['id']).'-menu', 'aria-haspopup' => 'menu'])>@startMarker('output', 'e11o1'){{ $data['label'] ?? '' }}@endMarker('output', 'e11o1')</button>
        @startMarker('reactive', 'e1r1', ['stateKey' => ['open'], 'type' => 'if'])
        @if($open)
<div @class([$__VIEW_ID__ . '-e1r1k11', 'dropdown-menu', 'show', (($data['align'] ?? '') === 'end' ? 'dropdown-menu-end' : '')]) @attr(['id' => ($data['id']).'-menu', 'role' => 'menu', 'aria-labelledby' => ($data['id']).'-trigger'])>
            @startMarker('reactive', 'e1r1k11l1', ['stateKey' => ['data'], 'type' => 'foreach'])
            @foreach($data['items'] ?? [] as $item)
                <button @class([$__VIEW_ID__ . "-e1r1k11l11-{$item['id']}", 'dropdown-item']) @attr(['type' => 'button', 'role' => 'menuitem']) @disabled($item['disabled'] ?? false)>
                    @startMarker('reactive', "e1r1k11l11r1-{$item['id']}", ['stateKey' => [], 'type' => 'if'])
                    @if(($item['icon'] ?? '') !== '')
<i @class([$__VIEW_ID__ . "-e1r1k11l11r1k11-{$item['id']}", ($item['icon']), 'align-middle', 'me-2']) @attr(['aria-hidden' => 'true'])></i>
@endif
@endMarker('reactive', "e1r1k11l11r1-{$item['id']}")
@startMarker('output', "e1r1k11l11o1-{$item['id']}"){{ $item['label'] }}@endMarker('output', "e1r1k11l11o1-{$item['id']}")
                </button>
            @endforeach
            @endMarker('reactive', 'e1r1k11l1')
        </div>
@endif
@endMarker('reactive', 'e1r1')
    </div>
@endWrapper
