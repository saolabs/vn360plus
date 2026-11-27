@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($mediaEditor =  [], $navigation =  [], $currentPage =  '', $brand =  '', $branding =  [], $locales =  [], $dictionaryPattern =  '', $uiLocale =  '', $account =  [])
@await
        @section('meta:title', text('admin.media.title'))
    @extends($__base__ . 'layouts.shell', ['navigation'=> $navigation, 'currentPage'=> $currentPage, 'brand'=> $brand, 'branding'=> $branding, 'locales'=> $locales, 'dictionaryPattern'=> $dictionaryPattern, 'uiLocale'=> $uiLocale, 'account'=> $account])
    @block('heading')
        <h1 @class([$__VIEW_ID__ . '-sheading-1']) @attr(['id' => 'admin-page-title'])>{{ text('admin.media.title') }}</h1>
    @endblock
    @block('content')
        @startMarker('component', 'scontent-c1')
        @include($__base__ . 'components.media-library', ['editor'=> $mediaEditor, 'picker'=> false, 'imageOnly'=> false, 'onSelect'=> null, 'onClose'=> null])
        @endMarker('component', 'scontent-c1')
    @endblock
