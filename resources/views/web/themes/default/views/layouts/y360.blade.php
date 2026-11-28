@addCssLink('/static/saola/y360.css')
@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($pageTheme =  'classic', $authUser =  [], $csrfToken =  '', $flashNotice =  '', $blogCssUrl =  '')
@extends($__layout__ . "base")
    @block('shell')
        <div @class([$__VIEW_ID__ . '-sshell-1', 'y360-shell', 'theme-'.($pageTheme)])>
            <header @class([$__VIEW_ID__ . '-sshell-11', 'y360-topbar', 'platform-shell', 'platform-protected-island'])>
                <div @class([$__VIEW_ID__ . '-sshell-111', 'y360-container', 'y360-topbar-inner'])>
                    <a @class([$__VIEW_ID__ . '-sshell-1111', 'y360-brand']) @attr(['href' => '/'])>
                        <span @class([$__VIEW_ID__ . '-sshell-11111'])>Yahoo! 360</span><span @class([$__VIEW_ID__ . '-sshell-11112', 'y360-brand-deg'])>°</span>
                    </a>
                    <nav @class([$__VIEW_ID__ . '-sshell-1112', 'y360-nav']) @attr(['aria-label' => 'Điều hướng chính'])>
                        <a @class([$__VIEW_ID__ . '-sshell-11121']) @attr(['href' => '/'])>{{ trans('y360.nav.home') }}</a>
                        @startMarker('reactive', 'sshell-1112r1', ['stateKey' => ['authUser'], 'type' => 'if'])
                        @if(count($authUser) > 0)
<a @class([$__VIEW_ID__ . '-sshell-1112r1k11']) @attr(['href' => '/u/'.($authUser['username'])])>{{ trans('y360.nav.my_360') }}</a>
@endif
@endMarker('reactive', 'sshell-1112r1')
                        @startMarker('reactive', 'sshell-1112r2', ['stateKey' => ['authUser'], 'type' => 'if'])
                        @if(count($authUser) > 0)
<a @class([$__VIEW_ID__ . '-sshell-1112r2k11']) @attr(['href' => '/u/'.($authUser['username']).'/blog'])>{{ trans('y360.nav.blog') }}</a>
@endif
@endMarker('reactive', 'sshell-1112r2')
                        @startMarker('reactive', 'sshell-1112r3', ['stateKey' => ['authUser'], 'type' => 'if'])
                        @if(count($authUser) > 0)
<a @class([$__VIEW_ID__ . '-sshell-1112r3k11']) @attr(['href' => '/ban-be'])>{{ trans('y360.nav.friends') }}</a>
@endif
@endMarker('reactive', 'sshell-1112r3')
                        @startMarker('reactive', 'sshell-1112r4', ['stateKey' => ['authUser'], 'type' => 'if'])
                        @if(count($authUser) > 0)
<a @class([$__VIEW_ID__ . '-sshell-1112r4k11']) @attr(['href' => '/viet-bai'])>{{ trans('y360.nav.write') }}</a>
@endif
@endMarker('reactive', 'sshell-1112r4')
                        @startMarker('reactive', 'sshell-1112r5', ['stateKey' => ['authUser'], 'type' => 'if'])
                        @if(count($authUser) > 0)
<a @class([$__VIEW_ID__ . '-sshell-1112r5k11']) @attr(['href' => '/cai-dat-blog'])>{{ trans('y360.nav.blog_settings') }}</a>
@endif
@endMarker('reactive', 'sshell-1112r5')
                        @startMarker('reactive', 'sshell-1112r6', ['stateKey' => ['authUser'], 'type' => 'if'])
                        @if(count($authUser) > 0)
<a @class([$__VIEW_ID__ . '-sshell-1112r6k11']) @attr(['href' => '/cai-dat'])>{{ trans('y360.nav.settings') }}</a>
@endif
@endMarker('reactive', 'sshell-1112r6')
                        @startMarker('reactive', 'sshell-1112r7', ['stateKey' => ['authUser'], 'type' => 'if'])
                        @if(count($authUser) > 0)
<form @class([$__VIEW_ID__ . '-sshell-1112r7k11']) @attr(['method' => 'post', 'action' => '/dang-xuat', 'style' => 'display:inline'])>
                            <input @class([$__VIEW_ID__ . '-sshell-1112r7k111']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                            <button @class([$__VIEW_ID__ . '-sshell-1112r7k112', 'y360-nav-btn']) @attr(['type' => 'submit'])>{{ trans('y360.nav.logout') }}</button>
                        </form>
@endif
@endMarker('reactive', 'sshell-1112r7')
                        @startMarker('reactive', 'sshell-1112r8', ['stateKey' => ['authUser'], 'type' => 'if'])
                        @if(count($authUser) === 0)
<a @class([$__VIEW_ID__ . '-sshell-1112r8k11']) @attr(['href' => '/dang-nhap'])>{{ trans('y360.nav.login') }}</a>
@endif
@endMarker('reactive', 'sshell-1112r8')
                        @startMarker('reactive', 'sshell-1112r9', ['stateKey' => ['authUser'], 'type' => 'if'])
                        @if(count($authUser) === 0)
<a @class([$__VIEW_ID__ . '-sshell-1112r9k11']) @attr(['href' => '/dang-ky'])>{{ trans('y360.nav.register') }}</a>
@endif
@endMarker('reactive', 'sshell-1112r9')
                    </nav>
                </div>
            </header>

            <main @class([$__VIEW_ID__ . '-sshell-12', 'y360-main'])>
                <div @class([$__VIEW_ID__ . '-sshell-121', 'y360-container'])>
                    @startMarker('reactive', 'sshell-121r1', ['stateKey' => ['flashNotice'], 'type' => 'if'])
                    @if($flashNotice !== '')
<div @class([$__VIEW_ID__ . '-sshell-121r1k11', 'y360-alert', 'y360-alert-ok', 'platform-shell', 'platform-protected-island']) @attr(['role' => 'status'])>@startMarker('output', 'sshell-121r1k11o1'){{ $flashNotice }}@endMarker('output', 'sshell-121r1k11o1')</div>
@endif
@endMarker('reactive', 'sshell-121r1')
                    @startMarker('blockoutlet', 'sshell-121b1')
                    @useBlock('content')
                    @endMarker('blockoutlet', 'sshell-121b1')
                </div>
            </main>

            <footer @class([$__VIEW_ID__ . '-sshell-13', 'y360-footer', 'platform-shell', 'platform-protected-island'])>
                <div @class([$__VIEW_ID__ . '-sshell-131', 'y360-container', 'y360-footer-inner'])>
                    <span @class([$__VIEW_ID__ . '-sshell-1311'])>{{ trans('y360.footer.credit') }}</span>
                    <span @class([$__VIEW_ID__ . '-sshell-1312'])>PHP &amp; Saola Framework</span>
                </div>
            </footer>
        </div>
    @endblock
