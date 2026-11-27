@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($data =  [])
@php($image = (str_starts_with(($data['image'] ?? ''), '/') && !str_starts_with(($data['image'] ?? ''), '//')) || str_starts_with(($data['image'] ?? ''), 'https://') || str_starts_with(($data['image'] ?? ''), 'http://') ? ($data['image'] ?? '') : '')
@wrapper
<div @class([$__VIEW_ID__ . '-e1', 'card', (($data['color'] ?? '') !== '' ? 'border-' : '').($data['color'] ?? '')])>
        @startMarker('reactive', 'e1r1', ['stateKey' => ['data'], 'type' => 'if'])
        @if(($data['header'] ?? '') !== '')
<div @class([$__VIEW_ID__ . '-e1r1k11', 'card-header'])><h4 @class([$__VIEW_ID__ . '-e1r1k111', 'card-title', 'mb-0'])>@startMarker('output', 'e1r1k111o1'){{ $data['header'] }}@endMarker('output', 'e1r1k111o1')</h4></div>
@endif
@endMarker('reactive', 'e1r1')
        @startMarker('reactive', 'e1r2', ['stateKey' => ['data', 'image'], 'type' => 'if'])
        @if($image !== '' && ($data['imagePosition'] ?? 'top') === 'top')
<img @class([$__VIEW_ID__ . '-e1r2k11', 'card-img-top', 'img-fluid']) @attr(['src' => $image, 'alt' => $data['imageAlt'] ?? ''])>
@endif
@endMarker('reactive', 'e1r2')
        @startMarker('reactive', 'e1r3', ['stateKey' => ['data'], 'type' => 'if'])
        @if(($data['imagePosition'] ?? '') === 'middle' && (($data['title'] ?? '') !== '' || ($data['subtitle'] ?? '') !== ''))
            <div @class([$__VIEW_ID__ . '-e1r3k11', 'card-body'])>
                @startMarker('reactive', 'e1r3k11r1', ['stateKey' => ['data'], 'type' => 'if'])
                @if(($data['title'] ?? '') !== '')
<h4 @class([$__VIEW_ID__ . '-e1r3k11r1k11', 'card-title', 'mb-2'])>@startMarker('output', 'e1r3k11r1k11o1'){{ $data['title'] }}@endMarker('output', 'e1r3k11r1k11o1')</h4>
@endif
@endMarker('reactive', 'e1r3k11r1')
                @startMarker('reactive', 'e1r3k11r2', ['stateKey' => ['data'], 'type' => 'if'])
                @if(($data['subtitle'] ?? '') !== '')
<h6 @class([$__VIEW_ID__ . '-e1r3k11r2k11', 'card-subtitle', 'text-muted'])>@startMarker('output', 'e1r3k11r2k11o1'){{ $data['subtitle'] }}@endMarker('output', 'e1r3k11r2k11o1')</h6>
@endif
@endMarker('reactive', 'e1r3k11r2')
            </div>
        @endif
        @endMarker('reactive', 'e1r3')
        @startMarker('reactive', 'e1r4', ['stateKey' => ['data', 'image'], 'type' => 'if'])
        @if($image !== '' && ($data['imagePosition'] ?? '') === 'middle')
<img @class([$__VIEW_ID__ . '-e1r4k11', 'img-fluid']) @attr(['src' => $image, 'alt' => $data['imageAlt'] ?? ''])>
@endif
@endMarker('reactive', 'e1r4')
        @startMarker('reactive', 'e1r5', ['stateKey' => ['data'], 'type' => 'if'])
        @if(($data['text'] ?? '') !== '' || ($data['actionsInBody'] ?? false) || (($data['imagePosition'] ?? '') !== 'middle' && (($data['title'] ?? '') !== '' || ($data['subtitle'] ?? '') !== '')))
            <div @class([$__VIEW_ID__ . '-e1r5k11', 'card-body'])>
                @startMarker('reactive', 'e1r5k11r1', ['stateKey' => ['data'], 'type' => 'if'])
                @if(($data['imagePosition'] ?? '') !== 'middle')
                    @startMarker('reactive', 'e1r5k11r1k1r1', ['stateKey' => ['data'], 'type' => 'if'])
                    @if(($data['title'] ?? '') !== '')
<h4 @class([$__VIEW_ID__ . '-e1r5k11r1k1r1k11', 'card-title', 'mb-2'])>@startMarker('output', 'e1r5k11r1k1r1k11o1'){{ $data['title'] }}@endMarker('output', 'e1r5k11r1k1r1k11o1')</h4>
@endif
@endMarker('reactive', 'e1r5k11r1k1r1')
                    @startMarker('reactive', 'e1r5k11r1k1r2', ['stateKey' => ['data'], 'type' => 'if'])
                    @if(($data['subtitle'] ?? '') !== '')
<h6 @class([$__VIEW_ID__ . '-e1r5k11r1k1r2k11', 'card-subtitle', 'text-muted', 'mb-2'])>@startMarker('output', 'e1r5k11r1k1r2k11o1'){{ $data['subtitle'] }}@endMarker('output', 'e1r5k11r1k1r2k11o1')</h6>
@endif
@endMarker('reactive', 'e1r5k11r1k1r2')
                @endif
                @endMarker('reactive', 'e1r5k11r1')
                <p @class([$__VIEW_ID__ . '-e1r5k111', 'card-text', (($data['actionsInBody'] ?? false) ? '' : 'mb-0')])>@startMarker('output', 'e1r5k111o1'){{ $data['text'] ?? '' }}@endMarker('output', 'e1r5k111o1')</p>
                @startMarker('reactive', 'e1r5k11r2', ['stateKey' => ['data'], 'type' => 'if'])
                @if($data['actionsInBody'] ?? false)
<div @class([$__VIEW_ID__ . '-e1r5k11r2k11', 'd-flex', 'justify-content-end', 'flex-wrap', 'gap-2'])>
                    @startMarker('reactive', 'e1r5k11r2k11l1', ['stateKey' => ['data'], 'type' => 'foreach'])
                    @foreach($data['actions'] ?? [] as $action)
@startMarker('component', "e1r5k11r2k11l1c1-{$action['label']}")
@include($__base__ . 'components.ui.button', ['data'=> $action])
@endMarker('component', "e1r5k11r2k11l1c1-{$action['label']}")
@endforeach
@endMarker('reactive', 'e1r5k11r2k11l1')
                </div>
@endif
@endMarker('reactive', 'e1r5k11r2')
            </div>
        @endif
        @endMarker('reactive', 'e1r5')
        @startMarker('reactive', 'e1r6', ['stateKey' => ['data'], 'type' => 'if'])
        @if(count(($data['items'] ?? [])) > 0)
@startMarker('component', 'e1r6k1c1')
@include($__base__ . 'components.ui.list-group', ['data'=> ['flush'=> true, 'items'=> $data['items']]])
@endMarker('component', 'e1r6k1c1')
@endif
@endMarker('reactive', 'e1r6')
        @startMarker('reactive', 'e1r7', ['stateKey' => ['data', 'image'], 'type' => 'if'])
        @if($image !== '' && ($data['imagePosition'] ?? '') === 'bottom')
<img @class([$__VIEW_ID__ . '-e1r7k11', 'card-img-bottom', 'img-fluid']) @attr(['src' => $image, 'alt' => $data['imageAlt'] ?? ''])>
@endif
@endMarker('reactive', 'e1r7')
        @startMarker('reactive', 'e1r8', ['stateKey' => ['data'], 'type' => 'if'])
        @if(!($data['actionsInBody'] ?? false) && count(($data['actions'] ?? [])) > 0)
<div @class([$__VIEW_ID__ . '-e1r8k11', 'card-footer', 'd-flex', 'flex-wrap', 'gap-2'])>
            @startMarker('reactive', 'e1r8k11l1', ['stateKey' => ['data'], 'type' => 'foreach'])
            @foreach($data['actions'] as $action)
                @startMarker('reactive', "e1r8k11l1r1-{$action['label']}", ['stateKey' => [], 'type' => 'if'])
                @if((str_starts_with(($action['href'] ?? ''), '/') && !str_starts_with(($action['href'] ?? ''), '//')) || str_starts_with(($action['href'] ?? ''), '#') || str_starts_with(($action['href'] ?? ''), 'https://') || str_starts_with(($action['href'] ?? ''), 'http://'))
                    <a @class([$__VIEW_ID__ . "-e1r8k11l1r1k11-{$action['label']}", 'card-link', 'link-'.(($action['color'] ?? '') === 'link' ? 'secondary' : ($action['color'] ?? 'secondary'))]) @attr(['href' => $action['href']])>@startMarker('output', "e1r8k11l1r1k11o1-{$action['label']}"){{ $action['label'] }}@endMarker('output', "e1r8k11l1r1k11o1-{$action['label']}") 
@startMarker('reactive', "e1r8k11l1r1k11r1-{$action['label']}", ['stateKey' => [], 'type' => 'if'])
@if(($action['icon'] ?? '') !== '')
<i @class([$__VIEW_ID__ . "-e1r8k11l1r1k11r1k11-{$action['label']}", ($action['icon']), 'ms-1', 'align-middle', 'lh-1']) @attr(['aria-hidden' => 'true'])></i>
@endif
@endMarker('reactive', "e1r8k11l1r1k11r1-{$action['label']}")
</a>
                @else
                    <button @class([$__VIEW_ID__ . "-e1r8k11l1r1k21-{$action['label']}", 'btn', 'btn-link', 'p-0', 'shadow-none', 'card-link', 'link-'.(($action['color'] ?? '') === 'link' ? 'secondary' : ($action['color'] ?? 'secondary'))]) @attr(['type' => 'button']) @disabled($action['disabled'] ?? false)>@startMarker('output', "e1r8k11l1r1k21o1-{$action['label']}"){{ $action['label'] }}@endMarker('output', "e1r8k11l1r1k21o1-{$action['label']}") 
@startMarker('reactive', "e1r8k11l1r1k21r1-{$action['label']}", ['stateKey' => [], 'type' => 'if'])
@if(($action['icon'] ?? '') !== '')
<i @class([$__VIEW_ID__ . "-e1r8k11l1r1k21r1k11-{$action['label']}", ($action['icon']), 'ms-1', 'align-middle', 'lh-1']) @attr(['aria-hidden' => 'true'])></i>
@endif
@endMarker('reactive', "e1r8k11l1r1k21r1-{$action['label']}")
</button>
                @endif
                @endMarker('reactive', "e1r8k11l1r1-{$action['label']}")
            @endforeach
            @endMarker('reactive', 'e1r8k11l1')
        </div>
@endif
@endMarker('reactive', 'e1r8')
    </div>
@endWrapper
