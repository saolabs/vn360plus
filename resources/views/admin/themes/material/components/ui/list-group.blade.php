@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($data =  [])
@wrapper
<ul @class([$__VIEW_ID__ . '-e1', 'list-group', (($data['flush'] ?? false) ? 'list-group-flush' : ''), (($data['numbered'] ?? false) ? 'list-group-numbered' : '')])>
        @startMarker('reactive', 'e1l1', ['stateKey' => ['data'], 'type' => 'foreach'])
        @foreach($data['items'] ?? [] as $item)
            <li @class([$__VIEW_ID__ . "-e1l11-{$item['id']}", 'list-group-item', (($item['active'] ?? false) ? 'active' : ''), (($item['disabled'] ?? false) ? 'disabled' : '')]) @attr(['aria-current' => ($item['active'] ?? false) ? 'true' : 'false'])>
                @startMarker('reactive', "e1l11r1-{$item['id']}", ['stateKey' => [], 'type' => 'if'])
                @if(($item['icon'] ?? '') !== '')
<i @class([$__VIEW_ID__ . "-e1l11r1k11-{$item['id']}", ($item['icon']), 'align-middle', 'me-2']) @attr(['aria-hidden' => 'true'])></i>
@endif
@endMarker('reactive', "e1l11r1-{$item['id']}")
                @startMarker('output', "e1l11o1-{$item['id']}"){{ $item['label'] }}@endMarker('output', "e1l11o1-{$item['id']}")
                @startMarker('reactive', "e1l11r2-{$item['id']}", ['stateKey' => [], 'type' => 'if'])
                @if(($item['badge'] ?? '') !== '')
<span @class([$__VIEW_ID__ . "-e1l11r2k11-{$item['id']}", 'badge', 'bg-primary', 'rounded-pill', 'float-end'])>@startMarker('output', "e1l11r2k11o1-{$item['id']}"){{ $item['badge'] }}@endMarker('output', "e1l11r2k11o1-{$item['id']}")</span>
@endif
@endMarker('reactive', "e1l11r2-{$item['id']}")
                @startMarker('reactive', "e1l11r3-{$item['id']}", ['stateKey' => [], 'type' => 'if'])
                @if(($item['text'] ?? '') !== '')
<p @class([$__VIEW_ID__ . "-e1l11r3k11-{$item['id']}", 'mb-0', 'text-muted'])>@startMarker('output', "e1l11r3k11o1-{$item['id']}"){{ $item['text'] }}@endMarker('output', "e1l11r3k11o1-{$item['id']}")</p>
@endif
@endMarker('reactive', "e1l11r3-{$item['id']}")
            </li>
        @endforeach
        @endMarker('reactive', 'e1l1')
    </ul>
@endWrapper
