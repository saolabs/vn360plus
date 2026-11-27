@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($data =  [])
@php($totalPages = ($data['totalPages'] ?? 1) < 1 ? 1 : ($data['totalPages'] ?? 1))
@wrapper
<nav @class([$__VIEW_ID__ . '-e1']) @attr(['aria-label' => $data['label'] ?? ''])><ul @class([$__VIEW_ID__ . '-e11', 'pagination', (($data['size'] ?? '') === 'sm' ? 'pagination-sm' : ''), 'mb-0'])>
        <li @class([$__VIEW_ID__ . '-e111', 'page-item', 'disabled'=> ($data['page'] ?? 1) <= 1])><button @class([$__VIEW_ID__ . '-e1111', 'page-link']) @attr(['type' => 'button']) @disabled(($data['page'] ?? 1) <= 1)>@startMarker('output', 'e1111o1'){{ $data['previousLabel'] ?? '' }}@endMarker('output', 'e1111o1')</button></li>
        @startMarker('reactive', 'e11l1', ['stateKey' => ['data'], 'type' => 'foreach'])
        @foreach($data['pages'] ?? [] as $item)
            <li @class([$__VIEW_ID__ . "-e11l11-{$item}", 'page-item', 'active'=> ($data['page'] ?? 1) === $item])><button @class([$__VIEW_ID__ . "-e11l111-{$item}", 'page-link']) @attr(['type' => 'button', 'aria-current' => ($data['page'] ?? 1) === $item ? 'page' : 'false'])>@startMarker('output', "e11l111o1-{$item}"){{ $item }}@endMarker('output', "e11l111o1-{$item}")</button></li>
        @endforeach
        @endMarker('reactive', 'e11l1')
        <li @class([$__VIEW_ID__ . '-e112', 'page-item', 'disabled'=> ($data['page'] ?? 1) >= $totalPages])><button @class([$__VIEW_ID__ . '-e1121', 'page-link']) @attr(['type' => 'button']) @disabled(($data['page'] ?? 1) >= $totalPages)>@startMarker('output', 'e1121o1'){{ $data['nextLabel'] ?? '' }}@endMarker('output', 'e1121o1')</button></li>
    </ul></nav>
@endWrapper
