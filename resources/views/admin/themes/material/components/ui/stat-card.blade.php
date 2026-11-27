@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($data =  [])
@wrapper
<div @class([$__VIEW_ID__ . '-e1', 'card', 'card-animate', (($data['filled'] ?? false) ? 'bg-' : '').(($data['filled'] ?? false) ? ($data['color'] ?? 'primary') : '')])><div @class([$__VIEW_ID__ . '-e11', 'card-body'])>
        <div @class([$__VIEW_ID__ . '-e111', 'd-flex', 'align-items-center'])><div @class([$__VIEW_ID__ . '-e1111', 'flex-grow-1', 'overflow-hidden'])><p @class([$__VIEW_ID__ . '-e11111', 'text-uppercase', 'fw-medium', 'text-truncate', 'mb-0', (($data['filled'] ?? false) ? 'text-white-50' : 'text-muted')])>@startMarker('output', 'e11111o1'){{ $data['label'] ?? '' }}@endMarker('output', 'e11111o1')</p></div>
            @startMarker('reactive', 'e111r1', ['stateKey' => ['data'], 'type' => 'if'])
            @if(($data['change'] ?? '') !== '')
<div @class([$__VIEW_ID__ . '-e111r1k11', 'flex-shrink-0'])><h5 @class([$__VIEW_ID__ . '-e111r1k111', 'fs-14', 'mb-0', (($data['filled'] ?? false) ? 'text-white' : (($data['trend'] ?? '') === 'down' ? 'text-danger' : (($data['trend'] ?? '') === 'up' ? 'text-success' : 'text-muted')))])><i @class([$__VIEW_ID__ . '-e111r1k1111', (($data['trend'] ?? '') === 'down' ? 'ri-arrow-right-down-line' : (($data['trend'] ?? '') === 'up' ? 'ri-arrow-right-up-line' : 'ri-subtract-line')), 'fs-13', 'align-middle']) @attr(['aria-hidden' => 'true'])></i> @startMarker('output', 'e111r1k111o1'){{ $data['change'] }}@endMarker('output', 'e111r1k111o1')</h5></div>
@endif
@endMarker('reactive', 'e111r1')
        </div>
        <div @class([$__VIEW_ID__ . '-e112', 'd-flex', 'align-items-end', 'justify-content-between', 'mt-4'])><div @class([$__VIEW_ID__ . '-e1121'])>
            <h4 @class([$__VIEW_ID__ . '-e11211', 'fs-22', 'fw-semibold', 'ff-secondary', 'mb-4', (($data['filled'] ?? false) ? 'text-white' : '')])>@startMarker('output', 'e11211o1'){{ $data['value'] ?? '' }}@endMarker('output', 'e11211o1')</h4>
            @startMarker('reactive', 'e1121r1', ['stateKey' => ['data'], 'type' => 'if'])
            @if(($data['caption'] ?? '') !== '')
<p @class([$__VIEW_ID__ . '-e1121r1k11', 'mb-0', (($data['filled'] ?? false) ? 'text-white-50' : 'text-muted')])>@startMarker('output', 'e1121r1k11o1'){{ $data['caption'] }}@endMarker('output', 'e1121r1k11o1')</p>
@endif
@endMarker('reactive', 'e1121r1')
            @startMarker('reactive', 'e1121r2', ['stateKey' => ['data'], 'type' => 'if'])
            @if($data['link'] ?? null)
@startMarker('component', 'e1121r2k1c1')
@include($__base__ . 'components.ui.button', ['data'=> $data['link']])
@endMarker('component', 'e1121r2k1c1')
@endif
@endMarker('reactive', 'e1121r2')
        </div>
            @startMarker('reactive', 'e112r1', ['stateKey' => ['data'], 'type' => 'if'])
            @if(($data['icon'] ?? '') !== '')
<div @class([$__VIEW_ID__ . '-e112r1k11', 'avatar-sm', 'flex-shrink-0'])><span @class([$__VIEW_ID__ . '-e112r1k111', 'avatar-title', 'rounded', 'fs-3', (($data['filled'] ?? false) ? 'bg-white-subtle text-white' : 'bg-').(($data['filled'] ?? false) ? '' : ($data['color'] ?? 'primary')).(($data['filled'] ?? false) ? '' : '-subtle text-').(($data['filled'] ?? false) ? '' : ($data['color'] ?? 'primary'))])><i @class([$__VIEW_ID__ . '-e112r1k1111', ($data['icon'])]) @attr(['aria-hidden' => 'true'])></i></span></div>
@endif
@endMarker('reactive', 'e112r1')
        </div>
    </div></div>
@endWrapper
