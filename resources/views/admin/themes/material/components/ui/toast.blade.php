@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($data =  [])
@useState($open, $data['open'] ?? false)
@useState($active, $data['active'] ?? '')
@useState($expanded, $data['expanded'] ?? [])
@useState($visible, true)
@wrapper
@startMarker('reactive', 'r1', ['stateKey' => ['visible'], 'type' => 'if'])
@if($visible)
<div @class([$__VIEW_ID__ . '-r1k11', 'toast', 'show', (($data['color'] ?? '') !== '' ? 'bg-' : '').($data['color'] ?? '').(($data['color'] ?? '') !== '' ? ' text-white' : '')]) @attr(['id' => $data['id'], 'role' => 'status', 'aria-live' => 'polite', 'aria-atomic' => 'true'])>
        <div @class([$__VIEW_ID__ . '-r1k111', 'toast-header'])><strong @class([$__VIEW_ID__ . '-r1k1111', 'me-auto'])>@startMarker('output', 'r1k1111o1'){{ $data['title'] ?? '' }}@endMarker('output', 'r1k1111o1')</strong><small @class([$__VIEW_ID__ . '-r1k1112'])>@startMarker('output', 'r1k1112o1'){{ $data['caption'] ?? '' }}@endMarker('output', 'r1k1112o1')</small><button @class([$__VIEW_ID__ . '-r1k1113', 'btn-close']) @attr(['type' => 'button', 'aria-label' => $data['closeLabel'] ?? ''])></button></div>
        <div @class([$__VIEW_ID__ . '-r1k112', 'toast-body'])>@startMarker('output', 'r1k112o1'){{ $data['text'] ?? '' }}@endMarker('output', 'r1k112o1')</div>
    </div>
@endif
@endMarker('reactive', 'r1')
@endWrapper
