@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($data =  [])
@wrapper
<nav @class([$__VIEW_ID__ . '-e1']) @attr(['aria-label' => $data['label'] ?? ''])><ol @class([$__VIEW_ID__ . '-e11', 'breadcrumb', 'm-0'])>
        @startMarker('reactive', 'e11l1', ['stateKey' => ['data'], 'type' => 'foreach'])
        @foreach($data['items'] ?? [] as $item)
            <li @class([$__VIEW_ID__ . "-e11l11-{$item['id']}", 'breadcrumb-item', (($item['active'] ?? false) ? 'active' : '')]) @attr(['aria-current' => ($item['active'] ?? false) ? 'page' : 'false'])>
                @startMarker('reactive', "e11l11r1-{$item['id']}", ['stateKey' => [], 'type' => 'if'])
                @if(!($item['active'] ?? false) && ((str_starts_with(($item['href'] ?? ''), '/') && !str_starts_with(($item['href'] ?? ''), '//')) || str_starts_with(($item['href'] ?? ''), '#') || str_starts_with(($item['href'] ?? ''), 'https://') || str_starts_with(($item['href'] ?? ''), 'http://')))
                    <a @class([$__VIEW_ID__ . "-e11l11r1k11-{$item['id']}"]) @attr(['href' => $item['href']])>@startMarker('output', "e11l11r1k11o1-{$item['id']}"){{ $item['label'] }}@endMarker('output', "e11l11r1k11o1-{$item['id']}")</a>
                @else
@startMarker('output', "e11l11r1k2o1-{$item['id']}"){{ $item['label'] }}@endMarker('output', "e11l11r1k2o1-{$item['id']}")
@endif
@endMarker('reactive', "e11l11r1-{$item['id']}")
            </li>
        @endforeach
        @endMarker('reactive', 'e11l1')
    </ol></nav>
@endWrapper
