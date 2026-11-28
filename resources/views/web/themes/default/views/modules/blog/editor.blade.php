@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($pageTheme =  'classic', $authUser =  [], $csrfToken =  '', $flashNotice =  '', $formErrors =  [], $isEdit =  false, $actionUrl =  '/blog', $folders =  [], $postData =  [], $moods =  [])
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
                    <input @class([$__VIEW_ID__ . '-scontent-1213']) @attr(['id' => 'y360-blocks-input', 'type' => 'hidden', 'name' => 'content_blocks', 'value' => $postData['content_blocks_json']])>
                    <input @class([$__VIEW_ID__ . '-scontent-1214']) @attr(['id' => 'y360-editor-mode-input', 'type' => 'hidden', 'name' => 'editor_mode', 'value' => 'blocks'])>

                    <div @class([$__VIEW_ID__ . '-scontent-1215', 'y360-field'])>
                        <label @class([$__VIEW_ID__ . '-scontent-12151']) @attr(['for' => 'post-title'])>{{ trans('y360.blog.title_label') }}</label>
                        <input @class([$__VIEW_ID__ . '-scontent-12152', 'y360-input']) @attr(['id' => 'post-title', 'name' => 'title', 'type' => 'text', 'value' => $postData['title'], 'required' => true, 'maxlength' => '200'])>
                    </div>

                    <div @class([$__VIEW_ID__ . '-scontent-1216', 'y360-field']) @attr(['id' => 'y360-block-editor-root'])>
                        <div @class([$__VIEW_ID__ . '-scontent-12161']) @attr(['style' => 'display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;flex-wrap:wrap;gap:8px;'])>
                            <label @class([$__VIEW_ID__ . '-scontent-121611']) @attr(['style' => 'margin:0;'])>{{ trans('y360.blog.content_label') }}</label>
                            <div @class([$__VIEW_ID__ . '-scontent-121612']) @attr(['style' => 'display:flex;gap:6px;'])>
                                <button @class([$__VIEW_ID__ . '-scontent-1216121', 'y360-tab-link', 'is-active']) @attr(['type' => 'button', 'id' => 'y360-mode-blocks-btn'])>Soạn theo Khối (JSON AST)</button>
                                <button @class([$__VIEW_ID__ . '-scontent-1216122', 'y360-tab-link']) @attr(['type' => 'button', 'id' => 'y360-mode-html-btn'])>Trình HTML nâng cao</button>
                            </div>
                        </div>

                        <div @class([$__VIEW_ID__ . '-scontent-12162']) @attr(['id' => 'y360-blocks-mode-pane'])>
                            <div @class([$__VIEW_ID__ . '-scontent-121621', 'y360-editor-toolbar'])>
                                <button @class([$__VIEW_ID__ . '-scontent-1216211']) @attr(['type' => 'button', 'data-add-block' => 'paragraph'])>+ Đoạn văn</button>
                                <button @class([$__VIEW_ID__ . '-scontent-1216212']) @attr(['type' => 'button', 'data-add-block' => 'heading'])>+ Tiêu đề mục</button>
                                <button @class([$__VIEW_ID__ . '-scontent-1216213']) @attr(['type' => 'button', 'data-add-block' => 'quote'])>+ Trích dẫn</button>
                                <button @class([$__VIEW_ID__ . '-scontent-1216214']) @attr(['type' => 'button', 'data-add-block' => 'list'])>+ Danh sách</button>
                                <button @class([$__VIEW_ID__ . '-scontent-1216215']) @attr(['type' => 'button', 'data-add-block' => 'image'])>+ URL Ảnh</button>
                                <label @class([$__VIEW_ID__ . '-scontent-1216216', 'y360-mini-btn']) @attr(['style' => 'display:inline-flex;align-items:center;gap:4px;margin:0;cursor:pointer;'])>
                                    📷 Tải ảnh lên
                                    <input @class([$__VIEW_ID__ . '-scontent-12162161']) @attr(['id' => 'y360-block-image-upload', 'type' => 'file', 'accept' => 'image/*', 'style' => 'display:none;'])>
                                </label>
                                <button @class([$__VIEW_ID__ . '-scontent-1216217']) @attr(['type' => 'button', 'data-add-block' => 'divider'])>— Ngăn cách</button>
                            </div>
                            <div @class([$__VIEW_ID__ . '-scontent-121622', 'y360-block-list']) @attr(['id' => 'y360-block-list'])></div>
                        </div>

                        <div @class([$__VIEW_ID__ . '-scontent-12163']) @attr(['id' => 'y360-html-mode-pane', 'style' => 'display:none;'])>
                            <div @class([$__VIEW_ID__ . '-scontent-121631', 'y360-editor-toolbar'])>
                                <button @class([$__VIEW_ID__ . '-scontent-1216311']) @attr(['type' => 'button'])><strong @class([$__VIEW_ID__ . '-scontent-12163111'])>B</strong></button>
                                <button @class([$__VIEW_ID__ . '-scontent-1216312']) @attr(['type' => 'button'])><em @class([$__VIEW_ID__ . '-scontent-12163121'])>I</em></button>
                                <button @class([$__VIEW_ID__ . '-scontent-1216313']) @attr(['type' => 'button'])><u @class([$__VIEW_ID__ . '-scontent-12163131'])>U</u></button>
                                <button @class([$__VIEW_ID__ . '-scontent-1216314']) @attr(['type' => 'button'])><s @class([$__VIEW_ID__ . '-scontent-12163141'])>S</s></button>
                                <button @class([$__VIEW_ID__ . '-scontent-1216315']) @attr(['type' => 'button'])>H2</button>
                                <button @class([$__VIEW_ID__ . '-scontent-1216316']) @attr(['type' => 'button'])>Trích dẫn</button>
                                <button @class([$__VIEW_ID__ . '-scontent-1216317']) @attr(['type' => 'button'])>Danh sách</button>
                                <button @class([$__VIEW_ID__ . '-scontent-1216318']) @attr(['type' => 'button'])>Liên kết</button>
                                <button @class([$__VIEW_ID__ . '-scontent-1216319']) @attr(['type' => 'button'])>Chèn ảnh</button>
                                <label @class([$__VIEW_ID__ . '-scontent-121631e10_']) @attr(['style' => 'display:inline-flex;align-items:center;gap:4px;margin:0;font-weight:400;'])>
                                    Màu: <input @class([$__VIEW_ID__ . '-scontent-121631e10_1']) @attr(['type' => 'color', 'value' => '#5b21b6'])>
                                </label>
                            </div>
                            <div @class([$__VIEW_ID__ . '-scontent-121632', 'y360-editor-area']) @attr(['id' => 'y360-editor-area', 'contenteditable' => 'true'])></div>
                        </div>
                    </div>

                    <div @class([$__VIEW_ID__ . '-scontent-1217', 'y360-form-grid-2']) @attr(['style' => 'grid-template-columns:repeat(auto-fit,minmax(170px,1fr));'])>
                        <div @class([$__VIEW_ID__ . '-scontent-12171', 'y360-field'])>
                            <label @class([$__VIEW_ID__ . '-scontent-121711']) @attr(['for' => 'post-folder'])>{{ trans('y360.portal.folder_label') }}</label>
                            <select @class([$__VIEW_ID__ . '-scontent-121712', 'y360-select']) @attr(['id' => 'post-folder', 'name' => 'folder_id'])>
                                <option @class([$__VIEW_ID__ . '-scontent-1217121']) @attr(['value' => ''])>{{ trans('y360.portal.no_folder') }}</option>
                                @startMarker('reactive', 'scontent-121712l1', ['stateKey' => ['folders'], 'type' => 'foreach'])
                                @foreach($folders as $f)
<option @class([$__VIEW_ID__ . "-scontent-121712l11-{$f['id']}"]) @attr(['value' => $f['id']]) @selected($postData['folder_id'] === $f['id'])>@startMarker('output', "scontent-121712l11o1-{$f['id']}"){{ $f['name'] }}@endMarker('output', "scontent-121712l11o1-{$f['id']}")</option>
@endforeach
@endMarker('reactive', 'scontent-121712l1')
                            </select>
                        </div>
                        <div @class([$__VIEW_ID__ . '-scontent-12172', 'y360-field'])>
                            <label @class([$__VIEW_ID__ . '-scontent-121721']) @attr(['for' => 'post-visibility'])>{{ trans('y360.blog.visibility_label') }}</label>
                            <select @class([$__VIEW_ID__ . '-scontent-121722', 'y360-select']) @attr(['id' => 'post-visibility', 'name' => 'visibility'])>
                                <option @class([$__VIEW_ID__ . '-scontent-1217221']) @attr(['value' => 'public']) @selected($postData['visibility'] === 'public')>{{ trans('y360.blog.visibility_public') }}</option>
                                <option @class([$__VIEW_ID__ . '-scontent-1217222']) @attr(['value' => 'friends']) @selected($postData['visibility'] === 'friends')>{{ trans('y360.blog.visibility_friends') }}</option>
                                <option @class([$__VIEW_ID__ . '-scontent-1217223']) @attr(['value' => 'private']) @selected($postData['visibility'] === 'private')>{{ trans('y360.blog.visibility_private') }}</option>
                            </select>
                        </div>
                        <div @class([$__VIEW_ID__ . '-scontent-12173', 'y360-field'])>
                            <label @class([$__VIEW_ID__ . '-scontent-121731']) @attr(['for' => 'post-mood'])>{{ trans('y360.blog.mood_label') }}</label>
                            <select @class([$__VIEW_ID__ . '-scontent-121732', 'y360-select']) @attr(['id' => 'post-mood', 'name' => 'mood'])>
                                <option @class([$__VIEW_ID__ . '-scontent-1217321']) @attr(['value' => '']) @selected($postData['mood'] === '')>-- Không chọn --</option>
                                @startMarker('reactive', 'scontent-121732l1', ['stateKey' => ['moods'], 'type' => 'foreach'])
                                @foreach($moods as $m)
<option @class([$__VIEW_ID__ . "-scontent-121732l11-{$m['key']}"]) @attr(['value' => $m['key']]) @selected($postData['mood'] === $m['key'])>@startMarker('output', "scontent-121732l11o1-{$m['key']}"){{ $m['label'] }}@endMarker('output', "scontent-121732l11o1-{$m['key']}")</option>
@endforeach
@endMarker('reactive', 'scontent-121732l1')
                            </select>
                        </div>
                        <div @class([$__VIEW_ID__ . '-scontent-12174', 'y360-field'])>
                            <label @class([$__VIEW_ID__ . '-scontent-121741']) @attr(['for' => 'post-tags'])>{{ trans('y360.blog.tags_label') }}</label>
                            <input @class([$__VIEW_ID__ . '-scontent-121742', 'y360-input']) @attr(['id' => 'post-tags', 'name' => 'tags', 'type' => 'text', 'value' => $postData['tags'], 'placeholder' => 'nhat-ky, saigon, am-nhac'])>
                        </div>
                    </div>

                    <div @class([$__VIEW_ID__ . '-scontent-1218', 'y360-field']) @attr(['style' => 'display:flex;gap:18px;flex-wrap:wrap;align-items:center;'])>
                        <label @class([$__VIEW_ID__ . '-scontent-12181']) @attr(['style' => 'display:inline-flex;align-items:center;gap:6px;margin:0;font-weight:400;'])>
                            <input @class([$__VIEW_ID__ . '-scontent-121811']) @attr(['id' => 'post-allow-comments', 'type' => 'checkbox', 'name' => 'allow_comments', 'value' => '1']) @checked($postData['allow_comments'])>
                            <span @class([$__VIEW_ID__ . '-scontent-121812'])>{{ trans('y360.blog.allow_comments') }}</span>
                        </label>
                        <label @class([$__VIEW_ID__ . '-scontent-12182']) @attr(['style' => 'display:inline-flex;align-items:center;gap:6px;margin:0;font-weight:600;'])>
                            <input @class([$__VIEW_ID__ . '-scontent-121821']) @attr(['id' => 'post-highlighted', 'type' => 'checkbox', 'name' => 'is_highlighted', 'value' => '1']) @checked($postData['is_highlighted'])>
                            <span @class([$__VIEW_ID__ . '-scontent-121822'])>★ {{ trans('y360.portal.highlight_checkbox') }}</span>
                        </label>
                    </div>

                    <button @class([$__VIEW_ID__ . '-scontent-1219', 'y360-btn']) @attr(['type' => 'submit'])>@startMarker('output', 'scontent-1219o1'){{ $isEdit ? trans('y360.blog.update') : trans('y360.blog.publish') }}@endMarker('output', 'scontent-1219o1')</button>
                </form>
            </div>
        </section>
    @endblock
