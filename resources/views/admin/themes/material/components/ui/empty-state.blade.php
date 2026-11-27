@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($data =  [])
@wrapper
<div @class([$__VIEW_ID__ . '-e1', 'text-center', 'p-4'])>
        @startMarker('reactive', 'e1r1', ['stateKey' => ['data'], 'type' => 'if'])
        @if(($data['icon'] ?? '') !== '')
<div @class([$__VIEW_ID__ . '-e1r1k11', 'avatar-lg', 'mx-auto', 'mb-4'])><div @class([$__VIEW_ID__ . '-e1r1k111', 'avatar-title', 'bg-light', 'text-primary', 'rounded-circle', 'fs-36'])><i @class([$__VIEW_ID__ . '-e1r1k1111', ($data['icon'])]) @attr(['aria-hidden' => 'true'])></i></div></div>
@endif
@endMarker('reactive', 'e1r1')
        <h5 @class([$__VIEW_ID__ . '-e11'])>@startMarker('output', 'e11o1'){{ $data['title'] ?? '' }}@endMarker('output', 'e11o1')</h5><p @class([$__VIEW_ID__ . '-e12', 'text-muted'])>@startMarker('output', 'e12o1'){{ $data['text'] ?? '' }}@endMarker('output', 'e12o1')</p>
        @startMarker('reactive', 'e1r2', ['stateKey' => ['data'], 'type' => 'if'])
        @if($data['action'] ?? null)
@startMarker('component', 'e1r2k1c1')
@include($__base__ . 'components.ui.button', ['data'=> $data['action']])
@endMarker('component', 'e1r2k1c1')
@endif
@endMarker('reactive', 'e1r2')
    </div>
@endWrapper
