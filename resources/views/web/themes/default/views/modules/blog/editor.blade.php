@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($pageTheme =  'classic', $authUser =  [], $csrfToken =  '', $flashNotice =  '', $formErrors =  [], $isEdit =  false, $actionUrl =  '/blog', $folders =  [], $postData =  [], $moods =  [], $quoteSource =  [])
@await
@extends($__layout__ . "y360", [ 'pageTheme'=> $pageTheme, 'authUser'=> $authUser, 'csrfToken'=> $csrfToken, 'flashNotice'=> $flashNotice ])
    @section('html:lang', 'vi')
    @section('meta:title', trans($isEdit ? 'y360.blog.edit_title' : 'y360.blog.write_title') . ' — ' . $__site['general']['website_name'])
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
                    @startMarker('reactive', 'scontent-121r2', ['stateKey' => ['quoteSource'], 'type' => 'if'])
                    @if(count($quoteSource) > 0)
<p @class([$__VIEW_ID__ . '-scontent-121r2k11', 'y360-quote-source'])>❝ Đang trích bài “@startMarker('output', 'scontent-121r2k11o1'){{ $quoteSource['title'] }}@endMarker('output', 'scontent-121r2k11o1')” của @startMarker('output', 'scontent-121r2k11o2'){{ $quoteSource['author'] }}@endMarker('output', 'scontent-121r2k11o2'). Viết thêm cảm nghĩ của bạn bên dưới.</p>
@endif
@endMarker('reactive', 'scontent-121r2')
                    @startMarker('reactive', 'scontent-121r3', ['stateKey' => ['quoteSource'], 'type' => 'if'])
                    @if(count($quoteSource) > 0)
<input @class([$__VIEW_ID__ . '-scontent-121r3k11']) @attr(['type' => 'hidden', 'name' => 'quoted_post_id', 'value' => $quoteSource['id']])>
@endif
@endMarker('reactive', 'scontent-121r3')
                    <p @class([$__VIEW_ID__ . '-scontent-1213', 'y360-hint'])>Chèn video: dán link YouTube vào một đoạn văn riêng.</p>
                    <input @class([$__VIEW_ID__ . '-scontent-1214']) @attr(['id' => 'y360-blocks-input', 'type' => 'hidden', 'name' => 'content_blocks', 'value' => $postData['content_blocks_json']])>
                    <input @class([$__VIEW_ID__ . '-scontent-1215']) @attr(['id' => 'y360-editor-mode-input', 'type' => 'hidden', 'name' => 'editor_mode', 'value' => 'blocks'])>

                    <div @class([$__VIEW_ID__ . '-scontent-1216', 'y360-field'])>
                        <label @class([$__VIEW_ID__ . '-scontent-12161']) @attr(['for' => 'post-title'])>{{ trans('y360.blog.title_label') }}</label>
                        <input @class([$__VIEW_ID__ . '-scontent-12162', 'y360-input']) @attr(['id' => 'post-title', 'name' => 'title', 'type' => 'text', 'value' => $postData['title'], 'required' => true, 'maxlength' => '200'])>
                    </div>

                    <div @class([$__VIEW_ID__ . '-scontent-1217', 'y360-field']) @attr(['id' => 'y360-block-editor-root'])>
                        <div @class([$__VIEW_ID__ . '-scontent-12171']) @attr(['style' => 'display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;flex-wrap:wrap;gap:8px;'])>
                            <label @class([$__VIEW_ID__ . '-scontent-121711']) @attr(['style' => 'margin:0;'])>{{ trans('y360.blog.content_label') }}</label>
                            <div @class([$__VIEW_ID__ . '-scontent-121712']) @attr(['style' => 'display:flex;flex-wrap:wrap;gap:6px;'])>
                                <button @class([$__VIEW_ID__ . '-scontent-1217121', 'y360-tab-link', 'is-active']) @attr(['type' => 'button', 'id' => 'y360-mode-blocks-btn'])>Soạn theo Khối (JSON AST)</button>
                                <button @class([$__VIEW_ID__ . '-scontent-1217122', 'y360-tab-link']) @attr(['type' => 'button', 'id' => 'y360-mode-html-btn'])>Trình HTML nâng cao</button>
                            </div>
                        </div>

                        <div @class([$__VIEW_ID__ . '-scontent-12172']) @attr(['id' => 'y360-blocks-mode-pane'])>
                            <div @class([$__VIEW_ID__ . '-scontent-121721', 'y360-editor-toolbar'])>
                                <button @class([$__VIEW_ID__ . '-scontent-1217211']) @attr(['type' => 'button', 'data-add-block' => 'paragraph'])>+ Đoạn văn</button>
                                <button @class([$__VIEW_ID__ . '-scontent-1217212']) @attr(['type' => 'button', 'data-add-block' => 'heading'])>+ Tiêu đề mục</button>
                                <button @class([$__VIEW_ID__ . '-scontent-1217213']) @attr(['type' => 'button', 'data-add-block' => 'quote'])>+ Trích dẫn</button>
                                <button @class([$__VIEW_ID__ . '-scontent-1217214']) @attr(['type' => 'button', 'data-add-block' => 'list'])>+ Danh sách</button>
                                <button @class([$__VIEW_ID__ . '-scontent-1217215']) @attr(['type' => 'button', 'data-add-block' => 'image'])>+ URL Ảnh</button>
                                <label @class([$__VIEW_ID__ . '-scontent-1217216', 'y360-mini-btn']) @attr(['style' => 'display:inline-flex;align-items:center;gap:4px;margin:0;cursor:pointer;'])>
                                    📷 Tải ảnh lên
                                    <input @class([$__VIEW_ID__ . '-scontent-12172161']) @attr(['id' => 'y360-block-image-upload', 'type' => 'file', 'accept' => 'image/*', 'style' => 'display:none;'])>
                                </label>
                                <button @class([$__VIEW_ID__ . '-scontent-1217217']) @attr(['type' => 'button', 'data-add-block' => 'divider'])>— Ngăn cách</button>
                            </div>
                            <div @class([$__VIEW_ID__ . '-scontent-121722', 'y360-block-list']) @attr(['id' => 'y360-block-list'])></div>
                        </div>

                        <div @class([$__VIEW_ID__ . '-scontent-12173']) @attr(['id' => 'y360-html-mode-pane', 'style' => 'display:none;'])>
                            <div @class([$__VIEW_ID__ . '-scontent-121731', 'y360-editor-toolbar'])>
                                <button @class([$__VIEW_ID__ . '-scontent-1217311']) @attr(['type' => 'button'])><strong @class([$__VIEW_ID__ . '-scontent-12173111'])>B</strong></button>
                                <button @class([$__VIEW_ID__ . '-scontent-1217312']) @attr(['type' => 'button'])><em @class([$__VIEW_ID__ . '-scontent-12173121'])>I</em></button>
                                <button @class([$__VIEW_ID__ . '-scontent-1217313']) @attr(['type' => 'button'])><u @class([$__VIEW_ID__ . '-scontent-12173131'])>U</u></button>
                                <button @class([$__VIEW_ID__ . '-scontent-1217314']) @attr(['type' => 'button'])><s @class([$__VIEW_ID__ . '-scontent-12173141'])>S</s></button>
                                <button @class([$__VIEW_ID__ . '-scontent-1217315']) @attr(['type' => 'button'])>H2</button>
                                <button @class([$__VIEW_ID__ . '-scontent-1217316']) @attr(['type' => 'button'])>Trích dẫn</button>
                                <button @class([$__VIEW_ID__ . '-scontent-1217317']) @attr(['type' => 'button'])>Danh sách</button>
                                <button @class([$__VIEW_ID__ . '-scontent-1217318']) @attr(['type' => 'button'])>Liên kết</button>
                                <button @class([$__VIEW_ID__ . '-scontent-1217319']) @attr(['type' => 'button'])>Chèn ảnh</button>
                                <label @class([$__VIEW_ID__ . '-scontent-121731e10_']) @attr(['style' => 'display:inline-flex;align-items:center;gap:4px;margin:0;font-weight:400;'])>
                                    Màu: <input @class([$__VIEW_ID__ . '-scontent-121731e10_1']) @attr(['type' => 'color', 'value' => '#5b21b6'])>
                                </label>
                            </div>
                            <div @class([$__VIEW_ID__ . '-scontent-121732', 'y360-editor-area']) @attr(['id' => 'y360-editor-area', 'contenteditable' => 'true'])></div>
                        </div>
                    </div>

                    <div @class([$__VIEW_ID__ . '-scontent-1218', 'y360-form-grid-2']) @attr(['style' => 'grid-template-columns:repeat(auto-fit,minmax(170px,1fr));'])>
                        <div @class([$__VIEW_ID__ . '-scontent-12181', 'y360-field'])>
                            <label @class([$__VIEW_ID__ . '-scontent-121811']) @attr(['for' => 'post-folder'])>{{ trans('y360.portal.folder_label') }}</label>
                            <select @class([$__VIEW_ID__ . '-scontent-121812', 'y360-select']) @attr(['id' => 'post-folder', 'name' => 'folder_id'])>
                                <option @class([$__VIEW_ID__ . '-scontent-1218121']) @attr(['value' => ''])>{{ trans('y360.portal.no_folder') }}</option>
                                @startMarker('reactive', 'scontent-121812l1', ['stateKey' => ['folders'], 'type' => 'foreach'])
                                @foreach($folders as $f)
<option @class([$__VIEW_ID__ . "-scontent-121812l11-{$f['id']}"]) @attr(['value' => $f['id']]) @selected($postData['folder_id'] === $f['id'])>@startMarker('output', "scontent-121812l11o1-{$f['id']}"){{ $f['name'] }}@endMarker('output', "scontent-121812l11o1-{$f['id']}")</option>
@endforeach
@endMarker('reactive', 'scontent-121812l1')
                            </select>
                        </div>
                        <div @class([$__VIEW_ID__ . '-scontent-12182', 'y360-field'])>
                            <label @class([$__VIEW_ID__ . '-scontent-121821']) @attr(['for' => 'post-visibility'])>{{ trans('y360.blog.visibility_label') }}</label>
                            <select @class([$__VIEW_ID__ . '-scontent-121822', 'y360-select']) @attr(['id' => 'post-visibility', 'name' => 'visibility'])>
                                <option @class([$__VIEW_ID__ . '-scontent-1218221']) @attr(['value' => 'public']) @selected($postData['visibility'] === 'public')>{{ trans('y360.blog.visibility_public') }}</option>
                                <option @class([$__VIEW_ID__ . '-scontent-1218222']) @attr(['value' => 'friends']) @selected($postData['visibility'] === 'friends')>{{ trans('y360.blog.visibility_friends') }}</option>
                                <option @class([$__VIEW_ID__ . '-scontent-1218223']) @attr(['value' => 'family']) @selected($postData['visibility'] === 'family')>{{ trans('y360.blog.visibility_family') }}</option>
                                <option @class([$__VIEW_ID__ . '-scontent-1218224']) @attr(['value' => 'close']) @selected($postData['visibility'] === 'close')>{{ trans('y360.blog.visibility_close') }}</option>
                                <option @class([$__VIEW_ID__ . '-scontent-1218225']) @attr(['value' => 'private']) @selected($postData['visibility'] === 'private')>{{ trans('y360.blog.visibility_private') }}</option>
                            </select>
                        </div>
                        <div @class([$__VIEW_ID__ . '-scontent-12183', 'y360-field'])>
                            <label @class([$__VIEW_ID__ . '-scontent-121831']) @attr(['for' => 'post-mood'])>{{ trans('y360.blog.mood_label') }}</label>
                            <select @class([$__VIEW_ID__ . '-scontent-121832', 'y360-select']) @attr(['id' => 'post-mood', 'name' => 'mood'])>
                                <option @class([$__VIEW_ID__ . '-scontent-1218321']) @attr(['value' => '']) @selected($postData['mood'] === '')>-- Không chọn --</option>
                                @startMarker('reactive', 'scontent-121832l1', ['stateKey' => ['moods'], 'type' => 'foreach'])
                                @foreach($moods as $m)
<option @class([$__VIEW_ID__ . "-scontent-121832l11-{$m['key']}"]) @attr(['value' => $m['key']]) @selected($postData['mood'] === $m['key'])>@startMarker('output', "scontent-121832l11o1-{$m['key']}"){{ $m['label'] }}@endMarker('output', "scontent-121832l11o1-{$m['key']}")</option>
@endforeach
@endMarker('reactive', 'scontent-121832l1')
                            </select>
                        </div>
                        <div @class([$__VIEW_ID__ . '-scontent-12184', 'y360-field'])>
                            <label @class([$__VIEW_ID__ . '-scontent-121841']) @attr(['for' => 'post-published'])>Hẹn giờ đăng (để trống: đăng ngay)</label>
                            <input @class([$__VIEW_ID__ . '-scontent-121842', 'y360-input']) @attr(['id' => 'post-published', 'name' => 'published_at', 'type' => 'datetime-local', 'value' => $postData['published_at']])>
                        </div>
                        <div @class([$__VIEW_ID__ . '-scontent-12185', 'y360-field'])>
                            <label @class([$__VIEW_ID__ . '-scontent-121851']) @attr(['for' => 'post-tags'])>{{ trans('y360.blog.tags_label') }}</label>
                            <input @class([$__VIEW_ID__ . '-scontent-121852', 'y360-input']) @attr(['id' => 'post-tags', 'name' => 'tags', 'type' => 'text', 'value' => $postData['tags'], 'placeholder' => 'nhat-ky, saigon, am-nhac'])>
                        </div>
                    </div>

                    <div @class([$__VIEW_ID__ . '-scontent-1219', 'y360-field']) @attr(['style' => 'display:flex;gap:18px;flex-wrap:wrap;align-items:center;'])>
                        <label @class([$__VIEW_ID__ . '-scontent-12191']) @attr(['style' => 'display:inline-flex;align-items:center;gap:6px;margin:0;font-weight:400;'])>
                            <input @class([$__VIEW_ID__ . '-scontent-121911']) @attr(['id' => 'post-allow-comments', 'type' => 'checkbox', 'name' => 'allow_comments', 'value' => '1']) @checked($postData['allow_comments'])>
                            <span @class([$__VIEW_ID__ . '-scontent-121912'])>{{ trans('y360.blog.allow_comments') }}</span>
                        </label>
                        <label @class([$__VIEW_ID__ . '-scontent-12192']) @attr(['style' => 'display:inline-flex;align-items:center;gap:6px;margin:0;font-weight:600;'])>
                            <input @class([$__VIEW_ID__ . '-scontent-121921']) @attr(['id' => 'post-highlighted', 'type' => 'checkbox', 'name' => 'is_highlighted', 'value' => '1']) @checked($postData['is_highlighted'])>
                            <span @class([$__VIEW_ID__ . '-scontent-121922'])>★ {{ trans('y360.portal.highlight_checkbox') }}</span>
                        </label>
                    </div>

                    <button @class([$__VIEW_ID__ . '-scontent-121e10_', 'y360-btn']) @attr(['type' => 'submit'])>@startMarker('output', 'scontent-121e10_o1'){{ $isEdit ? trans('y360.blog.update') : trans('y360.blog.publish') }}@endMarker('output', 'scontent-121e10_o1')</button>
                </form>
            </div>
        </section>
    @endblock
