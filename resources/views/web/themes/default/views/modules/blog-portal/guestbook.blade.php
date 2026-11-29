@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($pageTheme =  'classic', $authUser =  [], $csrfToken =  '', $flashNotice =  '', $formErrors =  [], $pageContext =  'guestbook', $blog =  [], $owner =  [], $blogSettings =  [], $audioConfig =  [], $guestbookEntries =  [], $isOwner =  false)
@await
@extends($__layout__ . "y360", [ 'pageTheme'=> $pageTheme, 'authUser'=> $authUser, 'csrfToken'=> $csrfToken, 'flashNotice'=> $flashNotice, 'blogCssUrl'=> $blog['css_url'] ])
    @section('html:lang', 'vi')
    @section('meta:title', trans('y360.portal.guestbook_title') . ' — ' . $blogSettings['blog_title'])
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
                    <a @class([$__VIEW_ID__ . '-scontent-1123']) @attr(['href' => ($blog['home_url']).'/album'])>Album ảnh</a>
                    <a @class([$__VIEW_ID__ . '-scontent-1124', 'is-active']) @attr(['href' => $blog['guestbook_url']])>{{ trans('y360.portal.nav_guestbook') }}</a>
                    <a @class([$__VIEW_ID__ . '-scontent-1125']) @attr(['href' => $blog['profile_url']])>{{ trans('y360.portal.nav_profile') }}</a>
                </nav>
            </div>

            <section @class([$__VIEW_ID__ . '-scontent-12', 'y360-box', 'ycntmod']) @attr(['id' => 'guestbook_box'])>
                <div @class([$__VIEW_ID__ . '-scontent-121', 'y360-box-head', 'rctop'])>
                    <span @class([$__VIEW_ID__ . '-scontent-1211'])>{{ trans('y360.portal.guestbook_title') }} (@startMarker('output', 'scontent-1211o1'){{ count($guestbookEntries) }}@endMarker('output', 'scontent-1211o1'))</span>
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

                    @startMarker('reactive', 'scontent-122r2', ['stateKey' => ['authUser'], 'type' => 'if'])
                    @if(count($authUser) > 0)
<form @class([$__VIEW_ID__ . '-scontent-122r2k11']) @attr(['method' => 'post', 'action' => '/'.($blog['slug']).'/guestbook', 'style' => 'margin-bottom:16px;'])>
                        <input @class([$__VIEW_ID__ . '-scontent-122r2k111']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                        <div @class([$__VIEW_ID__ . '-scontent-122r2k112', 'y360-field'])>
                            <textarea @class([$__VIEW_ID__ . '-scontent-122r2k1121', 'y360-textarea']) @attr(['name' => 'content', 'rows' => '3', 'maxlength' => '600', 'required' => true, 'placeholder' => trans('y360.portal.guestbook_placeholder')])></textarea>
                        </div>
                        <div @class([$__VIEW_ID__ . '-scontent-122r2k113']) @attr(['style' => 'display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;'])>
                            <label @class([$__VIEW_ID__ . '-scontent-122r2k1131']) @attr(['style' => 'display:inline-flex;align-items:center;gap:6px;margin:0;font-weight:400;'])>
                                <input @class([$__VIEW_ID__ . '-scontent-122r2k11311']) @attr(['type' => 'checkbox', 'name' => 'is_private', 'value' => '1'])>
                                <span @class([$__VIEW_ID__ . '-scontent-122r2k11312'])>Gửi riêng cho chủ nhà</span>
                            </label>
                            <button @class([$__VIEW_ID__ . '-scontent-122r2k1132', 'y360-btn']) @attr(['type' => 'submit'])>{{ trans('y360.portal.guestbook_submit') }}</button>
                        </div>
                    </form>
@endif
@endMarker('reactive', 'scontent-122r2')

                    @startMarker('reactive', 'scontent-122r3', ['stateKey' => ['authUser'], 'type' => 'if'])
                    @if(count($authUser) === 0)
<p @class([$__VIEW_ID__ . '-scontent-122r3k11'])><a @class([$__VIEW_ID__ . '-scontent-122r3k111']) @attr(['href' => '/dang-nhap'])>Đăng nhập để ký Sổ lưu bút →</a></p>
@endif
@endMarker('reactive', 'scontent-122r3')

                    @startMarker('reactive', 'scontent-122r4', ['stateKey' => ['guestbookEntries'], 'type' => 'if'])
                    @if(count($guestbookEntries) === 0)
<p @class([$__VIEW_ID__ . '-scontent-122r4k11']) @attr(['style' => 'color:var(--y360-muted);'])>Chưa có lời nhắn nào trong Sổ lưu bút.</p>
@endif
@endMarker('reactive', 'scontent-122r4')

                    @startMarker('reactive', 'scontent-122l5', ['stateKey' => ['guestbookEntries'], 'type' => 'foreach'])
                    @foreach($guestbookEntries as $entry)
<div @class([$__VIEW_ID__ . "-scontent-122l51-{$entry['id']}", 'y360-post-card']) @attr(['style' => 'display:flex;gap:10px;align-items:flex-start;'])>
                        <img @class([$__VIEW_ID__ . "-scontent-122l511-{$entry['id']}", 'y360-avatar-sm']) @attr(['src' => $entry['author_avatar'], 'alt' => ''])>
                        <div @class([$__VIEW_ID__ . "-scontent-122l512-{$entry['id']}"]) @attr(['style' => 'flex:1;'])>
                            <div @class([$__VIEW_ID__ . "-scontent-122l5121-{$entry['id']}"]) @attr(['style' => 'display:flex;justify-content:space-between;align-items:center;gap:8px;'])>
                                <div @class([$__VIEW_ID__ . "-scontent-122l51211-{$entry['id']}"])>
                                    <strong @class([$__VIEW_ID__ . "-scontent-122l512111-{$entry['id']}"])><a @class([$__VIEW_ID__ . "-scontent-122l5121111-{$entry['id']}"]) @attr(['href' => $entry['author_url']])>@startMarker('output', "scontent-122l5121111o1-{$entry['id']}"){{ $entry['author_name'] }}@endMarker('output', "scontent-122l5121111o1-{$entry['id']}")</a></strong>
                                    @startMarker('reactive', "scontent-122l51211r1-{$entry['id']}", ['stateKey' => [], 'type' => 'if'])
                                    @if($entry['is_private'])
<span @class([$__VIEW_ID__ . "-scontent-122l51211r1k11-{$entry['id']}", 'y360-badge'])>Riêng tư</span>
@endif
@endMarker('reactive', "scontent-122l51211r1-{$entry['id']}")
                                    <small @class([$__VIEW_ID__ . "-scontent-122l512112-{$entry['id']}"]) @attr(['style' => 'color:var(--y360-muted);margin-left:6px;'])>@startMarker('output', "scontent-122l512112o1-{$entry['id']}"){{ $entry['created_label'] }}@endMarker('output', "scontent-122l512112o1-{$entry['id']}")</small>
                                </div>
                                @startMarker('reactive', "scontent-122l5121r1-{$entry['id']}", ['stateKey' => [], 'type' => 'if'])
                                @if($entry['can_delete'])
<form @class([$__VIEW_ID__ . "-scontent-122l5121r1k11-{$entry['id']}"]) @attr(['method' => 'post', 'action' => '/guestbook/'.($entry['id'])])>
                                    <input @class([$__VIEW_ID__ . "-scontent-122l5121r1k111-{$entry['id']}"]) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                                    <input @class([$__VIEW_ID__ . "-scontent-122l5121r1k112-{$entry['id']}"]) @attr(['type' => 'hidden', 'name' => '_method', 'value' => 'DELETE'])>
                                    <button @class([$__VIEW_ID__ . "-scontent-122l5121r1k113-{$entry['id']}", 'y360-btn', 'y360-btn-secondary']) @attr(['type' => 'submit'])>Xóa</button>
                                </form>
@endif
@endMarker('reactive', "scontent-122l5121r1-{$entry['id']}")
                            </div>
                            <p @class([$__VIEW_ID__ . "-scontent-122l5122-{$entry['id']}"]) @attr(['style' => 'margin:6px 0 0;white-space:pre-line;'])>@startMarker('output', "scontent-122l5122o1-{$entry['id']}"){!! $entry['content_html'] !!}@endMarker('output', "scontent-122l5122o1-{$entry['id']}")</p>
                        </div>
                    </div>
@endforeach
@endMarker('reactive', 'scontent-122l5')
                </div>
            </section>
        </div>
    @endblock
