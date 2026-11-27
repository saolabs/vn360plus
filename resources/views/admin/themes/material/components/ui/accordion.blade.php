@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($data =  [])
@useState($open, $data['open'] ?? false)
@useState($active, $data['active'] ?? '')
@useState($expanded, $data['expanded'] ?? [])
@useState($visible, true)
@wrapper
<div @class([$__VIEW_ID__ . '-e1', 'accordion', (($data['flush'] ?? false) ? 'accordion-flush' : '')]) @attr(['id' => $data['id']])>
        @startMarker('reactive', 'e1l1', ['stateKey' => ['data'], 'type' => 'foreach'])
        @foreach($data['items'] ?? [] as $item)
<div @class([$__VIEW_ID__ . "-e1l11-{$item['id']}", 'accordion-item'])>
            <h2 @class([$__VIEW_ID__ . "-e1l111-{$item['id']}", 'accordion-header'])><button @class([$__VIEW_ID__ . "-e1l1111-{$item['id']}", 'accordion-button', 'collapsed'=> !in_array($item['id'], $expanded)]) @attr(['type' => 'button', 'id' => ($data['id']).'-heading-'.($item['id']), 'aria-expanded' => in_array($item['id'], $expanded) ? 'true' : 'false', 'aria-controls' => ($data['id']).'-panel-'.($item['id'])]) @disabled($item['disabled'] ?? false)>@startMarker('output', "e1l1111o1-{$item['id']}"){{ $item['label'] }}@endMarker('output', "e1l1111o1-{$item['id']}")</button></h2>
            <div @class([$__VIEW_ID__ . "-e1l112-{$item['id']}", 'accordion-collapse collapse', 'show'=> in_array($item['id'], $expanded)]) @attr(['id' => ($data['id']).'-panel-'.($item['id']), 'role' => 'region', 'aria-labelledby' => ($data['id']).'-heading-'.($item['id'])])><div @class([$__VIEW_ID__ . "-e1l1121-{$item['id']}", 'accordion-body'])>@startMarker('output', "e1l1121o1-{$item['id']}"){{ $item['text'] ?? '' }}@endMarker('output', "e1l1121o1-{$item['id']}")</div></div>
        </div>
@endforeach
@endMarker('reactive', 'e1l1')
    </div>
@endWrapper
