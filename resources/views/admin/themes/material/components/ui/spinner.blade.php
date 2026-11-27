@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($data =  [])
@wrapper
<span @class([$__VIEW_ID__ . '-e1', (($data['grow'] ?? false) ? 'spinner-grow' : 'spinner-border'), 'text-'.($data['color'] ?? 'primary'), (($data['small'] ?? false) ? (($data['grow'] ?? false) ? 'spinner-grow-sm' : 'spinner-border-sm') : '')]) @attr(['role' => 'status'])><span @class([$__VIEW_ID__ . '-e11', 'visually-hidden'])>@startMarker('output', 'e11o1'){{ $data['label'] ?? '' }}@endMarker('output', 'e11o1')</span></span>
@endWrapper
