@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($pageTheme =  'classic', $authUser =  [], $csrfToken =  '', $flashNotice =  '', $formErrors =  [], $pageContext =  'album', $blog =  [], $owner =  [], $blogSettings =  [], $audioConfig =  [], $photos =  [], $albums =  [], $activeAlbum =  '', $albumNames =  [], $isOwner =  false)
@await
@extends($__layout__ . "y360", [ 'pageTheme'=> $pageTheme, 'authUser'=> $authUser, 'csrfToken'=> $csrfToken, 'flashNotice'=> $flashNotice, 'blogCssUrl'=> $blog['css_url'] ])
    @section('html:lang', 'vi')
    @section('meta:title', 'Album ảnh — ' . $blogSettings['blog_title'])
    @section('meta:description', $blogSettings['blog_description'] !== '' ? $blogSettings['blog_description'] : $__site['seo']['meta_description'])
    @section('meta:og:image', $blogSettings['header_image_url'] !== '' ? $blogSettings['header_image_url'] : $__site['seo']['og_image_url'])
    @block('content')
        <div @class([$__VIEW_ID__ . '-scontent-1', 'y360-blog-canvas', 'y360-font-'.($blogSettings['blog_font']), 'y360-pattern-'.($blogSettings['blog_bg_pattern'])]) @attr(['id' => 'blog-canvas', 'data-blog-id' => $blog['id'], 'data-blog-slug' => $blog['slug'], 'data-blog-title' => $blogSettings['blog_title'], 'data-page-context' => $pageContext, 'data-theme-css-url' => $blog['css_url'], 'data-audio-config' => json_encode($audioConfig)])>
            <div @class([$__VIEW_ID__ . '-scontent-11', 'y360-blog-banner']) @attr(['id' => 'yblogtitle'])>
                <div @class([$__VIEW_ID__ . '-scontent-111', 'y360-blog-banner-bar', 'mbd'])>
                    <div @class([$__VIEW_ID__ . '-scontent-1111'])>
                        <h1 @class([$__VIEW_ID__ . '-scontent-11111', 'y360-blog-banner-title'])>@startMarker('output', 'scontent-11111o1'){{ $blogSettings['blog_title'] }}@endMarker('output', 'scontent-11111o1')</h1>
                        @startMarker('reactive', 'scontent-1111r1', ['stateKey' => ['blogSettings'], 'type' => 'if'])
                        @if($blogSettings['blog_description'] !== '')
<p @class([$__VIEW_ID__ . '-scontent-1111r1k11', 'y360-blog-banner-desc'])>@startMarker('output', 'scontent-1111r1k11o1'){{ $blogSettings['blog_description'] }}@endMarker('output', 'scontent-1111r1k11o1')</p>
@endif
@endMarker('reactive', 'scontent-1111r1')
                    </div>
                </div>
                <nav @class([$__VIEW_ID__ . '-scontent-112', 'y360-blog-subnav']) @attr(['aria-label' => 'Điều hướng trong Blog'])>
                    <a @class([$__VIEW_ID__ . '-scontent-1121']) @attr(['href' => $blog['home_url']])>{{ trans('y360.portal.nav_home') }}</a>
                    <a @class([$__VIEW_ID__ . '-scontent-1122']) @attr(['href' => $blog['entries_url']])>{{ trans('y360.portal.nav_entries') }}</a>
                    <a @class([$__VIEW_ID__ . '-scontent-1123', 'is-active']) @attr(['href' => ($blog['home_url']).'/album'])>Album ảnh</a>
                    <a @class([$__VIEW_ID__ . '-scontent-1124']) @attr(['href' => $blog['guestbook_url']])>{{ trans('y360.portal.nav_guestbook') }}</a>
                    <a @class([$__VIEW_ID__ . '-scontent-1125']) @attr(['href' => $blog['profile_url']])>{{ trans('y360.portal.nav_profile') }}</a>
                </nav>
            </div>

            <section @class([$__VIEW_ID__ . '-scontent-12', 'y360-box', 'ycntmod']) @attr(['id' => 'album_box'])>
                <div @class([$__VIEW_ID__ . '-scontent-121', 'y360-box-head', 'rctop'])>
                    <span @class([$__VIEW_ID__ . '-scontent-1211'])>Album ảnh (@startMarker('output', 'scontent-1211o1'){{ count($photos) }}@endMarker('output', 'scontent-1211o1')) 
@startMarker('reactive', 'scontent-1211r1', ['stateKey' => ['activeAlbum'], 'type' => 'if'])
@if($activeAlbum !== '')
<span @class([$__VIEW_ID__ . '-scontent-1211r1k11'])>· @startMarker('output', 'scontent-1211r1k11o1'){{ $activeAlbum }}@endMarker('output', 'scontent-1211r1k11o1')</span>
@endif
@endMarker('reactive', 'scontent-1211r1')
</span>
                </div>
                <div @class([$__VIEW_ID__ . '-scontent-122', 'y360-box-body', 'mbd', 'bd'])>
                    @startMarker('reactive', 'scontent-122r1', ['stateKey' => ['formErrors'], 'type' => 'if'])
                    @if(count($formErrors) > 0)
<div @class([$__VIEW_ID__ . '-scontent-122r1k11', 'y360-alert', 'y360-alert-error']) @attr(['role' => 'alert'])>
                        @startMarker('reactive', 'scontent-122r1k11l1', ['stateKey' => ['formErrors'], 'type' => 'foreach'])
                        @foreach($formErrors as $err)
<div @class([$__VIEW_ID__ . "-scontent-122r1k11l11-{$loop->index}"])>@startMarker('output', "scontent-122r1k11l11o1-{$loop->index}"){{ $err }}@endMarker('output', "scontent-122r1k11l11o1-{$loop->index}")</div>
@endforeach
@endMarker('reactive', 'scontent-122r1k11l1')
                    </div>
@endif
@endMarker('reactive', 'scontent-122r1')

                    @startMarker('reactive', 'scontent-122r2', ['stateKey' => ['isOwner'], 'type' => 'if'])
                    @if($isOwner)
<form @class([$__VIEW_ID__ . '-scontent-122r2k11', 'platform-protected-island']) @attr(['method' => 'post', 'action' => '/cai-dat-blog/album', 'enctype' => 'multipart/form-data', 'style' => 'display:flex;gap:8px;flex-wrap:wrap;margin-bottom:14px;'])>
                        <input @class([$__VIEW_ID__ . '-scontent-122r2k111']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                        <input @class([$__VIEW_ID__ . '-scontent-122r2k112']) @attr(['type' => 'file', 'name' => 'photos[]', 'accept' => 'image/png,image/jpeg,image/gif,image/webp', 'multiple' => true, 'required' => true, 'aria-label' => 'Chọn ảnh (tối đa 10 ảnh, mỗi ảnh 5 MB, GIF 2 MB)'])>
                        <input @class([$__VIEW_ID__ . '-scontent-122r2k113', 'y360-input']) @attr(['style' => 'max-width:200px;', 'name' => 'album', 'maxlength' => '80', 'placeholder' => 'Tên album', 'aria-label' => 'Tên album', 'list' => 'y360-album-names'])>
                        <datalist @class([$__VIEW_ID__ . '-scontent-122r2k114']) @attr(['id' => 'y360-album-names'])>
                            @startMarker('reactive', 'scontent-122r2k114l1', ['stateKey' => ['albumNames'], 'type' => 'foreach'])
                            @foreach($albumNames as $albumName)
<option @class([$__VIEW_ID__ . "-scontent-122r2k114l11-{$loop->index}"]) @attr(['value' => $albumName])></option>
@endforeach
@endMarker('reactive', 'scontent-122r2k114l1')
                        </datalist>
                        <input @class([$__VIEW_ID__ . '-scontent-122r2k115', 'y360-input']) @attr(['style' => 'max-width:240px;', 'name' => 'caption', 'maxlength' => '200', 'placeholder' => 'Chú thích', 'aria-label' => 'Chú thích'])>
                        <button @class([$__VIEW_ID__ . '-scontent-122r2k116', 'y360-btn']) @attr(['type' => 'submit'])>Tải lên</button>
                        <a @class([$__VIEW_ID__ . '-scontent-122r2k117']) @attr(['href' => '/cai-dat-blog/quan-ly-album'])>Quản lý album</a>
                    </form>
@endif
@endMarker('reactive', 'scontent-122r2')

                    @startMarker('reactive', 'scontent-122r3', ['stateKey' => ['albums'], 'type' => 'if'])
                    @if(count($albums) > 0)
<div @class([$__VIEW_ID__ . '-scontent-122r3k11']) @attr(['style' => 'display:flex;gap:6px;flex-wrap:wrap;margin-bottom:12px;'])>
                        <a @class([$__VIEW_ID__ . '-scontent-122r3k111', 'y360-badge']) @attr(['href' => ($blog['home_url']).'/album'])>Tất cả</a>
                        @startMarker('reactive', 'scontent-122r3k11l1', ['stateKey' => ['albums'], 'type' => 'foreach'])
                        @foreach($albums as $al)
<a @class([$__VIEW_ID__ . "-scontent-122r3k11l11-{$al['url']}", 'y360-badge']) @attr(['href' => $al['url']])>📁 @startMarker('output', "scontent-122r3k11l11o1-{$al['url']}"){{ $al['name'] }}@endMarker('output', "scontent-122r3k11l11o1-{$al['url']}")</a>
@endforeach
@endMarker('reactive', 'scontent-122r3k11l1')
                    </div>
@endif
@endMarker('reactive', 'scontent-122r3')

                    @startMarker('reactive', 'scontent-122r4', ['stateKey' => ['albums', 'isOwner'], 'type' => 'if'])
                    @if($isOwner && count($albums) > 0)
<details @class([$__VIEW_ID__ . '-scontent-122r4k11', 'y360-album-access', 'platform-protected-island'])>
                        <summary @class([$__VIEW_ID__ . '-scontent-122r4k111'])>Quyền xem từng album</summary>
                        @startMarker('reactive', 'scontent-122r4k11l1', ['stateKey' => ['albums'], 'type' => 'foreach'])
                        @foreach($albums as $al)
<form @class([$__VIEW_ID__ . "-scontent-122r4k11l11-{$al['url']}"]) @attr(['method' => 'post', 'action' => '/cai-dat-blog/album-quyen'])>
                            <input @class([$__VIEW_ID__ . "-scontent-122r4k11l111-{$al['url']}"]) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                            <input @class([$__VIEW_ID__ . "-scontent-122r4k11l112-{$al['url']}"]) @attr(['type' => 'hidden', 'name' => '_method', 'value' => 'PUT'])>
                            <input @class([$__VIEW_ID__ . "-scontent-122r4k11l113-{$al['url']}"]) @attr(['type' => 'hidden', 'name' => 'album', 'value' => $al['name']])>
                            <strong @class([$__VIEW_ID__ . "-scontent-122r4k11l114-{$al['url']}"])>@startMarker('output', "scontent-122r4k11l114o1-{$al['url']}"){{ $al['name'] }}@endMarker('output', "scontent-122r4k11l114o1-{$al['url']}")</strong>
                            <select @class([$__VIEW_ID__ . "-scontent-122r4k11l115-{$al['url']}", 'y360-select']) @attr(['name' => 'visibility', 'aria-label' => 'Quyền xem album '.($al['name'])])>
                                <option @class([$__VIEW_ID__ . "-scontent-122r4k11l1151-{$al['url']}"]) @attr(['value' => 'public']) @selected($al['visibility'] === 'public')>@startMarker('output', "scontent-122r4k11l1151o1-{$al['url']}"){{ trans('y360.blog.visibility_public') }}@endMarker('output', "scontent-122r4k11l1151o1-{$al['url']}")</option>
                                <option @class([$__VIEW_ID__ . "-scontent-122r4k11l1152-{$al['url']}"]) @attr(['value' => 'friends']) @selected($al['visibility'] === 'friends')>@startMarker('output', "scontent-122r4k11l1152o1-{$al['url']}"){{ trans('y360.blog.visibility_friends') }}@endMarker('output', "scontent-122r4k11l1152o1-{$al['url']}")</option>
                                <option @class([$__VIEW_ID__ . "-scontent-122r4k11l1153-{$al['url']}"]) @attr(['value' => 'family']) @selected($al['visibility'] === 'family')>@startMarker('output', "scontent-122r4k11l1153o1-{$al['url']}"){{ trans('y360.blog.visibility_family') }}@endMarker('output', "scontent-122r4k11l1153o1-{$al['url']}")</option>
                                <option @class([$__VIEW_ID__ . "-scontent-122r4k11l1154-{$al['url']}"]) @attr(['value' => 'close']) @selected($al['visibility'] === 'close')>@startMarker('output', "scontent-122r4k11l1154o1-{$al['url']}"){{ trans('y360.blog.visibility_close') }}@endMarker('output', "scontent-122r4k11l1154o1-{$al['url']}")</option>
                                <option @class([$__VIEW_ID__ . "-scontent-122r4k11l1155-{$al['url']}"]) @attr(['value' => 'private']) @selected($al['visibility'] === 'private')>@startMarker('output', "scontent-122r4k11l1155o1-{$al['url']}"){{ trans('y360.blog.visibility_private') }}@endMarker('output', "scontent-122r4k11l1155o1-{$al['url']}")</option>
                            </select>
                            <button @class([$__VIEW_ID__ . "-scontent-122r4k11l116-{$al['url']}", 'y360-btn', 'y360-btn-secondary']) @attr(['type' => 'submit'])>Lưu</button>
                        </form>
@endforeach
@endMarker('reactive', 'scontent-122r4k11l1')
                    </details>
@endif
@endMarker('reactive', 'scontent-122r4')

                    @startMarker('reactive', 'scontent-122r5', ['stateKey' => ['photos'], 'type' => 'if'])
                    @if(count($photos) === 0)
<p @class([$__VIEW_ID__ . '-scontent-122r5k11']) @attr(['style' => 'color:var(--y360-muted);'])>Album chưa có ảnh.</p>
@endif
@endMarker('reactive', 'scontent-122r5')
                    <div @class([$__VIEW_ID__ . '-scontent-1221', 'y360-photo-grid'])>
                        @startMarker('reactive', 'scontent-1221l1', ['stateKey' => ['photos'], 'type' => 'foreach'])
                        @foreach($photos as $ph)
<figure @class([$__VIEW_ID__ . "-scontent-1221l11-{$ph['id']}"])>
                            <a @class([$__VIEW_ID__ . "-scontent-1221l111-{$ph['id']}"]) @attr(['href' => $ph['page_url']])>
                                <img @class([$__VIEW_ID__ . "-scontent-1221l1111-{$ph['id']}"]) @attr(['src' => $ph['url'], 'alt' => $ph['caption'] !== '' ? $ph['caption'] : $ph['album'], 'width' => $ph['width'], 'height' => $ph['height'], 'loading' => 'lazy'])>
                            </a>
                            <figcaption @class([$__VIEW_ID__ . "-scontent-1221l112-{$ph['id']}"])>@startMarker('output', "scontent-1221l112o1-{$ph['id']}"){{ $ph['caption'] !== '' ? $ph['caption'] : $ph['album'] }}@endMarker('output', "scontent-1221l112o1-{$ph['id']}") · <a @class([$__VIEW_ID__ . "-scontent-1221l1121-{$ph['id']}"]) @attr(['href' => $ph['page_url']])>Lời bình (@startMarker('output', "scontent-1221l1121o1-{$ph['id']}"){{ $ph['comment_count'] }}@endMarker('output', "scontent-1221l1121o1-{$ph['id']}"))</a></figcaption>
                            @startMarker('reactive', "scontent-1221l11r1-{$ph['id']}", ['stateKey' => ['isOwner'], 'type' => 'if'])
                            @if($isOwner)
<form @class([$__VIEW_ID__ . "-scontent-1221l11r1k11-{$ph['id']}", 'platform-protected-island']) @attr(['method' => 'post', 'action' => '/cai-dat-blog/album/'.($ph['id'])])>
                                <input @class([$__VIEW_ID__ . "-scontent-1221l11r1k111-{$ph['id']}"]) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                                <input @class([$__VIEW_ID__ . "-scontent-1221l11r1k112-{$ph['id']}"]) @attr(['type' => 'hidden', 'name' => '_method', 'value' => 'DELETE'])>
                                <button @class([$__VIEW_ID__ . "-scontent-1221l11r1k113-{$ph['id']}", 'y360-mini-btn']) @attr(['type' => 'submit'])>Xóa</button>
                            </form>
@endif
@endMarker('reactive', "scontent-1221l11r1-{$ph['id']}")
                        </figure>
@endforeach
@endMarker('reactive', 'scontent-1221l1')
                    </div>
                </div>
            </section>
        </div>
    @endblock
