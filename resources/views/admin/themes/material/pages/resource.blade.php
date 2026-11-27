@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($page =  [], $management =  null, $screen =  '', $navigation =  [], $currentPage =  '', $brand =  '', $branding =  [], $locales =  [], $dictionaryPattern =  '', $uiLocale =  '', $account =  [])
@await
        @section('meta:title', text($page['titleKey']))
    @extends($__base__ . 'layouts.shell', ['navigation'=> $navigation, 'currentPage'=> $currentPage, 'brand'=> $brand, 'branding'=> $branding, 'locales'=> $locales, 'dictionaryPattern'=> $dictionaryPattern, 'uiLocale'=> $uiLocale, 'account'=> $account])
    @block('heading')
        <h1 @class([$__VIEW_ID__ . '-sheading-1']) @attr(['id' => 'admin-page-title'])>@startMarker('output', 'sheading-1o1'){{ text($page['titleKey'] ?? 'admin.shell.title') }}@endMarker('output', 'sheading-1o1')</h1>
    @endblock
    @block('content')
        @startMarker('reactive', 'scontent-r1', ['stateKey' => ['management', 'screen'], 'type' => 'if'])
        @if($management && $screen)
            @startMarker('component', 'scontent-r1k1c1')
            @include($screen, ['resource'=> $management])
            @endMarker('component', 'scontent-r1k1c1')
        @elseif($management)
            @startMarker('component', 'scontent-r1k2c1')
            @include($__base__ . 'components.manager', ['resource'=> $management])
            @endMarker('component', 'scontent-r1k2c1')
        @else
            @startMarker('component', 'scontent-r1k3c1')
            @include($__base__ . 'components.resource', ['page'=> $page])
            @endMarker('component', 'scontent-r1k3c1')
        @endif
        @endMarker('reactive', 'scontent-r1')
    @endblock
