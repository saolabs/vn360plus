@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($pageTheme =  'classic', $authUser =  [], $csrfToken =  '', $flashNotice =  '', $formErrors =  [], $albums =  [], $categories =  [], $albumUrl =  '')
@await
@extends($__layout__ . "y360", [ 'pageTheme'=> $pageTheme, 'authUser'=> $authUser, 'csrfToken'=> $csrfToken, 'flashNotice'=> $flashNotice ])
    @section('html:lang', 'vi')
    @section('meta:title', 'Quản lý album')
    @block('content')
        <div @class([$__VIEW_ID__ . '-scontent-1', 'y360-settings', 'y360-classic', 'y360-classic-green'])>
        @startMarker('component', 'scontent-1c1')
        @include($__base__ . 'components.settings-nav', ['username'=> $authUser['username'] ?? '', 'home'=> $authUser['username'] ?? '', 'current'=> 'albums'])
        @endMarker('component', 'scontent-1c1')
        <div @class([$__VIEW_ID__ . '-scontent-11', 'y360-settings-main'])>
            <section @class([$__VIEW_ID__ . '-scontent-111', 'y360-box'])>
                <div @class([$__VIEW_ID__ . '-scontent-1111', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-11111'])>Thêm album</span></div>
                <div @class([$__VIEW_ID__ . '-scontent-1112', 'y360-box-body'])>
                    @startMarker('reactive', 'scontent-1112r1', ['stateKey' => ['formErrors'], 'type' => 'if'])
                    @if(count($formErrors) > 0)
<div @class([$__VIEW_ID__ . '-scontent-1112r1k11', 'y360-alert', 'y360-alert-error']) @attr(['role' => 'alert'])>
                        @startMarker('reactive', 'scontent-1112r1k11l1', ['stateKey' => ['formErrors'], 'type' => 'foreach'])
                        @foreach($formErrors as $err)
<div @class([$__VIEW_ID__ . "-scontent-1112r1k11l11-{$loop->index}"])>@startMarker('output', "scontent-1112r1k11l11o1-{$loop->index}"){{ $err }}@endMarker('output', "scontent-1112r1k11l11o1-{$loop->index}")</div>
@endforeach
@endMarker('reactive', 'scontent-1112r1k11l1')
                    </div>
@endif
@endMarker('reactive', 'scontent-1112r1')
                    <form @class([$__VIEW_ID__ . '-scontent-11121', 'y360-album-row']) @attr(['method' => 'post', 'action' => '/cai-dat-blog/quan-ly-album'])>
                        <input @class([$__VIEW_ID__ . '-scontent-111211']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                        <input @class([$__VIEW_ID__ . '-scontent-111212', 'y360-input']) @attr(['name' => 'name', 'required' => true, 'maxlength' => '80', 'placeholder' => 'Tên album', 'aria-label' => 'Tên album mới'])>
                        <select @class([$__VIEW_ID__ . '-scontent-111213', 'y360-select']) @attr(['name' => 'category', 'aria-label' => 'Thể loại album mới'])>
                            <option @class([$__VIEW_ID__ . '-scontent-1112131']) @attr(['value' => ''])>-- Thể loại --</option>
                            @startMarker('reactive', 'scontent-111213l1', ['stateKey' => ['categories'], 'type' => 'foreach'])
                            @foreach($categories as $c)
<option @class([$__VIEW_ID__ . "-scontent-111213l11-{$loop->index}"]) @attr(['value' => $c])>@startMarker('output', "scontent-111213l11o1-{$loop->index}"){{ $c }}@endMarker('output', "scontent-111213l11o1-{$loop->index}")</option>
@endforeach
@endMarker('reactive', 'scontent-111213l1')
                        </select>
                        <button @class([$__VIEW_ID__ . '-scontent-111214', 'y360-btn']) @attr(['type' => 'submit'])>Thêm album</button>
                    </form>
                </div>
            </section>

            <section @class([$__VIEW_ID__ . '-scontent-112', 'y360-box'])>
                <div @class([$__VIEW_ID__ . '-scontent-1121', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-11211'])>Sắp xếp album (tổng cộng @startMarker('output', 'scontent-11211o1'){{ count($albums) }}@endMarker('output', 'scontent-11211o1'))</span></div>
                <div @class([$__VIEW_ID__ . '-scontent-1122', 'y360-box-body'])>
                    @startMarker('reactive', 'scontent-1122r1', ['stateKey' => ['albums'], 'type' => 'if'])
                    @if(count($albums) === 0)
<p @class([$__VIEW_ID__ . '-scontent-1122r1k11'])>Chưa có album nào.</p>
@endif
@endMarker('reactive', 'scontent-1122r1')
                    @startMarker('reactive', 'scontent-1122r2', ['stateKey' => ['albums'], 'type' => 'if'])
                    @if(count($albums) > 0)
<p @class([$__VIEW_ID__ . '-scontent-1122r2k11', 'y360-hint'])>Số thứ tự nhỏ đứng trước. <a @class([$__VIEW_ID__ . '-scontent-1122r2k111']) @attr(['href' => $albumUrl])>Xem trang album và tải ảnh lên</a></p>
@endif
@endMarker('reactive', 'scontent-1122r2')
                    @startMarker('reactive', 'scontent-1122l3', ['stateKey' => ['albums'], 'type' => 'foreach'])
                    @foreach($albums as $al)
<div @class([$__VIEW_ID__ . "-scontent-1122l31-{$al['key']}", 'y360-album-item'])>
                        <form @class([$__VIEW_ID__ . "-scontent-1122l311-{$al['key']}", 'y360-album-row']) @attr(['method' => 'post', 'action' => '/cai-dat-blog/quan-ly-album'])>
                            <input @class([$__VIEW_ID__ . "-scontent-1122l3111-{$al['key']}"]) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                            <input @class([$__VIEW_ID__ . "-scontent-1122l3112-{$al['key']}"]) @attr(['type' => 'hidden', 'name' => '_method', 'value' => 'PUT'])>
                            <input @class([$__VIEW_ID__ . "-scontent-1122l3113-{$al['key']}"]) @attr(['type' => 'hidden', 'name' => 'album', 'value' => $al['name']])>
                            <input @class([$__VIEW_ID__ . "-scontent-1122l3114-{$al['key']}", 'y360-input', 'y360-album-position']) @attr(['type' => 'number', 'name' => 'position', 'min' => '0', 'max' => '999', 'value' => $al['position'], 'aria-label' => 'Thứ tự album '.($al['name'])])>
                            <input @class([$__VIEW_ID__ . "-scontent-1122l3115-{$al['key']}", 'y360-input']) @attr(['name' => 'name', 'required' => true, 'maxlength' => '80', 'value' => $al['name'], 'aria-label' => 'Tên album '.($al['name'])])>
                            <select @class([$__VIEW_ID__ . "-scontent-1122l3116-{$al['key']}", 'y360-select']) @attr(['name' => 'category', 'aria-label' => 'Thể loại album '.($al['name'])])>
                                <option @class([$__VIEW_ID__ . "-scontent-1122l31161-{$al['key']}"]) @attr(['value' => '']) @selected($al['category'] === '')>-- Thể loại --</option>
                                @startMarker('reactive', "scontent-1122l3116l1-{$al['key']}", ['stateKey' => ['categories'], 'type' => 'foreach'])
                                @foreach($categories as $c)
<option @class([$__VIEW_ID__ . "-scontent-1122l3116l11-{$al['key']}-{$loop->index}"]) @attr(['value' => $c]) @selected($al['category'] === $c)>@startMarker('output', "scontent-1122l3116l11o1-{$al['key']}-{$loop->index}"){{ $c }}@endMarker('output', "scontent-1122l3116l11o1-{$al['key']}-{$loop->index}")</option>
@endforeach
@endMarker('reactive', "scontent-1122l3116l1-{$al['key']}")
                            </select>
                            <select @class([$__VIEW_ID__ . "-scontent-1122l3117-{$al['key']}", 'y360-select']) @attr(['name' => 'visibility', 'aria-label' => 'Quyền xem album '.($al['name'])])>
                                <option @class([$__VIEW_ID__ . "-scontent-1122l31171-{$al['key']}"]) @attr(['value' => 'public']) @selected($al['visibility'] === 'public')>@startMarker('output', "scontent-1122l31171o1-{$al['key']}"){{ trans('y360.blog.visibility_public') }}@endMarker('output', "scontent-1122l31171o1-{$al['key']}")</option>
                                <option @class([$__VIEW_ID__ . "-scontent-1122l31172-{$al['key']}"]) @attr(['value' => 'friends']) @selected($al['visibility'] === 'friends')>@startMarker('output', "scontent-1122l31172o1-{$al['key']}"){{ trans('y360.blog.visibility_friends') }}@endMarker('output', "scontent-1122l31172o1-{$al['key']}")</option>
                                <option @class([$__VIEW_ID__ . "-scontent-1122l31173-{$al['key']}"]) @attr(['value' => 'family']) @selected($al['visibility'] === 'family')>@startMarker('output', "scontent-1122l31173o1-{$al['key']}"){{ trans('y360.blog.visibility_family') }}@endMarker('output', "scontent-1122l31173o1-{$al['key']}")</option>
                                <option @class([$__VIEW_ID__ . "-scontent-1122l31174-{$al['key']}"]) @attr(['value' => 'close']) @selected($al['visibility'] === 'close')>@startMarker('output', "scontent-1122l31174o1-{$al['key']}"){{ trans('y360.blog.visibility_close') }}@endMarker('output', "scontent-1122l31174o1-{$al['key']}")</option>
                                <option @class([$__VIEW_ID__ . "-scontent-1122l31175-{$al['key']}"]) @attr(['value' => 'private']) @selected($al['visibility'] === 'private')>@startMarker('output', "scontent-1122l31175o1-{$al['key']}"){{ trans('y360.blog.visibility_private') }}@endMarker('output', "scontent-1122l31175o1-{$al['key']}")</option>
                            </select>
                            <span @class([$__VIEW_ID__ . "-scontent-1122l3118-{$al['key']}"])>@startMarker('output', "scontent-1122l3118o1-{$al['key']}"){{ $al['photo_count'] }}@endMarker('output', "scontent-1122l3118o1-{$al['key']}") ảnh</span>
                            <button @class([$__VIEW_ID__ . "-scontent-1122l3119-{$al['key']}", 'y360-btn', 'y360-btn-secondary']) @attr(['type' => 'submit'])>Lưu</button>
                        </form>
                        @startMarker('reactive', "scontent-1122l31r1-{$al['key']}", ['stateKey' => [], 'type' => 'if'])
                        @if($al['photo_count'] === 0)
<form @class([$__VIEW_ID__ . "-scontent-1122l31r1k11-{$al['key']}"]) @attr(['method' => 'post', 'action' => '/cai-dat-blog/quan-ly-album'])>
                            <input @class([$__VIEW_ID__ . "-scontent-1122l31r1k111-{$al['key']}"]) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                            <input @class([$__VIEW_ID__ . "-scontent-1122l31r1k112-{$al['key']}"]) @attr(['type' => 'hidden', 'name' => '_method', 'value' => 'DELETE'])>
                            <input @class([$__VIEW_ID__ . "-scontent-1122l31r1k113-{$al['key']}"]) @attr(['type' => 'hidden', 'name' => 'album', 'value' => $al['name']])>
                            <button @class([$__VIEW_ID__ . "-scontent-1122l31r1k114-{$al['key']}", 'y360-mini-btn']) @attr(['type' => 'submit'])>Xóa album trống</button>
                        </form>
@endif
@endMarker('reactive', "scontent-1122l31r1-{$al['key']}")
                    </div>
@endforeach
@endMarker('reactive', 'scontent-1122l3')
                </div>
            </section>
        </div>
        </div>
    @endblock
