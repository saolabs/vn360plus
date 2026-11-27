@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($data =  [])
@useState($open, $data['open'] ?? false)
@useState($active, $data['active'] ?? '')
@useState($expanded, $data['expanded'] ?? [])
@useState($visible, true)
@wrapper
<div @class([$__VIEW_ID__ . '-e1']) @attr(['id' => $data['id']])>
        <button @class([$__VIEW_ID__ . '-e11', 'btn', 'btn-'.($data['color'] ?? 'primary')]) @attr(['type' => 'button', 'data-ui-trigger' => true, 'aria-haspopup' => 'dialog', 'aria-expanded' => $open ? 'true' : 'false', 'aria-controls' => ($data['id']).'-panel'])>@startMarker('output', 'e11o1'){{ $data['label'] ?? '' }}@endMarker('output', 'e11o1')</button>
        @startMarker('reactive', 'e1r1', ['stateKey' => ['open'], 'type' => 'if'])
        @if($open)
            @startMarker('reactive', 'e1r1k1r1', ['stateKey' => ['data'], 'type' => 'if'])
            @if(($data['variant'] ?? '') === 'drawer')
                <div @class([$__VIEW_ID__ . '-e1r1k1r1k11', 'offcanvas-backdrop', 'fade', 'show'])></div>
                <div @class([$__VIEW_ID__ . '-e1r1k1r1k12', 'offcanvas', 'offcanvas-'.(($data['placement'] ?? '') === 'start' ? 'start' : (($data['placement'] ?? '') === 'top' ? 'top' : (($data['placement'] ?? '') === 'bottom' ? 'bottom' : 'end'))), 'show']) @attr(['id' => ($data['id']).'-panel', 'role' => 'dialog', 'aria-modal' => 'true', 'aria-labelledby' => ($data['id']).'-title', 'tabindex' => '-1'])>
                    <div @class([$__VIEW_ID__ . '-e1r1k1r1k121', 'offcanvas-header'])><h5 @class([$__VIEW_ID__ . '-e1r1k1r1k1211', 'offcanvas-title']) @attr(['id' => ($data['id']).'-title'])>@startMarker('output', 'e1r1k1r1k1211o1'){{ $data['title'] ?? '' }}@endMarker('output', 'e1r1k1r1k1211o1')</h5><button @class([$__VIEW_ID__ . '-e1r1k1r1k1212', 'btn-close']) @attr(['type' => 'button', 'aria-label' => $data['closeLabel'] ?? ''])></button></div>
                    <div @class([$__VIEW_ID__ . '-e1r1k1r1k122', 'offcanvas-body'])><p @class([$__VIEW_ID__ . '-e1r1k1r1k1221'])>@startMarker('output', 'e1r1k1r1k1221o1'){{ $data['text'] ?? '' }}@endMarker('output', 'e1r1k1r1k1221o1')</p>
@startMarker('blockoutlet', 'e1r1k1r1k122b1')
@useBlock('body')
@endMarker('blockoutlet', 'e1r1k1r1k122b1')
</div>
                </div>
            @else
                <div @class([$__VIEW_ID__ . '-e1r1k1r1k21', 'modal-backdrop', 'fade', 'show'])></div>
                <div @class([$__VIEW_ID__ . '-e1r1k1r1k22', 'modal', 'fade', 'show', 'd-block']) @attr(['role' => 'presentation'])>
                    <div @class([$__VIEW_ID__ . '-e1r1k1r1k221', 'modal-dialog', (($data['size'] ?? '') === 'lg' ? 'modal-lg' : (($data['size'] ?? '') === 'sm' ? 'modal-sm' : (($data['size'] ?? '') === 'xl' ? 'modal-xl' : ''))), (($data['centered'] ?? false) ? 'modal-dialog-centered' : ''), (($data['scrollable'] ?? false) ? 'modal-dialog-scrollable' : '')])>
                        <div @class([$__VIEW_ID__ . '-e1r1k1r1k2211', 'modal-content']) @attr(['id' => ($data['id']).'-panel', 'role' => 'dialog', 'aria-modal' => 'true', 'aria-labelledby' => ($data['id']).'-title', 'tabindex' => '-1'])>
                            <div @class([$__VIEW_ID__ . '-e1r1k1r1k22111', 'modal-header'])><h5 @class([$__VIEW_ID__ . '-e1r1k1r1k221111', 'modal-title']) @attr(['id' => ($data['id']).'-title'])>@startMarker('output', 'e1r1k1r1k221111o1'){{ $data['title'] ?? '' }}@endMarker('output', 'e1r1k1r1k221111o1')</h5><button @class([$__VIEW_ID__ . '-e1r1k1r1k221112', 'btn-close']) @attr(['type' => 'button', 'aria-label' => $data['closeLabel'] ?? ''])></button></div>
                            <div @class([$__VIEW_ID__ . '-e1r1k1r1k22112', 'modal-body'])><p @class([$__VIEW_ID__ . '-e1r1k1r1k221121'])>@startMarker('output', 'e1r1k1r1k221121o1'){{ $data['text'] ?? '' }}@endMarker('output', 'e1r1k1r1k221121o1')</p>
@startMarker('blockoutlet', 'e1r1k1r1k22112b1')
@useBlock('body')
@endMarker('blockoutlet', 'e1r1k1r1k22112b1')
</div>
                            @startMarker('reactive', 'e1r1k1r1k2211r1', ['stateKey' => ['data'], 'type' => 'if'])
                            @if(count(($data['actions'] ?? [])) > 0)
<div @class([$__VIEW_ID__ . '-e1r1k1r1k2211r1k11', 'modal-footer'])>
@startMarker('reactive', 'e1r1k1r1k2211r1k11l1', ['stateKey' => ['data'], 'type' => 'foreach'])
@foreach($data['actions'] as $action)
@startMarker('component', "e1r1k1r1k2211r1k11l1c1-{$action['label']}")
@include($__base__ . 'components.ui.button', ['data'=> $action])
@endMarker('component', "e1r1k1r1k2211r1k11l1c1-{$action['label']}")
@endforeach
@endMarker('reactive', 'e1r1k1r1k2211r1k11l1')
</div>
@endif
@endMarker('reactive', 'e1r1k1r1k2211r1')
                        </div>
                    </div>
                </div>
            @endif
            @endMarker('reactive', 'e1r1k1r1')
        @endif
        @endMarker('reactive', 'e1r1')
    </div>
@endWrapper
