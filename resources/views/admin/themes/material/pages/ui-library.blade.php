@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($samples =  [], $navigation =  [], $currentPage =  '', $brand =  '', $branding =  [], $locales =  [], $dictionaryPattern =  '', $uiLocale =  '', $account =  [])
@await
        @section('meta:title', text('admin.ui.title'))
    @extends($__base__ . 'layouts.shell', ['navigation'=> $navigation, 'currentPage'=> $currentPage, 'brand'=> $brand, 'branding'=> $branding, 'locales'=> $locales, 'dictionaryPattern'=> $dictionaryPattern, 'uiLocale'=> $uiLocale, 'account'=> $account])
    @block('heading')
<h1 @class([$__VIEW_ID__ . '-sheading-1']) @attr(['id' => 'admin-page-title'])>{{ text('admin.ui.title') }}</h1>
@endblock
    @block('content')
        <p @class([$__VIEW_ID__ . '-scontent-1', 'text-muted'])>Velzon Material · UI samples</p>
        <div @class([$__VIEW_ID__ . '-scontent-2', 'row']) @attr(['id' => 'ui-cards'])>
            @startMarker('reactive', 'scontent-2l1', ['stateKey' => ['samples'], 'type' => 'foreach'])
            @foreach($samples['cards'] ?? [] as $card)
<div @class([$__VIEW_ID__ . "-scontent-2l11-{$card['id']}", 'col-sm-6', 'col-xl-3'])>
@startMarker('component', "scontent-2l11c1-{$card['id']}")
@include($__base__ . 'components.ui.card', ['data'=> $card])
@endMarker('component', "scontent-2l11c1-{$card['id']}")
</div>
@endforeach
@endMarker('reactive', 'scontent-2l1')
        </div>
        <div @class([$__VIEW_ID__ . '-scontent-3', 'row'])>
            @startMarker('reactive', 'scontent-3l1', ['stateKey' => ['samples'], 'type' => 'foreach'])
            @foreach($samples['stats'] ?? [] as $stat)
<div @class([$__VIEW_ID__ . "-scontent-3l11-{$stat['label']}", 'col-sm-6', 'col-xl-3'])>
@startMarker('component', "scontent-3l11c1-{$stat['label']}")
@include($__base__ . 'components.ui.stat-card', ['data'=> $stat])
@endMarker('component', "scontent-3l11c1-{$stat['label']}")
</div>
@endforeach
@endMarker('reactive', 'scontent-3l1')
        </div>
        @startMarker('reactive', 'scontent-l1', ['stateKey' => ['samples'], 'type' => 'foreach'])
        @foreach($samples['variants'] ?? [] as $variant)
<div @class([$__VIEW_ID__ . "-scontent-l11-{$variant['id']}", 'card'])><div @class([$__VIEW_ID__ . "-scontent-l111-{$variant['id']}", 'card-header'])><h4 @class([$__VIEW_ID__ . "-scontent-l1111-{$variant['id']}", 'card-title', 'mb-0'])>@startMarker('output', "scontent-l1111o1-{$variant['id']}"){{ $variant['title'] }}@endMarker('output', "scontent-l1111o1-{$variant['id']}")</h4></div><div @class([$__VIEW_ID__ . "-scontent-l112-{$variant['id']}", 'card-body', 'd-flex', 'flex-wrap', 'gap-2'])>
            @startMarker('reactive', "scontent-l112l1-{$variant['id']}", ['stateKey' => ['samples'], 'type' => 'foreach'])
            @foreach($samples['colors'] ?? [] as $color)
                @startMarker('component', "scontent-l112l1c1-{$variant['id']}-{$color}")
                @include($__base__ . 'components.ui.button', ['data'=> ['label'=> $color, 'color'=> $color, 'variant'=> $variant['id'] === 'solid-rounded' ? 'solid' : $variant['id'], 'rounded'=> $variant['rounded'], 'action'=> $variant['id'] . ':' . $color]])
                @endMarker('component', "scontent-l112l1c1-{$variant['id']}-{$color}")
            @endforeach
            @endMarker('reactive', "scontent-l112l1-{$variant['id']}")
        </div></div>
@endforeach
@endMarker('reactive', 'scontent-l1')
        <div @class([$__VIEW_ID__ . '-scontent-4', 'card'])><div @class([$__VIEW_ID__ . '-scontent-41', 'card-header'])><h4 @class([$__VIEW_ID__ . '-scontent-411', 'card-title', 'mb-0'])>Button sizes, icons and states</h4></div><div @class([$__VIEW_ID__ . '-scontent-42', 'card-body', 'd-flex', 'flex-wrap', 'align-items-center', 'gap-2'])>
            @startMarker('component', 'scontent-42c1')
            @include($__base__ . 'components.ui.button', ['data'=> ['label'=> 'Small', 'size'=> 'sm']])
            @endMarker('component', 'scontent-42c1')
            @startMarker('component', 'scontent-42c2')
            @include($__base__ . 'components.ui.button', ['data'=> ['label'=> 'Large', 'size'=> 'lg', 'icon'=> 'ri-add-line']])
            @endMarker('component', 'scontent-42c2')
            @startMarker('component', 'scontent-42c3')
            @include($__base__ . 'components.ui.button', ['data'=> ['label'=> 'Edit', 'icon'=> 'ri-edit-2-line', 'iconOnly'=> true, 'color'=> 'success', 'variant'=> 'ghost']])
            @endMarker('component', 'scontent-42c3')
            @startMarker('component', 'scontent-42c4')
            @include($__base__ . 'components.ui.button', ['data'=> ['label'=> 'Loading', 'loading'=> true]])
            @endMarker('component', 'scontent-42c4')
            @startMarker('component', 'scontent-42c5')
            @include($__base__ . 'components.ui.button', ['data'=> ['label'=> 'Disabled', 'disabled'=> true]])
            @endMarker('component', 'scontent-42c5')
        </div></div>
        <div @class([$__VIEW_ID__ . '-scontent-5', 'row'])><div @class([$__VIEW_ID__ . '-scontent-51', 'col-lg-6'])><div @class([$__VIEW_ID__ . '-scontent-511', 'card'])><div @class([$__VIEW_ID__ . '-scontent-5111', 'card-header'])><h4 @class([$__VIEW_ID__ . '-scontent-51111', 'card-title', 'mb-0'])>Alerts</h4></div><div @class([$__VIEW_ID__ . '-scontent-5112', 'card-body'])>
            @startMarker('reactive', 'scontent-5112l1', ['stateKey' => ['samples'], 'type' => 'foreach'])
            @foreach($samples['alerts'] ?? [] as $alert)
@startMarker('component', "scontent-5112l1c1-{$alert['id']}")
@include($__base__ . 'components.ui.alert', ['data'=> $alert])
@endMarker('component', "scontent-5112l1c1-{$alert['id']}")
@endforeach
@endMarker('reactive', 'scontent-5112l1')
        </div></div></div>
        <div @class([$__VIEW_ID__ . '-scontent-52', 'col-lg-6'])><div @class([$__VIEW_ID__ . '-scontent-521', 'card'])><div @class([$__VIEW_ID__ . '-scontent-5211', 'card-header'])><h4 @class([$__VIEW_ID__ . '-scontent-52111', 'card-title', 'mb-0'])>Badges and Avatars</h4></div><div @class([$__VIEW_ID__ . '-scontent-5212', 'card-body'])>
            <div @class([$__VIEW_ID__ . '-scontent-52121', 'd-flex', 'flex-wrap', 'gap-2', 'mb-4'])>
@startMarker('reactive', 'scontent-52121l1', ['stateKey' => ['samples'], 'type' => 'foreach'])
@foreach($samples['colors'] ?? [] as $color)
@startMarker('component', "scontent-52121l1c1-{$color}")
@include($__base__ . 'components.ui.badge', ['data'=> ['label'=> $color, 'color'=> $color, 'soft'=> true, 'rounded'=> true]])
@endMarker('component', "scontent-52121l1c1-{$color}")
@endforeach
@endMarker('reactive', 'scontent-52121l1')
</div>
            <div @class([$__VIEW_ID__ . '-scontent-52122', 'd-flex', 'flex-wrap', 'gap-3'])>
@startMarker('reactive', 'scontent-52122l1', ['stateKey' => ['samples'], 'type' => 'foreach'])
@foreach($samples['colors'] ?? [] as $color)
@startMarker('component', "scontent-52122l1c1-{$color}")
@include($__base__ . 'components.ui.avatar', ['data'=> ['initials'=> 'UI', 'label'=> $color, 'color'=> $color]])
@endMarker('component', "scontent-52122l1c1-{$color}")
@endforeach
@endMarker('reactive', 'scontent-52122l1')
</div>
        </div></div>
        <div @class([$__VIEW_ID__ . '-scontent-522', 'card'])><div @class([$__VIEW_ID__ . '-scontent-5221', 'card-header'])><h4 @class([$__VIEW_ID__ . '-scontent-52211', 'card-title', 'mb-0'])>Dropdown, Modal and Offcanvas</h4></div><div @class([$__VIEW_ID__ . '-scontent-5222', 'card-body', 'd-flex', 'flex-wrap', 'gap-3'])>
            @startMarker('component', 'scontent-5222c1')
            @include($__base__ . 'components.ui.dropdown', ['data'=> $samples['dropdown']])
            @endMarker('component', 'scontent-5222c1')
            @startMarker('component', 'scontent-5222c2')
            @include($__base__ . 'components.ui.dialog', ['data'=> $samples['dialog']])
            @endMarker('component', 'scontent-5222c2')
            @startMarker('component', 'scontent-5222c3')
            @include($__base__ . 'components.ui.dialog', ['data'=> $samples['drawer']])
            @endMarker('component', 'scontent-5222c3')
        </div></div></div></div>
        <div @class([$__VIEW_ID__ . '-scontent-6', 'row'])><div @class([$__VIEW_ID__ . '-scontent-61', 'col-lg-6'])><div @class([$__VIEW_ID__ . '-scontent-611', 'card'])><div @class([$__VIEW_ID__ . '-scontent-6111', 'card-header'])><h4 @class([$__VIEW_ID__ . '-scontent-61111', 'card-title', 'mb-0'])>Tabs</h4></div><div @class([$__VIEW_ID__ . '-scontent-6112', 'card-body'])>
@startMarker('component', 'scontent-6112c1')
@include($__base__ . 'components.ui.tabs', ['data'=> $samples['tabs']])
@endMarker('component', 'scontent-6112c1')
</div></div></div>
        <div @class([$__VIEW_ID__ . '-scontent-62', 'col-lg-6'])><div @class([$__VIEW_ID__ . '-scontent-621', 'card'])><div @class([$__VIEW_ID__ . '-scontent-6211', 'card-header'])><h4 @class([$__VIEW_ID__ . '-scontent-62111', 'card-title', 'mb-0'])>Accordion</h4></div><div @class([$__VIEW_ID__ . '-scontent-6212', 'card-body'])>
@startMarker('component', 'scontent-6212c1')
@include($__base__ . 'components.ui.accordion', ['data'=> $samples['accordion']])
@endMarker('component', 'scontent-6212c1')
</div></div></div></div>
        <div @class([$__VIEW_ID__ . '-scontent-7', 'row'])><div @class([$__VIEW_ID__ . '-scontent-71', 'col-lg-6'])><div @class([$__VIEW_ID__ . '-scontent-711', 'card'])><div @class([$__VIEW_ID__ . '-scontent-7111', 'card-header'])><h4 @class([$__VIEW_ID__ . '-scontent-71111', 'card-title', 'mb-0'])>Progress, Spinners and Placeholders</h4></div><div @class([$__VIEW_ID__ . '-scontent-7112', 'card-body'])>
            <div @class([$__VIEW_ID__ . '-scontent-71121', 'mb-3'])>
@startMarker('component', 'scontent-71121c1')
@include($__base__ . 'components.ui.progress', ['data'=> ['value'=> 65, 'color'=> 'success', 'label'=> 'Progress', 'striped'=> true, 'showValue'=> true]])
@endMarker('component', 'scontent-71121c1')
</div>
            <div @class([$__VIEW_ID__ . '-scontent-71122', 'd-flex', 'gap-3', 'mb-3'])>
@startMarker('component', 'scontent-71122c1')
@include($__base__ . 'components.ui.spinner', ['data'=> ['label'=> 'Loading']])
@endMarker('component', 'scontent-71122c1')
@startMarker('component', 'scontent-71122c2')
@include($__base__ . 'components.ui.spinner', ['data'=> ['label'=> 'Loading', 'grow'=> true, 'color'=> 'success']])
@endMarker('component', 'scontent-71122c2')
</div>
            @startMarker('component', 'scontent-7112c1')
            @include($__base__ . 'components.ui.placeholder', ['data'=> ['label'=> 'Loading content', 'widths'=> [12, 8, 6]]])
            @endMarker('component', 'scontent-7112c1')
        </div></div></div><div @class([$__VIEW_ID__ . '-scontent-72', 'col-lg-6'])><div @class([$__VIEW_ID__ . '-scontent-721', 'card'])><div @class([$__VIEW_ID__ . '-scontent-7211', 'card-header'])><h4 @class([$__VIEW_ID__ . '-scontent-72111', 'card-title', 'mb-0'])>Breadcrumb, Pagination and Toast</h4></div><div @class([$__VIEW_ID__ . '-scontent-7212', 'card-body'])>
            <div @class([$__VIEW_ID__ . '-scontent-72121', 'mb-3'])>
@startMarker('component', 'scontent-72121c1')
@include($__base__ . 'components.ui.breadcrumb', ['data'=> ['label'=> 'Breadcrumb', 'items'=> [['id'=> 'home', 'label'=> 'Home', 'href'=> '#ui-cards'], ['id'=> 'ui', 'label'=> 'UI', 'active'=> true]]]])
@endMarker('component', 'scontent-72121c1')
</div>
            <div @class([$__VIEW_ID__ . '-scontent-72122', 'mb-3'])>
@startMarker('component', 'scontent-72122c1')
@include($__base__ . 'components.ui.pagination', ['data'=> $samples['pagination']])
@endMarker('component', 'scontent-72122c1')
</div>
            @startMarker('component', 'scontent-7212c1')
            @include($__base__ . 'components.ui.toast', ['data'=> $samples['toast']])
            @endMarker('component', 'scontent-7212c1')
        </div></div></div></div>
        <div @class([$__VIEW_ID__ . '-scontent-8', 'card'])>
@startMarker('component', 'scontent-8c1')
@include($__base__ . 'components.ui.empty-state', ['data'=> ['icon'=> 'ri-search-line', 'title'=> 'No results found', 'text'=> 'Try another search or clear the filters.', 'action'=> ['label'=> 'Clear filters', 'action'=> 'clear-filters']]])
@endMarker('component', 'scontent-8c1')
</div>
    @endblock
