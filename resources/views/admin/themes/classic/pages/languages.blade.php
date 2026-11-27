@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($languageEditor =  [], $navigation =  [], $currentPage =  '', $brand =  '', $branding =  [], $locales =  [], $dictionaryPattern =  '', $uiLocale =  '', $account =  [])
@await
        @section('meta:title', text('admin.languages.title'))
    @extends($__base__ . 'layouts.shell', ['navigation'=> $navigation, 'currentPage'=> $currentPage, 'brand'=> $brand, 'branding'=> $branding, 'locales'=> $locales, 'dictionaryPattern'=> $dictionaryPattern, 'uiLocale'=> $uiLocale, 'account'=> $account])
    @block('heading')
        <h1 @class([$__VIEW_ID__ . '-sheading-1']) @attr(['id' => 'admin-page-title'])>{{ text('admin.languages.title') }}</h1>
    @endblock
    @block('content')
        @startMarker('component', 'scontent-c1')
        @include($__base__ . 'components.languages', ['editor'=> $languageEditor])
        @endMarker('component', 'scontent-c1')
    @endblock
