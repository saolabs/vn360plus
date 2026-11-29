@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($pageTheme =  'classic', $authUser =  [], $csrfToken =  '', $flashNotice =  '', $formErrors =  [], $activeKind =  '', $kinds =  [], $reviews =  [])
@await
@extends($__layout__ . "y360", [ 'pageTheme'=> $pageTheme, 'authUser'=> $authUser, 'csrfToken'=> $csrfToken, 'flashNotice'=> $flashNotice ])
    @section('html:lang', 'vi')
    @section('meta:title', 'Đánh giá' . ' — ' . $__site['general']['website_name'])
    @section('meta:description', 'Đánh giá phim, sách, quán xá và đồ dùng do blogger viết.')
    @block('content')
        <nav @class([$__VIEW_ID__ . '-scontent-1', 'y360-subtabs']) @attr(['aria-label' => 'Mục trong Cộng đồng'])>
            <a @class([$__VIEW_ID__ . '-scontent-11', 'y360-tab-link']) @attr(['href' => '/cong-dong'])>Blog</a>
            <a @class([$__VIEW_ID__ . '-scontent-12', 'y360-tab-link']) @attr(['href' => '/nhom'])>Nhóm</a>
            <a @class([$__VIEW_ID__ . '-scontent-13', 'y360-tab-link', 'is-active']) @attr(['href' => '/danh-gia'])>Đánh giá</a>
        </nav>
        <div @class([$__VIEW_ID__ . '-scontent-2', 'y360-community'])>
            <section @class([$__VIEW_ID__ . '-scontent-21', 'y360-box'])>
                <div @class([$__VIEW_ID__ . '-scontent-211', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-2111'])>Đánh giá mới</span></div>
                <div @class([$__VIEW_ID__ . '-scontent-212', 'y360-box-body'])>
                    <div @class([$__VIEW_ID__ . '-scontent-2121', 'y360-inline-form'])>
                        <a @class([$__VIEW_ID__ . '-scontent-21211', 'y360-badge']) @attr(['href' => '/danh-gia'])>Tất cả</a>
                        @startMarker('reactive', 'scontent-2121l1', ['stateKey' => ['kinds'], 'type' => 'foreach'])
                        @foreach($kinds as $k)
<a @class([$__VIEW_ID__ . "-scontent-2121l11-{$k['key']}", 'y360-badge', ($activeKind === $k['key'] ? 'is-active' : '')]) @attr(['href' => $k['url']])>@startMarker('output', "scontent-2121l11o1-{$k['key']}"){{ $k['label'] }}@endMarker('output', "scontent-2121l11o1-{$k['key']}")</a>
@endforeach
@endMarker('reactive', 'scontent-2121l1')
                    </div>
                    @startMarker('reactive', 'scontent-212r1', ['stateKey' => ['reviews'], 'type' => 'if'])
                    @if(count($reviews) === 0)
<p @class([$__VIEW_ID__ . '-scontent-212r1k11'])>Chưa có bài đánh giá nào.</p>
@endif
@endMarker('reactive', 'scontent-212r1')
                    @startMarker('reactive', 'scontent-212l2', ['stateKey' => ['reviews'], 'type' => 'foreach'])
                    @foreach($reviews as $r)
<article @class([$__VIEW_ID__ . "-scontent-212l21-{$r['id']}", 'y360-latest'])>
                        <a @class([$__VIEW_ID__ . "-scontent-212l211-{$r['id']}"]) @attr(['href' => $r['author_url']])><img @class([$__VIEW_ID__ . "-scontent-212l2111-{$r['id']}", 'y360-avatar-sm']) @attr(['src' => $r['avatar'], 'alt' => $r['author']])></a>
                        <div @class([$__VIEW_ID__ . "-scontent-212l212-{$r['id']}"]) @attr(['style' => 'flex:1;'])>
                            <h3 @class([$__VIEW_ID__ . "-scontent-212l2121-{$r['id']}"])>@startMarker('output', "scontent-212l2121o1-{$r['id']}"){{ $r['title'] }}@endMarker('output', "scontent-212l2121o1-{$r['id']}") <span @class([$__VIEW_ID__ . "-scontent-212l21211-{$r['id']}", 'y360-stars']) @attr(['title' => ($r['rating']).' trên 5'])>@startMarker('output', "scontent-212l21211o1-{$r['id']}"){{ $r['stars'] }}@endMarker('output', "scontent-212l21211o1-{$r['id']}")</span></h3>
                            <small @class([$__VIEW_ID__ . "-scontent-212l2122-{$r['id']}"])><span @class([$__VIEW_ID__ . "-scontent-212l21221-{$r['id']}", 'y360-badge'])>@startMarker('output', "scontent-212l21221o1-{$r['id']}"){{ $r['kind_label'] }}@endMarker('output', "scontent-212l21221o1-{$r['id']}")</span> <a @class([$__VIEW_ID__ . "-scontent-212l21222-{$r['id']}"]) @attr(['href' => $r['author_url']])>@startMarker('output', "scontent-212l21222o1-{$r['id']}"){{ $r['author'] }}@endMarker('output', "scontent-212l21222o1-{$r['id']}")</a> · @startMarker('output', "scontent-212l2122o1-{$r['id']}"){{ $r['time_label'] }}@endMarker('output', "scontent-212l2122o1-{$r['id']}")</small>
                            <p @class([$__VIEW_ID__ . "-scontent-212l2123-{$r['id']}"]) @attr(['style' => 'white-space:pre-line;'])>@startMarker('output', "scontent-212l2123o1-{$r['id']}"){!! $r['content_html'] !!}@endMarker('output', "scontent-212l2123o1-{$r['id']}")</p>
                            @startMarker('reactive', "scontent-212l212r1-{$r['id']}", ['stateKey' => [], 'type' => 'if'])
                            @if($r['can_delete'])
<form @class([$__VIEW_ID__ . "-scontent-212l212r1k11-{$r['id']}"]) @attr(['method' => 'post', 'action' => '/danh-gia/'.($r['id'])])>
                                <input @class([$__VIEW_ID__ . "-scontent-212l212r1k111-{$r['id']}"]) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                                <input @class([$__VIEW_ID__ . "-scontent-212l212r1k112-{$r['id']}"]) @attr(['type' => 'hidden', 'name' => '_method', 'value' => 'DELETE'])>
                                <button @class([$__VIEW_ID__ . "-scontent-212l212r1k113-{$r['id']}", 'y360-mini-btn']) @attr(['type' => 'submit'])>Xóa</button>
                            </form>
@endif
@endMarker('reactive', "scontent-212l212r1-{$r['id']}")
                        </div>
                    </article>
@endforeach
@endMarker('reactive', 'scontent-212l2')
                </div>
            </section>
            <aside @class([$__VIEW_ID__ . '-scontent-22'])>
                <section @class([$__VIEW_ID__ . '-scontent-221', 'y360-box'])>
                    <div @class([$__VIEW_ID__ . '-scontent-2211', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-22111'])>Viết đánh giá</span></div>
                    <div @class([$__VIEW_ID__ . '-scontent-2212', 'y360-box-body'])>
                @startMarker('reactive', 'scontent-2212r1', ['stateKey' => ['formErrors'], 'type' => 'if'])
                @if(count($formErrors) > 0)
<div @class([$__VIEW_ID__ . '-scontent-2212r1k11', 'y360-alert', 'y360-alert-error']) @attr(['role' => 'alert'])>
                    @startMarker('reactive', 'scontent-2212r1k11l1', ['stateKey' => ['formErrors'], 'type' => 'foreach'])
                    @foreach($formErrors as $err)
<div @class([$__VIEW_ID__ . "-scontent-2212r1k11l11-{$loop->index}"])>@startMarker('output', "scontent-2212r1k11l11o1-{$loop->index}"){{ $err }}@endMarker('output', "scontent-2212r1k11l11o1-{$loop->index}")</div>
@endforeach
@endMarker('reactive', 'scontent-2212r1k11l1')
                </div>
@endif
@endMarker('reactive', 'scontent-2212r1')
                        @startMarker('reactive', 'scontent-2212r2', ['stateKey' => ['authUser'], 'type' => 'if'])
                        @if(count($authUser) > 0)
<form @class([$__VIEW_ID__ . '-scontent-2212r2k11']) @attr(['method' => 'post', 'action' => '/danh-gia'])>
                            <input @class([$__VIEW_ID__ . '-scontent-2212r2k111']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                            <div @class([$__VIEW_ID__ . '-scontent-2212r2k112', 'y360-field'])><label @class([$__VIEW_ID__ . '-scontent-2212r2k1121']) @attr(['for' => 'rv-kind'])>Loại</label>
                                <select @class([$__VIEW_ID__ . '-scontent-2212r2k1122', 'y360-select']) @attr(['id' => 'rv-kind', 'name' => 'kind'])>
@startMarker('reactive', 'scontent-2212r2k1122l1', ['stateKey' => ['kinds'], 'type' => 'foreach'])
@foreach($kinds as $k)
<option @class([$__VIEW_ID__ . "-scontent-2212r2k1122l11-{$k['key']}"]) @attr(['value' => $k['key']])>@startMarker('output', "scontent-2212r2k1122l11o1-{$k['key']}"){{ $k['label'] }}@endMarker('output', "scontent-2212r2k1122l11o1-{$k['key']}")</option>
@endforeach
@endMarker('reactive', 'scontent-2212r2k1122l1')
</select>
                            </div>
                            <div @class([$__VIEW_ID__ . '-scontent-2212r2k113', 'y360-field'])><label @class([$__VIEW_ID__ . '-scontent-2212r2k1131']) @attr(['for' => 'rv-title'])>Tên phim, sách, quán…</label><input @class([$__VIEW_ID__ . '-scontent-2212r2k1132', 'y360-input']) @attr(['id' => 'rv-title', 'name' => 'title', 'required' => true, 'maxlength' => '160'])></div>
                            <div @class([$__VIEW_ID__ . '-scontent-2212r2k114', 'y360-field'])><label @class([$__VIEW_ID__ . '-scontent-2212r2k1141']) @attr(['for' => 'rv-rating'])>Số sao</label>
                                <select @class([$__VIEW_ID__ . '-scontent-2212r2k1142', 'y360-select']) @attr(['id' => 'rv-rating', 'name' => 'rating'])>
                                    <option @class([$__VIEW_ID__ . '-scontent-2212r2k11421']) @attr(['value' => '5'])>★★★★★ Tuyệt</option>
                                    <option @class([$__VIEW_ID__ . '-scontent-2212r2k11422']) @attr(['value' => '4'])>★★★★☆ Hay</option>
                                    <option @class([$__VIEW_ID__ . '-scontent-2212r2k11423']) @attr(['value' => '3'])>★★★☆☆ Tạm</option>
                                    <option @class([$__VIEW_ID__ . '-scontent-2212r2k11424']) @attr(['value' => '2'])>★★☆☆☆ Dở</option>
                                    <option @class([$__VIEW_ID__ . '-scontent-2212r2k11425']) @attr(['value' => '1'])>★☆☆☆☆ Rất dở</option>
                                </select>
                            </div>
                            <div @class([$__VIEW_ID__ . '-scontent-2212r2k115', 'y360-field'])><label @class([$__VIEW_ID__ . '-scontent-2212r2k1151']) @attr(['for' => 'rv-content'])>Cảm nhận</label><textarea @class([$__VIEW_ID__ . '-scontent-2212r2k1152', 'y360-textarea']) @attr(['id' => 'rv-content', 'name' => 'content', 'rows' => '5', 'required' => true, 'maxlength' => '2000'])></textarea></div>
                            <button @class([$__VIEW_ID__ . '-scontent-2212r2k116', 'y360-btn']) @attr(['type' => 'submit'])>Đăng đánh giá</button>
                        </form>
@endif
@endMarker('reactive', 'scontent-2212r2')
                        @startMarker('reactive', 'scontent-2212r3', ['stateKey' => ['authUser'], 'type' => 'if'])
                        @if(count($authUser) === 0)
<p @class([$__VIEW_ID__ . '-scontent-2212r3k11'])><a @class([$__VIEW_ID__ . '-scontent-2212r3k111']) @attr(['href' => '/dang-nhap'])>Đăng nhập để viết đánh giá →</a></p>
@endif
@endMarker('reactive', 'scontent-2212r3')
                    </div>
                </section>
            </aside>
        </div>
    @endblock
