@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($data =  [])
@wrapper
<div @class([$__VIEW_ID__ . '-e1', (($data['wave'] ?? false) ? 'placeholder-wave' : 'placeholder-glow')]) @attr(['role' => 'status', 'aria-label' => $data['label'] ?? '', 'aria-busy' => 'true'])>
        @startMarker('reactive', 'e1l1', ['stateKey' => ['data'], 'type' => 'foreach'])
        @foreach($data['widths'] ?? [12, 8, 6] as $width)
            <span @class([$__VIEW_ID__ . "-e1l11-{$loop->index}", 'placeholder', 'col-'.($width), (($data['size'] ?? '') === 'sm' ? 'placeholder-sm' : (($data['size'] ?? '') === 'lg' ? 'placeholder-lg' : ''))]) @attr(['aria-hidden' => 'true'])></span>
        @endforeach
        @endMarker('reactive', 'e1l1')
        <span @class([$__VIEW_ID__ . '-e11', 'visually-hidden'])>@startMarker('output', 'e11o1'){{ $data['label'] ?? '' }}@endMarker('output', 'e11o1')</span>
    </div>
@endWrapper
