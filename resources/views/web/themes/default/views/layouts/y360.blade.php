@addCssLink('/static/saola/y360.css')
@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($pageTheme =  'classic', $authUser =  [], $csrfToken =  '', $flashNotice =  '', $blogCssUrl =  '')
@extends($__layout__ . "base")
    @block('shell')
        <div @class([$__VIEW_ID__ . '-sshell-1', 'y360-shell', 'theme-'.($pageTheme)])>
            <header @class([$__VIEW_ID__ . '-sshell-11', 'y360-topbar', 'platform-shell', 'platform-protected-island'])>
                <div @class([$__VIEW_ID__ . '-sshell-111', 'y360-container', 'y360-topbar-inner'])>
                    @startMarker('reactive', 'sshell-111r1', ['stateKey' => [], 'type' => 'if'])
                    @if($__site->branding->logo_url !== '' || $__site->branding->logo_dark_url !== '')
<a @class([$__VIEW_ID__ . '-sshell-111r1k11', 'y360-brand']) @attr(['href' => '/', 'aria-label' => $__site->general->website_name])>
                        <img @class([$__VIEW_ID__ . '-sshell-111r1k111', 'y360-brand-logo']) @attr(['src' => $__site->branding->logo_dark_url !== '' ? $__site->branding->logo_dark_url : $__site->branding->logo_url, 'alt' => $__site->general->website_name])>
                    </a>
                    @elseif($__site->branding->logo_text !== '' && $__site->branding->show_logo_text)
<a @class([$__VIEW_ID__ . '-sshell-111r1k21', 'y360-brand']) @attr(['href' => '/'])>
                        <span @class([$__VIEW_ID__ . '-sshell-111r1k211', 'y360-brand-360'])>{{ $__site->branding->logo_text }}</span>
                    </a>
                    @else
<a @class([$__VIEW_ID__ . '-sshell-111r1k31', 'y360-brand']) @attr(['href' => '/', 'aria-label' => 'Yahoo! 360° Plus'])>
                        <span @class([$__VIEW_ID__ . '-sshell-111r1k311', 'y360-brand-yahoo'])>Yahoo!</span>
                        <span @class([$__VIEW_ID__ . '-sshell-111r1k312', 'y360-brand-360'])>360°plus<small @class([$__VIEW_ID__ . '-sshell-111r1k3121'])>VIỆT NAM</small></span>
                    </a>
@endif
@endMarker('reactive', 'sshell-111r1')
                    @startMarker('reactive', 'sshell-111r2', ['stateKey' => ['authUser'], 'type' => 'if'])
                    @if(count($authUser) > 0)
<div @class([$__VIEW_ID__ . '-sshell-111r2k11', 'y360-greeting'])>
                        <span @class([$__VIEW_ID__ . '-sshell-111r2k111'])>Xin chào, <strong @class([$__VIEW_ID__ . '-sshell-111r2k1111'])>@startMarker('output', 'sshell-111r2k1111o1'){{ $authUser['username'] }}@endMarker('output', 'sshell-111r2k1111o1')</strong></span>
                        <span @class([$__VIEW_ID__ . '-sshell-111r2k112'])>[</span>
                        <form @class([$__VIEW_ID__ . '-sshell-111r2k113']) @attr(['method' => 'post', 'action' => '/dang-xuat'])>
                            <input @class([$__VIEW_ID__ . '-sshell-111r2k1131']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                            <button @class([$__VIEW_ID__ . '-sshell-111r2k1132']) @attr(['type' => 'submit'])>{{ trans('y360.nav.logout') }}</button>
                        </form>
                        <span @class([$__VIEW_ID__ . '-sshell-111r2k114'])>|</span>
                        <a @class([$__VIEW_ID__ . '-sshell-111r2k115']) @attr(['href' => '/cai-dat'])>Thông tin tài khoản</a>
                        <span @class([$__VIEW_ID__ . '-sshell-111r2k116'])>|</span>
                        <a @class([$__VIEW_ID__ . '-sshell-111r2k117']) @attr(['href' => '/thong-bao'])>Thông báo
@startMarker('reactive', 'sshell-111r2k117r1', ['stateKey' => ['authUser'], 'type' => 'if'])
@if($authUser['unread'] > 0)
<b @class([$__VIEW_ID__ . '-sshell-111r2k117r1k11', 'y360-count'])>@startMarker('output', 'sshell-111r2k117r1k11o1'){{ $authUser['unread'] > 99 ? '99+' : $authUser['unread'] }}@endMarker('output', 'sshell-111r2k117r1k11o1')</b>
@endif
@endMarker('reactive', 'sshell-111r2k117r1')
</a>
                        <span @class([$__VIEW_ID__ . '-sshell-111r2k118'])>]</span>
                    </div>
@endif
@endMarker('reactive', 'sshell-111r2')
                    <div @class([$__VIEW_ID__ . '-sshell-1111', 'y360-toplinks'])>
                        @startMarker('reactive', 'sshell-1111r1', ['stateKey' => ['authUser'], 'type' => 'if'])
                        @if(count($authUser) > 0)
<a @class([$__VIEW_ID__ . '-sshell-1111r1k11']) @attr(['href' => '/'.($authUser['username'])])>{{ trans('y360.nav.my_360') }}</a>
@endif
@endMarker('reactive', 'sshell-1111r1')
                        @startMarker('reactive', 'sshell-1111r2', ['stateKey' => ['authUser'], 'type' => 'if'])
                        @if(count($authUser) === 0)
<span @class([$__VIEW_ID__ . '-sshell-1111r2k11'])><a @class([$__VIEW_ID__ . '-sshell-1111r2k111']) @attr(['href' => '/dang-nhap'])>{{ trans('y360.nav.login') }}</a> | <a @class([$__VIEW_ID__ . '-sshell-1111r2k112']) @attr(['href' => '/dang-ky'])>{{ trans('y360.nav.register') }}</a></span>
@endif
@endMarker('reactive', 'sshell-1111r2')
                    </div>
                </div>
                <div @class([$__VIEW_ID__ . '-sshell-112', 'y360-menubar'])>
                    <div @class([$__VIEW_ID__ . '-sshell-1121', 'y360-container'])>
                        <nav @class([$__VIEW_ID__ . '-sshell-11211', 'y360-nav']) @attr(['aria-label' => 'Điều hướng chính'])>
                            <a @class([$__VIEW_ID__ . '-sshell-112111']) @attr(['href' => '/'])>{{ trans('y360.nav.home') }}</a>
                            <a @class([$__VIEW_ID__ . '-sshell-112112']) @attr(['href' => '/cong-dong'])>Cộng đồng</a>
                            @startMarker('reactive', 'sshell-11211r1', ['stateKey' => ['authUser'], 'type' => 'if'])
                            @if(count($authUser) > 0)
<a @class([$__VIEW_ID__ . '-sshell-11211r1k11']) @attr(['href' => '/viet-bai'])>{{ trans('y360.nav.write') }}</a>
@endif
@endMarker('reactive', 'sshell-11211r1')
                            @startMarker('reactive', 'sshell-11211r2', ['stateKey' => ['authUser'], 'type' => 'if'])
                            @if(count($authUser) > 0)
<a @class([$__VIEW_ID__ . '-sshell-11211r2k11']) @attr(['href' => '/'.($authUser['username']).'/blog'])>{{ trans('y360.nav.blog') }}</a>
@endif
@endMarker('reactive', 'sshell-11211r2')
                            @startMarker('reactive', 'sshell-11211r3', ['stateKey' => ['authUser'], 'type' => 'if'])
                            @if(count($authUser) > 0)
<a @class([$__VIEW_ID__ . '-sshell-11211r3k11']) @attr(['href' => '/ban-be'])>{{ trans('y360.nav.friends') }}</a>
@endif
@endMarker('reactive', 'sshell-11211r3')
                            @startMarker('reactive', 'sshell-11211r4', ['stateKey' => ['authUser'], 'type' => 'if'])
                            @if(count($authUser) > 0)
<a @class([$__VIEW_ID__ . '-sshell-11211r4k11']) @attr(['href' => '/cai-dat-blog'])>{{ trans('y360.nav.blog_settings') }}</a>
@endif
@endMarker('reactive', 'sshell-11211r4')
                            <a @class([$__VIEW_ID__ . '-sshell-112113']) @attr(['href' => '/kho-giao-dien'])>Kho giao diện</a>
                            <a @class([$__VIEW_ID__ . '-sshell-112114']) @attr(['href' => '/huong-dan-css'])>Hướng dẫn</a>
                            @startMarker('reactive', 'sshell-11211r5', ['stateKey' => ['authUser'], 'type' => 'if'])
                            @if(count($authUser) > 0)
<a @class([$__VIEW_ID__ . '-sshell-11211r5k11']) @attr(['href' => '/cai-dat'])>{{ trans('y360.nav.settings') }}</a>
@endif
@endMarker('reactive', 'sshell-11211r5')
                        </nav>
                        @startMarker('reactive', 'sshell-1121r1', ['stateKey' => ['authUser'], 'type' => 'if'])
                        @if(count($authUser) > 0)
<form @class([$__VIEW_ID__ . '-sshell-1121r1k11', 'y360-search']) @attr(['method' => 'get', 'action' => '/'.($authUser['username']).'/blog', 'role' => 'search'])>
                            <input @class([$__VIEW_ID__ . '-sshell-1121r1k111']) @attr(['type' => 'search', 'name' => 'q', 'aria-label' => 'Tìm bài viết của tôi', 'placeholder' => 'Tìm bài viết'])>
                            <button @class([$__VIEW_ID__ . '-sshell-1121r1k112']) @attr(['type' => 'submit'])>Tìm</button>
                        </form>
@endif
@endMarker('reactive', 'sshell-1121r1')
                    </div>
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
                <!-- Admin → Thiết lập → Website. Ô nào trống thì không hiện. Hàng liên kết ở trên; dưới là bản quyền (trái) và nền tảng (phải). -->
                <div @class([$__VIEW_ID__ . '-sshell-131', 'y360-footer-card'])>
                    <div @class([$__VIEW_ID__ . '-sshell-1311', 'y360-footer-site'])>
                    @startMarker('reactive', 'sshell-1311r1', ['stateKey' => [], 'type' => 'if'])
                    @if($__site->company->company_name !== '' || $__site->company->tax_code !== '')
<address @class([$__VIEW_ID__ . '-sshell-1311r1k11'])>
                        @startMarker('reactive', 'sshell-1311r1k11r1', ['stateKey' => [], 'type' => 'if'])
                        @if($__site->company->company_name !== '')
<strong @class([$__VIEW_ID__ . '-sshell-1311r1k11r1k11'])>{{ $__site->company->company_name }}</strong>
@endif
@endMarker('reactive', 'sshell-1311r1k11r1')
                        @startMarker('reactive', 'sshell-1311r1k11r2', ['stateKey' => [], 'type' => 'if'])
                        @if($__site->company->company_legal_name !== '')
<span @class([$__VIEW_ID__ . '-sshell-1311r1k11r2k11'])>{{ $__site->company->company_legal_name }}</span>
@endif
@endMarker('reactive', 'sshell-1311r1k11r2')
                        @startMarker('reactive', 'sshell-1311r1k11r3', ['stateKey' => [], 'type' => 'if'])
                        @if($__site->company->tax_code !== '')
<span @class([$__VIEW_ID__ . '-sshell-1311r1k11r3k11'])>Mã số thuế: {{ $__site->company->tax_code }}</span>
@endif
@endMarker('reactive', 'sshell-1311r1k11r3')
                        @startMarker('reactive', 'sshell-1311r1k11r4', ['stateKey' => [], 'type' => 'if'])
                        @if($__site->company->business_registration_number !== '')
<span @class([$__VIEW_ID__ . '-sshell-1311r1k11r4k11'])>Đăng ký kinh doanh: {{ $__site->company->business_registration_number }}</span>
@endif
@endMarker('reactive', 'sshell-1311r1k11r4')
                        @startMarker('reactive', 'sshell-1311r1k11r5', ['stateKey' => [], 'type' => 'if'])
                        @if($__site->company->legal_representative !== '')
<span @class([$__VIEW_ID__ . '-sshell-1311r1k11r5k11'])>Đại diện: {{ $__site->company->legal_representative }}</span>
@endif
@endMarker('reactive', 'sshell-1311r1k11r5')
                        @startMarker('reactive', 'sshell-1311r1k11r6', ['stateKey' => [], 'type' => 'if'])
                        @if($__site->company->company_url !== '')
<a @class([$__VIEW_ID__ . '-sshell-1311r1k11r6k11']) @attr(['href' => $__site->company->company_url, 'target' => '_blank', 'rel' => 'noopener'])>Trang công ty</a>
@endif
@endMarker('reactive', 'sshell-1311r1k11r6')
                    </address>
@endif
@endMarker('reactive', 'sshell-1311r1')
                    @startMarker('reactive', 'sshell-1311r2', ['stateKey' => [], 'type' => 'if'])
                    @if($__site->contact->contact_email !== '' || $__site->contact->contact_phone !== '' || $__site->contact->address !== '' || $__site->contact->support_email !== '')
<address @class([$__VIEW_ID__ . '-sshell-1311r2k11'])>
                        @startMarker('reactive', 'sshell-1311r2k11r1', ['stateKey' => [], 'type' => 'if'])
                        @if($__site->contact->address !== '')
<span @class([$__VIEW_ID__ . '-sshell-1311r2k11r1k11'])>{{ $__site->contact->address }}</span>
@endif
@endMarker('reactive', 'sshell-1311r2k11r1')
                        @startMarker('reactive', 'sshell-1311r2k11r2', ['stateKey' => [], 'type' => 'if'])
                        @if($__site->contact->contact_phone !== '')
<span @class([$__VIEW_ID__ . '-sshell-1311r2k11r2k11'])>Điện thoại: {{ $__site->contact->contact_phone }}</span>
@endif
@endMarker('reactive', 'sshell-1311r2k11r2')
                        @startMarker('reactive', 'sshell-1311r2k11r3', ['stateKey' => [], 'type' => 'if'])
                        @if($__site->contact->contact_email !== '')
<span @class([$__VIEW_ID__ . '-sshell-1311r2k11r3k11'])>Email: <a @class([$__VIEW_ID__ . '-sshell-1311r2k11r3k111']) @attr(['href' => 'mailto:'.($__site->contact->contact_email)])>{{ $__site->contact->contact_email }}</a></span>
@endif
@endMarker('reactive', 'sshell-1311r2k11r3')
                        @startMarker('reactive', 'sshell-1311r2k11r4', ['stateKey' => [], 'type' => 'if'])
                        @if($__site->contact->support_email !== '')
<span @class([$__VIEW_ID__ . '-sshell-1311r2k11r4k11'])>Hỗ trợ: <a @class([$__VIEW_ID__ . '-sshell-1311r2k11r4k111']) @attr(['href' => 'mailto:'.($__site->contact->support_email)])>{{ $__site->contact->support_email }}</a></span>
@endif
@endMarker('reactive', 'sshell-1311r2k11r4')
                        @startMarker('reactive', 'sshell-1311r2k11r5', ['stateKey' => [], 'type' => 'if'])
                        @if($__site->contact->business_hours !== '')
<span @class([$__VIEW_ID__ . '-sshell-1311r2k11r5k11'])>Giờ làm việc: {{ $__site->contact->business_hours }}</span>
@endif
@endMarker('reactive', 'sshell-1311r2k11r5')
                    </address>
@endif
@endMarker('reactive', 'sshell-1311r2')
                    </div>
                    <nav @class([$__VIEW_ID__ . '-sshell-1312', 'y360-footer-links']) @attr(['aria-label' => 'Liên kết cuối trang'])>
                        @startMarker('reactive', 'sshell-1312r1', ['stateKey' => [], 'type' => 'if'])
                        @if($__site->general->about_url !== '')
<a @class([$__VIEW_ID__ . '-sshell-1312r1k11']) @attr(['href' => $__site->general->about_url])>Giới thiệu</a>
@endif
@endMarker('reactive', 'sshell-1312r1')
                        <a @class([$__VIEW_ID__ . '-sshell-13121']) @attr(['href' => $__site->general->privacy_policy_url !== '' ? $__site->general->privacy_policy_url : '/chinh-sach-bao-mat'])>Chính sách bảo mật</a>
                        <a @class([$__VIEW_ID__ . '-sshell-13122']) @attr(['href' => $__site->general->terms_url !== '' ? $__site->general->terms_url : '/dieu-khoan'])>Điều khoản dịch vụ</a>
                        @startMarker('reactive', 'sshell-1312r2', ['stateKey' => [], 'type' => 'if'])
                        @if($__site->contact->facebook_url !== '')
<a @class([$__VIEW_ID__ . '-sshell-1312r2k11']) @attr(['href' => $__site->contact->facebook_url, 'target' => '_blank', 'rel' => 'noopener'])>Facebook</a>
@endif
@endMarker('reactive', 'sshell-1312r2')
                        @startMarker('reactive', 'sshell-1312r3', ['stateKey' => [], 'type' => 'if'])
                        @if($__site->contact->x_url !== '')
<a @class([$__VIEW_ID__ . '-sshell-1312r3k11']) @attr(['href' => $__site->contact->x_url, 'target' => '_blank', 'rel' => 'noopener'])>X</a>
@endif
@endMarker('reactive', 'sshell-1312r3')
                        @startMarker('reactive', 'sshell-1312r4', ['stateKey' => [], 'type' => 'if'])
                        @if($__site->contact->youtube_url !== '')
<a @class([$__VIEW_ID__ . '-sshell-1312r4k11']) @attr(['href' => $__site->contact->youtube_url, 'target' => '_blank', 'rel' => 'noopener'])>YouTube</a>
@endif
@endMarker('reactive', 'sshell-1312r4')
                        @startMarker('reactive', 'sshell-1312r5', ['stateKey' => [], 'type' => 'if'])
                        @if($__site->contact->linkedin_url !== '')
<a @class([$__VIEW_ID__ . '-sshell-1312r5k11']) @attr(['href' => $__site->contact->linkedin_url, 'target' => '_blank', 'rel' => 'noopener'])>LinkedIn</a>
@endif
@endMarker('reactive', 'sshell-1312r5')
                        @startMarker('reactive', 'sshell-1312r6', ['stateKey' => [], 'type' => 'if'])
                        @if($__site->contact->tiktok_url !== '')
<a @class([$__VIEW_ID__ . '-sshell-1312r6k11']) @attr(['href' => $__site->contact->tiktok_url, 'target' => '_blank', 'rel' => 'noopener'])>TikTok</a>
@endif
@endMarker('reactive', 'sshell-1312r6')
                    </nav>
                    <div @class([$__VIEW_ID__ . '-sshell-1313', 'y360-footer-inner'])>
                        <!-- Bản quyền do server lọc (RichText) trước khi lưu. -->
                        @startMarker('reactive', 'sshell-1313r1', ['stateKey' => [], 'type' => 'if'])
                        @if($__site->general->copyright !== '')
<div @class([$__VIEW_ID__ . '-sshell-1313r1k11'])>@startMarker('output', 'sshell-1313r1k11o1'){!! $__site->general->copyright !!}@endMarker('output', 'sshell-1313r1k11o1')</div>
                        @else
<div @class([$__VIEW_ID__ . '-sshell-1313r1k21'])>VN 360plus - Cộng đồng Blogger được phát triển bởi <a @class([$__VIEW_ID__ . '-sshell-1313r1k211']) @attr(['href' => 'https://saolabs.org', 'target' => '_blank', 'rel' => 'noopener'])>SaoLabs</a></div>
@endif
@endMarker('reactive', 'sshell-1313r1')
                        <div @class([$__VIEW_ID__ . '-sshell-13131'])>Được xây dựng trên nền tảng <a @class([$__VIEW_ID__ . '-sshell-131311']) @attr(['href' => 'https://saola.saolabs.org', 'target' => '_blank', 'rel' => 'noopener'])>Saola Framework</a></div>
                    </div>
                </div>
            </footer>
        </div>
    @endblock
