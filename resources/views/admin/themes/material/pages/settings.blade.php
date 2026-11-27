@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($editor =  [], $navigation =  [], $currentPage =  '', $brand =  '', $branding =  [], $locales =  [], $dictionaryPattern =  '', $uiLocale =  '', $account =  [])
@await
        @section('meta:title', text($editor['titleKey']))
    @extends($__base__ . 'layouts.shell', ['navigation'=> $navigation, 'currentPage'=> $currentPage, 'brand'=> $brand, 'branding'=> $branding, 'locales'=> $locales, 'dictionaryPattern'=> $dictionaryPattern, 'uiLocale'=> $uiLocale, 'account'=> $account])
    @block('heading')
        <h1 @class([$__VIEW_ID__ . '-sheading-1']) @attr(['id' => 'admin-page-title'])>@startMarker('output', 'sheading-1o1'){{ text($editor['titleKey'] ?? 'admin.shell.title') }}@endMarker('output', 'sheading-1o1')</h1>
    @endblock
    @block('content')
        @startMarker('component', 'scontent-c1')
        @include($__base__ . 'components.settings-form', ['editor'=> $editor])
        @endMarker('component', 'scontent-c1')
    @endblock
