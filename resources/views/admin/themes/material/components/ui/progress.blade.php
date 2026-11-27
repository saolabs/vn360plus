@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($data =  [])
@php($percent = ($data['value'] ?? 0) < 0 ? 0 : (($data['value'] ?? 0) > 100 ? 100 : ($data['value'] ?? 0)))
@wrapper
<div @class([$__VIEW_ID__ . '-e1', 'progress', (($data['size'] ?? '') === 'sm' ? 'progress-sm' : (($data['size'] ?? '') === 'lg' ? 'progress-lg' : ''))]) @attr(['aria-label' => $data['label'] ?? ''])>
        <div @class([$__VIEW_ID__ . '-e11', 'progress-bar', 'bg-'.($data['color'] ?? 'primary'), (($data['striped'] ?? false) ? 'progress-bar-striped' : ''), (($data['animated'] ?? false) ? 'progress-bar-animated' : '')]) @attr(['role' => 'progressbar', 'style' => 'width: '.($percent).'%', 'aria-valuenow' => $percent, 'aria-valuemin' => '0', 'aria-valuemax' => '100', 'aria-label' => $data['label'] ?? ''])>@startMarker('output', 'e11o1'){{ ($data['showValue'] ?? false) ? $percent : '' }}@endMarker('output', 'e11o1')@startMarker('output', 'e11o2'){{ ($data['showValue'] ?? false) ? '%' : '' }}@endMarker('output', 'e11o2')</div>
    </div>
@endWrapper
