@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($pageTheme =  'classic', $authUser =  [], $csrfToken =  '', $flashNotice =  '', $formErrors =  [], $isEdit =  false, $actionUrl =  '/blog', $postData =  [], $moods =  [])
@await
@extends($__layout__ . "y360", [ $pageTheme, $authUser, $csrfToken, $flashNotice ])
    @section('html:lang', 'vi')
    @section('meta:title', $isEdit ? trans('y360.blog.edit_title') : trans('y360.blog.write_title'))
    @block('content')
        <section @class([$__VIEW_ID__ . '-scontent-1', 'y360-box'])>
            <div @class([$__VIEW_ID__ . '-scontent-11', 'y360-box-head'])>
                <span @class([$__VIEW_ID__ . '-scontent-111'])>@startMarker('output', 'scontent-111o1'){{ $isEdit ? trans('y360.blog.edit_title') : trans('y360.blog.write_title') }}@endMarker('output', 'scontent-111o1')</span>
            </div>
            <div @class([$__VIEW_ID__ . '-scontent-12', 'y360-box-body'])>
                @startMarker('reactive', 'scontent-12r1', ['stateKey' => ['formErrors'], 'type' => 'if'])
                @if(count($formErrors) > 0)
<div @class([$__VIEW_ID__ . '-scontent-12r1k11', 'y360-alert', 'y360-alert-error']) @attr(['role' => 'alert'])>
                    @startMarker('reactive', 'scontent-12r1k11l1', ['stateKey' => ['formErrors'], 'type' => 'foreach'])
                    @foreach($formErrors as $err)
<div @class([$__VIEW_ID__ . "-scontent-12r1k11l11-{$loop->index}"])>@startMarker('output', "scontent-12r1k11l11o1-{$loop->index}"){{ $err }}@endMarker('output', "scontent-12r1k11l11o1-{$loop->index}")</div>
@endforeach
@endMarker('reactive', 'scontent-12r1k11l1')
                </div>
@endif
@endMarker('reactive', 'scontent-12r1')

                <form @class([$__VIEW_ID__ . '-scontent-121']) @attr(['method' => 'post', 'action' => $actionUrl])>
                    <input @class([$__VIEW_ID__ . '-scontent-1211']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $csrfToken])>
                    @startMarker('reactive', 'scontent-121r1', ['stateKey' => ['isEdit'], 'type' => 'if'])
                    @if($isEdit)
<input @class([$__VIEW_ID__ . '-scontent-121r1k11']) @attr(['type' => 'hidden', 'name' => '_method', 'value' => 'PUT'])>
@endif
@endMarker('reactive', 'scontent-121r1')
                    <input @class([$__VIEW_ID__ . '-scontent-1212']) @attr(['id' => 'y360-content-input', 'type' => 'hidden', 'name' => 'content_html', 'value' => $postData['content_html']])>

                    <div @class([$__VIEW_ID__ . '-scontent-1213', 'y360-field'])>
                        <label @class([$__VIEW_ID__ . '-scontent-12131']) @attr(['for' => 'post-title'])>{{ trans('y360.blog.title_label') }}</label>
                        <input @class([$__VIEW_ID__ . '-scontent-12132', 'y360-input']) @attr(['id' => 'post-title', 'name' => 'title', 'type' => 'text', 'value' => $postData['title'], 'required' => true, 'maxlength' => '200'])>
                    </div>

                    <div @class([$__VIEW_ID__ . '-scontent-1214', 'y360-field'])>
                        <label @class([$__VIEW_ID__ . '-scontent-12141'])>{{ trans('y360.blog.content_label') }}</label>
                        <div @class([$__VIEW_ID__ . '-scontent-12142', 'y360-editor-toolbar'])>
                            <button @class([$__VIEW_ID__ . '-scontent-121421']) @attr(['type' => 'button'])><strong @class([$__VIEW_ID__ . '-scontent-1214211'])>B</strong></button>
                            <button @class([$__VIEW_ID__ . '-scontent-121422']) @attr(['type' => 'button'])><em @class([$__VIEW_ID__ . '-scontent-1214221'])>I</em></button>
                            <button @class([$__VIEW_ID__ . '-scontent-121423']) @attr(['type' => 'button'])><u @class([$__VIEW_ID__ . '-scontent-1214231'])>U</u></button>
                            <button @class([$__VIEW_ID__ . '-scontent-121424']) @attr(['type' => 'button'])><s @class([$__VIEW_ID__ . '-scontent-1214241'])>S</s></button>
                            <button @class([$__VIEW_ID__ . '-scontent-121425']) @attr(['type' => 'button'])>H2</button>
                            <button @class([$__VIEW_ID__ . '-scontent-121426']) @attr(['type' => 'button'])>Trích dẫn</button>
                            <button @class([$__VIEW_ID__ . '-scontent-121427']) @attr(['type' => 'button'])>Danh sách</button>
                            <button @class([$__VIEW_ID__ . '-scontent-121428']) @attr(['type' => 'button'])>Liên kết</button>
                            <button @class([$__VIEW_ID__ . '-scontent-121429']) @attr(['type' => 'button'])>Chèn ảnh</button>
                            <label @class([$__VIEW_ID__ . '-scontent-12142e10_']) @attr(['style' => 'display:inline-flex;align-items:center;gap:4px;margin:0;font-weight:400;'])>
                                Màu: <input @class([$__VIEW_ID__ . '-scontent-12142e10_1']) @attr(['type' => 'color', 'value' => '#5b21b6'])>
                            </label>
                        </div>
                        <div @class([$__VIEW_ID__ . '-scontent-12143', 'y360-editor-area']) @attr(['id' => 'y360-editor-area', 'contenteditable' => 'true'])>@startMarker('output', 'scontent-12143o1'){!! $postData['content_html'] !!}@endMarker('output', 'scontent-12143o1')</div>
                    </div>

                    <div @class([$__VIEW_ID__ . '-scontent-1215']) @attr(['style' => 'display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px;'])>
                        <div @class([$__VIEW_ID__ . '-scontent-12151', 'y360-field'])>
                            <label @class([$__VIEW_ID__ . '-scontent-121511']) @attr(['for' => 'post-visibility'])>{{ trans('y360.blog.visibility_label') }}</label>
                            <select @class([$__VIEW_ID__ . '-scontent-121512', 'y360-select']) @attr(['id' => 'post-visibility', 'name' => 'visibility'])>
                                <option @class([$__VIEW_ID__ . '-scontent-1215121']) @attr(['value' => 'public']) @selected($postData['visibility'] === 'public')>{{ trans('y360.blog.visibility_public') }}</option>
                                <option @class([$__VIEW_ID__ . '-scontent-1215122']) @attr(['value' => 'friends']) @selected($postData['visibility'] === 'friends')>{{ trans('y360.blog.visibility_friends') }}</option>
                                <option @class([$__VIEW_ID__ . '-scontent-1215123']) @attr(['value' => 'private']) @selected($postData['visibility'] === 'private')>{{ trans('y360.blog.visibility_private') }}</option>
                            </select>
                        </div>
                        <div @class([$__VIEW_ID__ . '-scontent-12152', 'y360-field'])>
                            <label @class([$__VIEW_ID__ . '-scontent-121521']) @attr(['for' => 'post-mood'])>{{ trans('y360.blog.mood_label') }}</label>
                            <select @class([$__VIEW_ID__ . '-scontent-121522', 'y360-select']) @attr(['id' => 'post-mood', 'name' => 'mood'])>
                                <option @class([$__VIEW_ID__ . '-scontent-1215221']) @attr(['value' => '']) @selected($postData['mood'] === '')>-- Không chọn --</option>
                                @startMarker('reactive', 'scontent-121522l1', ['stateKey' => ['moods'], 'type' => 'foreach'])
                                @foreach($moods as $m)
<option @class([$__VIEW_ID__ . "-scontent-121522l11-{$m['key']}"]) @attr(['value' => $m['key']]) @selected($postData['mood'] === $m['key'])>@startMarker('output', "scontent-121522l11o1-{$m['key']}"){{ $m['label'] }}@endMarker('output', "scontent-121522l11o1-{$m['key']}")</option>
@endforeach
@endMarker('reactive', 'scontent-121522l1')
                            </select>
                        </div>
                        <div @class([$__VIEW_ID__ . '-scontent-12153', 'y360-field'])>
                            <label @class([$__VIEW_ID__ . '-scontent-121531']) @attr(['for' => 'post-tags'])>{{ trans('y360.blog.tags_label') }}</label>
                            <input @class([$__VIEW_ID__ . '-scontent-121532', 'y360-input']) @attr(['id' => 'post-tags', 'name' => 'tags', 'type' => 'text', 'value' => $postData['tags'], 'placeholder' => 'nhat-ky, saigon, am-nhac'])>
                        </div>
                    </div>

                    <div @class([$__VIEW_ID__ . '-scontent-1216', 'y360-field']) @attr(['style' => 'display:flex;align-items:center;gap:8px;'])>
                        <input @class([$__VIEW_ID__ . '-scontent-12161']) @attr(['id' => 'post-allow-comments', 'type' => 'checkbox', 'name' => 'allow_comments', 'value' => '1']) @checked($postData['allow_comments'])>
                        <label @class([$__VIEW_ID__ . '-scontent-12162']) @attr(['for' => 'post-allow-comments', 'style' => 'margin:0;font-weight:400;'])>{{ trans('y360.blog.allow_comments') }}</label>
                    </div>

                    <button @class([$__VIEW_ID__ . '-scontent-1217', 'y360-btn']) @attr(['type' => 'submit'])>@startMarker('output', 'scontent-1217o1'){{ $isEdit ? trans('y360.blog.update') : trans('y360.blog.publish') }}@endMarker('output', 'scontent-1217o1')</button>
                </form>
            </div>
        </section>
    @endblock
