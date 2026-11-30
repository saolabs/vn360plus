@addCssLink('/static/saola/y360.css?v=20261130zo')
@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($pageTheme =  'classic', $authUser =  [], $csrfToken =  '', $flashNotice =  '', $blogCssUrl =  '', $searchQuery =  '', $searchType =  'post')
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
<a @class([$__VIEW_ID__ . '-sshell-111r1k31', 'y360-brand']) @attr(['href' => '/'])>
                        <img @class([$__VIEW_ID__ . '-sshell-111r1k311', 'y360-brand-logo']) @attr(['src' => '/static/saola/decor/classic/360plus_w.png', 'alt' => 'Yahoo! Việt Nam 360plus', 'width' => '250', 'height' => '38'])>
                    </a>
@endif
@endMarker('reactive', 'sshell-111r1')
                    <button @class([$__VIEW_ID__ . '-sshell-1111', 'y360-navbtn']) @attr(['type' => 'button', 'data-navtoggle' => true, 'aria-expanded' => 'false', 'aria-label' => 'Mở menu'])><span @class([$__VIEW_ID__ . '-sshell-11111'])></span><span @class([$__VIEW_ID__ . '-sshell-11112'])></span><span @class([$__VIEW_ID__ . '-sshell-11113'])></span></button>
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
                        <span @class([$__VIEW_ID__ . '-sshell-111r2k116'])>]</span>
                    </div>
@endif
@endMarker('reactive', 'sshell-111r2')
                    <div @class([$__VIEW_ID__ . '-sshell-1112', 'y360-toplinks'])>
                        @startMarker('reactive', 'sshell-1112r1', ['stateKey' => ['authUser'], 'type' => 'if'])
                        @if(count($authUser) > 0)
<a @class([$__VIEW_ID__ . '-sshell-1112r1k11']) @attr(['href' => '/'.($authUser['username'])])>Trang chủ Blog</a>
@endif
@endMarker('reactive', 'sshell-1112r1')
                        @startMarker('reactive', 'sshell-1112r2', ['stateKey' => ['authUser'], 'type' => 'if'])
                        @if(count($authUser) > 0)
<a @class([$__VIEW_ID__ . '-sshell-1112r2k11']) @attr(['href' => '/tin-nhan'])>Tin nhắn</a>
@endif
@endMarker('reactive', 'sshell-1112r2')
                        @startMarker('reactive', 'sshell-1112r3', ['stateKey' => ['authUser'], 'type' => 'if'])
                        @if(count($authUser) === 0)
<a @class([$__VIEW_ID__ . '-sshell-1112r3k11']) @attr(['href' => '/dang-nhap'])>{{ trans('y360.nav.login') }}</a>
@endif
@endMarker('reactive', 'sshell-1112r3')
                        @startMarker('reactive', 'sshell-1112r4', ['stateKey' => ['authUser'], 'type' => 'if'])
                        @if(count($authUser) === 0)
<a @class([$__VIEW_ID__ . '-sshell-1112r4k11']) @attr(['href' => '/dang-ky'])>{{ trans('y360.nav.register') }}</a>
@endif
@endMarker('reactive', 'sshell-1112r4')
                        <a @class([$__VIEW_ID__ . '-sshell-11121']) @attr(['href' => $__site->general->privacy_policy_url !== '' ? $__site->general->privacy_policy_url : '/chinh-sach-bao-mat'])>Chính sách bảo mật</a>
                        <a @class([$__VIEW_ID__ . '-sshell-11122']) @attr(['href' => $__site->general->terms_url !== '' ? $__site->general->terms_url : '/dieu-khoan'])>Điều khoản dịch vụ</a>
                    </div>
                </div>
                <div @class([$__VIEW_ID__ . '-sshell-112', 'y360-menubar'])>
                    <div @class([$__VIEW_ID__ . '-sshell-1121', 'y360-container'])>
                        <!-- Bố trí menu và mục con theo bản gốc 2011; dáng thanh menu theo bản 2009. -->
                        <nav @class([$__VIEW_ID__ . '-sshell-11211', 'y360-nav', 'y360-homenav']) @attr(['aria-label' => 'Điều hướng chính'])>
                            <div @class([$__VIEW_ID__ . '-sshell-112111', 'y360-navgroup'])>
                                <a @class([$__VIEW_ID__ . '-sshell-1121111', 'y360-nav-home']) @attr(['href' => '/'])>{{ trans('y360.nav.home') }}</a>
                                <div @class([$__VIEW_ID__ . '-sshell-1121112', 'y360-menu'])>
                                    <a @class([$__VIEW_ID__ . '-sshell-11211121']) @attr(['href' => count($authUser) > 0 ? '/' . $authUser['username'] : '/cai-dat-blog'])>Blog của tôi <i @class([$__VIEW_ID__ . '-sshell-112111211']) @attr(['aria-hidden' => 'true'])>▾</i></a>
                                    @startMarker('reactive', 'sshell-1121112r1', ['stateKey' => ['authUser'], 'type' => 'if'])
                                    @if(count($authUser) > 0)
<div @class([$__VIEW_ID__ . '-sshell-1121112r1k11', 'y360-submenu'])>
                                        <a @class([$__VIEW_ID__ . '-sshell-1121112r1k111']) @attr(['href' => '/'])>Cập nhật</a>
                                        <a @class([$__VIEW_ID__ . '-sshell-1121112r1k112']) @attr(['href' => '/'])>Đổi câu blast</a>
                                        <hr @class([$__VIEW_ID__ . '-sshell-1121112r1k113'])>
                                        <a @class([$__VIEW_ID__ . '-sshell-1121112r1k114']) @attr(['href' => '/'.($authUser['username']).'?edit_layout=1&dlg=module'])>Thêm module</a>
                                        <a @class([$__VIEW_ID__ . '-sshell-1121112r1k115']) @attr(['href' => '/'.($authUser['username']).'?edit_layout=1'])>Sửa trang</a>
                                        <a @class([$__VIEW_ID__ . '-sshell-1121112r1k116']) @attr(['href' => '/'.($authUser['username']).'?edit_layout=1&dlg=theme'])>Đổi theme</a>
                                        <a @class([$__VIEW_ID__ . '-sshell-1121112r1k117']) @attr(['href' => '/'.($authUser['username']).'?edit_layout=1&dlg=layout'])>Dàn trang lại</a>
                                        <hr @class([$__VIEW_ID__ . '-sshell-1121112r1k118'])>
                                        <a @class([$__VIEW_ID__ . '-sshell-1121112r1k119']) @attr(['href' => '/cai-dat'])>Sửa hồ sơ</a>
                                        <a @class([$__VIEW_ID__ . '-sshell-1121112r1k11e10_']) @attr(['href' => '/cai-dat'])>Đổi ảnh hiển thị</a>
                                        <a @class([$__VIEW_ID__ . '-sshell-1121112r1k11e11_']) @attr(['href' => '/cai-dat-blog#tab-identity'])>Sửa URL</a>
                                        <hr @class([$__VIEW_ID__ . '-sshell-1121112r1k11e12_'])>
                                        <a @class([$__VIEW_ID__ . '-sshell-1121112r1k11e13_']) @attr(['href' => '/'.($authUser['username'])])>Xem thống kê</a>
                                    </div>
                                    @else
<div @class([$__VIEW_ID__ . '-sshell-1121112r1k21', 'y360-submenu'])>
                                        <a @class([$__VIEW_ID__ . '-sshell-1121112r1k211']) @attr(['href' => '/dang-nhap'])>{{ trans('y360.nav.login') }}</a>
                                        <a @class([$__VIEW_ID__ . '-sshell-1121112r1k212']) @attr(['href' => '/dang-ky'])>{{ trans('y360.nav.register') }}</a>
                                    </div>
@endif
@endMarker('reactive', 'sshell-1121112r1')
                                </div>
                                <div @class([$__VIEW_ID__ . '-sshell-1121113', 'y360-menu'])>
                                    <a @class([$__VIEW_ID__ . '-sshell-11211131']) @attr(['href' => '/viet-bai'])>{{ trans('y360.nav.write') }} <i @class([$__VIEW_ID__ . '-sshell-112111311']) @attr(['aria-hidden' => 'true'])>▾</i></a>
                                    <div @class([$__VIEW_ID__ . '-sshell-11211132', 'y360-submenu'])>
                                        <a @class([$__VIEW_ID__ . '-sshell-112111321']) @attr(['href' => '/viet-bai'])>Viết bài mới</a>
                                        @startMarker('reactive', 'sshell-11211132r1', ['stateKey' => ['authUser'], 'type' => 'if'])
                                        @if(count($authUser) > 0)
<a @class([$__VIEW_ID__ . '-sshell-11211132r1k11']) @attr(['href' => '/cai-dat-blog#tab-audio'])>Quản lý thư mục</a>
@endif
@endMarker('reactive', 'sshell-11211132r1')
                                        @startMarker('reactive', 'sshell-11211132r2', ['stateKey' => ['authUser'], 'type' => 'if'])
                                        @if(count($authUser) > 0)
<a @class([$__VIEW_ID__ . '-sshell-11211132r2k11']) @attr(['href' => '/'.($authUser['username']).'/profile'])>Blog về tôi</a>
@endif
@endMarker('reactive', 'sshell-11211132r2')
                                    </div>
                                </div>
                                <div @class([$__VIEW_ID__ . '-sshell-1121114', 'y360-menu'])>
                                    <a @class([$__VIEW_ID__ . '-sshell-11211141']) @attr(['href' => count($authUser) > 0 ? '/' . $authUser['username'] . '/album' : '/cai-dat-blog/quan-ly-album'])>Hình ảnh <i @class([$__VIEW_ID__ . '-sshell-112111411']) @attr(['aria-hidden' => 'true'])>▾</i></a>
                                    @startMarker('reactive', 'sshell-1121114r1', ['stateKey' => ['authUser'], 'type' => 'if'])
                                    @if(count($authUser) > 0)
<div @class([$__VIEW_ID__ . '-sshell-1121114r1k11', 'y360-submenu'])>
                                        <a @class([$__VIEW_ID__ . '-sshell-1121114r1k111']) @attr(['href' => '/'.($authUser['username']).'/album'])>Tải ảnh</a>
                                        <a @class([$__VIEW_ID__ . '-sshell-1121114r1k112']) @attr(['href' => '/cai-dat-blog/quan-ly-album'])>Quản lý album</a>
                                    </div>
@endif
@endMarker('reactive', 'sshell-1121114r1')
                                </div>
                                <div @class([$__VIEW_ID__ . '-sshell-1121115', 'y360-menu'])>
                                    <a @class([$__VIEW_ID__ . '-sshell-11211151']) @attr(['href' => '/cong-dong'])>Kết nối <i @class([$__VIEW_ID__ . '-sshell-112111511']) @attr(['aria-hidden' => 'true'])>▾</i></a>
                                    <div @class([$__VIEW_ID__ . '-sshell-11211152', 'y360-submenu'])>
                                        @startMarker('reactive', 'sshell-11211152r1', ['stateKey' => ['authUser'], 'type' => 'if'])
                                        @if(count($authUser) > 0)
<a @class([$__VIEW_ID__ . '-sshell-11211152r1k11']) @attr(['href' => '/tin-nhan'])>Tin nhắn</a>
@endif
@endMarker('reactive', 'sshell-11211152r1')
                                        @startMarker('reactive', 'sshell-11211152r2', ['stateKey' => ['authUser'], 'type' => 'if'])
                                        @if(count($authUser) > 0)
<a @class([$__VIEW_ID__ . '-sshell-11211152r2k11']) @attr(['href' => '/ban-be'])>Ai kết mình</a>
@endif
@endMarker('reactive', 'sshell-11211152r2')
                                        @startMarker('reactive', 'sshell-11211152r3', ['stateKey' => ['authUser'], 'type' => 'if'])
                                        @if(count($authUser) > 0)
<a @class([$__VIEW_ID__ . '-sshell-11211152r3k11']) @attr(['href' => '/'.($authUser['username']).'#mod-mod_favorite_blogs'])>Blog ưa thích</a>
@endif
@endMarker('reactive', 'sshell-11211152r3')
                                        @startMarker('reactive', 'sshell-11211152r4', ['stateKey' => ['authUser'], 'type' => 'if'])
                                        @if(count($authUser) > 0)
<a @class([$__VIEW_ID__ . '-sshell-11211152r4k11']) @attr(['href' => '/'.($authUser['username']).'#mod-mod_visitors'])>Khách mới vào</a>
@endif
@endMarker('reactive', 'sshell-11211152r4')
                                        @startMarker('reactive', 'sshell-11211152r5', ['stateKey' => ['authUser'], 'type' => 'if'])
                                        @if(count($authUser) > 0)
<hr @class([$__VIEW_ID__ . '-sshell-11211152r5k11'])>
@endif
@endMarker('reactive', 'sshell-11211152r5')
                                        @startMarker('reactive', 'sshell-11211152r6', ['stateKey' => ['authUser'], 'type' => 'if'])
                                        @if(count($authUser) > 0)
<a @class([$__VIEW_ID__ . '-sshell-11211152r6k11']) @attr(['href' => '/ban-be'])>Sổ đen</a>
@endif
@endMarker('reactive', 'sshell-11211152r6')
                                        @startMarker('reactive', 'sshell-11211152r7', ['stateKey' => ['authUser'], 'type' => 'if'])
                                        @if(count($authUser) > 0)
<hr @class([$__VIEW_ID__ . '-sshell-11211152r7k11'])>
@endif
@endMarker('reactive', 'sshell-11211152r7')
                                        <a @class([$__VIEW_ID__ . '-sshell-112111521']) @attr(['href' => '/cong-dong'])>Mạng lưới blog</a>
                                        <a @class([$__VIEW_ID__ . '-sshell-112111522']) @attr(['href' => '/nhom'])>Nhóm sở thích</a>
                                        <a @class([$__VIEW_ID__ . '-sshell-112111523']) @attr(['href' => '/danh-gia'])>Đánh giá</a>
                                    </div>
                                </div>
                            </div>
                            <div @class([$__VIEW_ID__ . '-sshell-112112', 'y360-navgroup', 'is-extra'])>
                                <a @class([$__VIEW_ID__ . '-sshell-1121121']) @attr(['href' => '/kho-giao-dien'])>Kho giao diện</a>
                                <a @class([$__VIEW_ID__ . '-sshell-1121122']) @attr(['href' => '/huong-dan-css'])>Hướng dẫn</a>
                            </div>
                        </nav>
                        <form @class([$__VIEW_ID__ . '-sshell-11212', 'y360-search', 'y360-homesearch']) @attr(['method' => 'get', 'action' => '/cong-dong', 'role' => 'search'])>
                            <select @class([$__VIEW_ID__ . '-sshell-112121']) @attr(['name' => 'type', 'aria-label' => 'Tìm theo'])>
                                <option @class([$__VIEW_ID__ . '-sshell-1121211']) @attr(['value' => 'post']) @selected($searchType === 'post')>Bài viết</option>
                                <option @class([$__VIEW_ID__ . '-sshell-1121212']) @attr(['value' => 'blog']) @selected($searchType === 'blog')>Tên blog</option>
                                <option @class([$__VIEW_ID__ . '-sshell-1121213']) @attr(['value' => 'image']) @selected($searchType === 'image')>Hình ảnh</option>
                                <option @class([$__VIEW_ID__ . '-sshell-1121214']) @attr(['value' => 'nickname']) @selected($searchType === 'nickname')>Nickname</option>
                            </select>
                            <input @class([$__VIEW_ID__ . '-sshell-112122']) @attr(['type' => 'search', 'name' => 'q', 'value' => $searchQuery, 'maxlength' => '80', 'required' => true, 'aria-label' => 'Tìm trong 360°plus'])>
                            <button @class([$__VIEW_ID__ . '-sshell-112123']) @attr(['type' => 'submit'])>Tìm</button>
                        </form>
                    </div>
                </div>
            </header>

            <main @class([$__VIEW_ID__ . '-sshell-12', 'y360-main'])>
                <div @class([$__VIEW_ID__ . '-sshell-121', 'y360-container'])>
                    @startMarker('reactive', 'sshell-121r1', ['stateKey' => ['flashNotice'], 'type' => 'if'])
                    @if($flashNotice !== '')
<div @class([$__VIEW_ID__ . '-sshell-121r1k11', 'y360-alert', 'y360-alert-ok', 'y360-flash', 'platform-shell', 'platform-protected-island']) @attr(['role' => 'status'])>@startMarker('output', 'sshell-121r1k11o1'){{ $flashNotice }}@endMarker('output', 'sshell-121r1k11o1')</div>
@endif
@endMarker('reactive', 'sshell-121r1')
                    @startMarker('blockoutlet', 'sshell-121b1')
                    @useBlock('content')
                    @endMarker('blockoutlet', 'sshell-121b1')
                </div>
            </main>

            <footer @class([$__VIEW_ID__ . '-sshell-13', 'y360-footer', 'platform-shell', 'platform-protected-island'])>
                <!-- Admin → Thiết lập → Website. Ô nào trống thì không hiện. Hàng liên kết ở trên; dưới là bản quyền và nền tảng. -->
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
                        <a @class([$__VIEW_ID__ . '-sshell-13121']) @attr(['href' => $__site->general->privacy_policy_url !== '' ? $__site->general->privacy_policy_url : '/chinh-sach-bao-mat'])>Chính sách Quyền Riêng tư</a>
                        <a @class([$__VIEW_ID__ . '-sshell-13122']) @attr(['href' => $__site->general->terms_url !== '' ? $__site->general->terms_url : '/dieu-khoan'])>Điều khoản Sử dụng Dịch vụ</a>
                        @startMarker('reactive', 'sshell-1312r1', ['stateKey' => [], 'type' => 'if'])
                        @if($__site->general->about_url !== '')
<a @class([$__VIEW_ID__ . '-sshell-1312r1k11']) @attr(['href' => $__site->general->about_url])>Giới thiệu</a>
@endif
@endMarker('reactive', 'sshell-1312r1')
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
