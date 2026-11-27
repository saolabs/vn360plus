@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@wrapper
<meta @class([$__VIEW_ID__ . '-e1']) @attr(['name' => 'application-name', 'content' => 'Saola Admin'])>
        <script>for (const [key, value] of Object.entries({'data-layout':'vertical','data-topbar':'light','data-sidebar':'dark','data-sidebar-size':'lg','data-bs-theme':'light'})) document.documentElement.setAttribute(key, value);</script>
@endWrapper
