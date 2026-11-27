@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($data =  [])
@useState($open, $data['open'] ?? false)
@useState($active, $data['active'] ?? '')
@useState($expanded, $data['expanded'] ?? [])
@useState($visible, true)
@wrapper
<div @class([$__VIEW_ID__ . '-e1']) @attr(['id' => $data['id']])>
        <ul @class([$__VIEW_ID__ . '-e11', 'nav', (($data['variant'] ?? '') === 'pills' ? 'nav-pills' : (($data['variant'] ?? '') === 'line' ? 'nav-tabs nav-justified nav-border-top nav-border-top-primary' : 'nav-tabs')), 'mb-3']) @attr(['role' => 'tablist', 'aria-label' => $data['label'] ?? ''])>
            @startMarker('reactive', 'e11l1', ['stateKey' => ['data'], 'type' => 'foreach'])
            @foreach($data['items'] ?? [] as $item)
<li @class([$__VIEW_ID__ . "-e11l11-{$item['id']}", 'nav-item']) @attr(['role' => 'presentation'])><button @class([$__VIEW_ID__ . "-e11l111-{$item['id']}", 'nav-link', 'active'=> $active === $item['id']]) @attr(['type' => 'button', 'id' => ($data['id']).'-tab-'.($item['id']), 'role' => 'tab', 'aria-selected' => $active === $item['id'] ? 'true' : 'false', 'aria-controls' => ($data['id']).'-panel-'.($item['id']), 'tabindex' => $active === $item['id'] ? '0' : '-1']) @disabled($item['disabled'] ?? false)>
                @startMarker('reactive', "e11l111r1-{$item['id']}", ['stateKey' => [], 'type' => 'if'])
                @if(($item['icon'] ?? '') !== '')
<i @class([$__VIEW_ID__ . "-e11l111r1k11-{$item['id']}", ($item['icon']), 'align-middle', 'me-1']) @attr(['aria-hidden' => 'true'])></i>
@endif
@endMarker('reactive', "e11l111r1-{$item['id']}")
@startMarker('output', "e11l111o1-{$item['id']}"){{ $item['label'] }}@endMarker('output', "e11l111o1-{$item['id']}")
            </button></li>
@endforeach
@endMarker('reactive', 'e11l1')
        </ul>
        <div @class([$__VIEW_ID__ . '-e12', 'tab-content', 'text-muted'])>
@startMarker('reactive', 'e12l1', ['stateKey' => ['data'], 'type' => 'foreach'])
@foreach($data['items'] ?? [] as $item)
            <div @class([$__VIEW_ID__ . "-e12l11-{$item['id']}", 'tab-pane', 'active show'=> $active === $item['id']]) @attr(['id' => ($data['id']).'-panel-'.($item['id']), 'role' => 'tabpanel', 'aria-labelledby' => ($data['id']).'-tab-'.($item['id']), 'tabindex' => '0'])><p @class([$__VIEW_ID__ . "-e12l111-{$item['id']}", 'mb-0'])>@startMarker('output', "e12l111o1-{$item['id']}"){{ $item['text'] ?? '' }}@endMarker('output', "e12l111o1-{$item['id']}")</p></div>
        @endforeach
        @endMarker('reactive', 'e12l1')
</div>
    </div>
@endWrapper
