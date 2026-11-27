@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($editor =  [], $picker =  false, $imageOnly =  false, $onSelect =  null, $onClose =  null)
@useState($items, $editor['initial']['items'] ?? [])
@useState($selected, null)
@useState($title, '')
@useState($alt, '')
@useState($caption, '')
@useState($busy, false)
@useState($dirty, false)
@useState($canSave, false)
@useState($progress, '')
@useState($total, $editor['initial']['total'] ?? 0)
@useState($page, 1)
@useState($query, '')
@useState($kind, $imageOnly ? 'image' : 'all')
@useState($status, 'active')
@useState($dragging, false)
@wrapper
<section @class([$__VIEW_ID__ . '-e1', 'card', 'sa-admin-card', 'sa-admin-media']) @attr(['id' => 'media-library', 'role' => $picker ? 'dialog' : 'region', 'aria-modal' => $picker ? 'true' : 'false', 'aria-label' => text('admin.media.title'), 'tabindex' => '-1'])>
        @startMarker('reactive', 'e1r1', ['stateKey' => ['picker'], 'type' => 'if'])
        @if($picker)
            <div @class([$__VIEW_ID__ . '-e1r1k11', 'sa-admin-media-heading'])><h2 @class([$__VIEW_ID__ . '-e1r1k111', 'card-header', 'fs-15'])>{{ text('admin.media.choose') }}</h2><button @class([$__VIEW_ID__ . '-e1r1k112', 'btn', 'btn-light']) @attr(['type' => 'button']) @disabled($busy)>{{ text('admin.media.close') }}</button></div>
        @endif
        @endMarker('reactive', 'e1r1')
        <div @class([$__VIEW_ID__ . '-e11', 'sa-admin-media-toolbar'])>
            <span @class([$__VIEW_ID__ . '-e111', 'sa-admin-media-loading']) @attr(['role' => 'status', 'aria-live' => 'polite'])>@startMarker('output', 'e111o1'){{ $busy ? text('admin.media.loading') : '' }}@endMarker('output', 'e111o1') @startMarker('output', 'e111o2'){{ $busy ? $progress : '' }}@endMarker('output', 'e111o2')</span>
            <form @class([$__VIEW_ID__ . '-e112', 'sa-admin-media-search'])>
                <div @class([$__VIEW_ID__ . '-e1121', 'sa-admin-media-query'])>
                <input @class([$__VIEW_ID__ . '-e11211', 'form-control']) @attr(['type' => 'search', 'aria-label' => text('admin.resource.search'), 'placeholder' => text('admin.media.search'), 'maxlength' => '100', 'value' => $query]) @disabled($busy)>
                    <button @class([$__VIEW_ID__ . '-e11212', 'btn', 'btn-light', 'sa-admin-media-search-submit']) @attr(['type' => 'submit', 'title' => text('admin.resource.search'), 'aria-label' => text('admin.resource.search')]) @disabled($busy)><svg @class([$__VIEW_ID__ . '-e112121']) @attr(['viewBox' => '0 0 24 24', 'fill' => 'none', 'stroke' => 'currentColor', 'stroke-width' => '1.8', 'aria-hidden' => 'true'])><circle @class([$__VIEW_ID__ . '-e1121211']) @attr(['cx' => '10.5', 'cy' => '10.5', 'r' => '6.5']) /><path @class([$__VIEW_ID__ . '-e1121212']) @attr(['d' => 'm16 16 5 5']) /></svg></button>
                </div>
                @startMarker('reactive', 'e112r1', ['stateKey' => ['imageOnly'], 'type' => 'if'])
                @if(!$imageOnly)
                    <select @class([$__VIEW_ID__ . '-e112r1k11', 'form-select']) @attr(['aria-label' => text('admin.media.kind')]) @disabled($busy)>
                        @foreach(['all', 'image', 'video', 'audio', 'document'] as $value)
                            <option @class([$__VIEW_ID__ . "-e112r1k11l11-{$loop->index}"]) @attr(['value' => $value]) @selected($value === $kind)>@startMarker('output', "e112r1k11l11o1-{$loop->index}"){{ text(sprintf('admin.media.kinds.%s', $value)) }}@endMarker('output', "e112r1k11l11o1-{$loop->index}")</option>
                        @endforeach
                    </select>
                @endif
                @endMarker('reactive', 'e112r1')
                @startMarker('reactive', 'e112r2', ['stateKey' => ['picker'], 'type' => 'if'])
                @if(!$picker)
                    <select @class([$__VIEW_ID__ . '-e112r2k11', 'form-select']) @attr(['aria-label' => text('admin.media.status')]) @disabled($busy)>
                        <option @class([$__VIEW_ID__ . '-e112r2k111']) @attr(['value' => 'active']) @selected($status === 'active')>{{ text('admin.media.active') }}</option>
                        <option @class([$__VIEW_ID__ . '-e112r2k112']) @attr(['value' => 'trash']) @selected($status === 'trash')>{{ text('admin.media.trash') }}</option>
                    </select>
                @endif
                @endMarker('reactive', 'e112r2')
            </form>
        </div>
        <p @class([$__VIEW_ID__ . '-e12', 'sa-admin-media-public-hint'])>{{ text('admin.media.public_hint') }}</p>
        <div @class([$__VIEW_ID__ . '-e13', 'sa-admin-media-body', 'is-dragging'=> $dragging])>
            <div @class([$__VIEW_ID__ . '-e131', 'sa-admin-media-main'])>
                @startMarker('reactive', 'e131r1', ['stateKey' => ['editor'], 'type' => 'if'])
                @if($editor['permissions']['upload'])
                    <label @class([$__VIEW_ID__ . '-e131r1k11', 'sa-admin-dropzone', 'dropzone', 'is-dragging'=> $dragging])>
                        <input @class([$__VIEW_ID__ . '-e131r1k111', 'visually-hidden', 'sa-admin-visually-hidden']) @attr(['id' => 'media-upload', 'type' => 'file', 'multiple' => true, 'accept' => $imageOnly ? 'image/jpeg,image/png,image/gif,image/webp,image/x-icon,image/vnd.microsoft.icon' : $editor['accept']]) @disabled($busy || $dirty)>
                        <span @class([$__VIEW_ID__ . '-e131r1k112', 'dz-message', 'needsclick'])>
                            <i @class([$__VIEW_ID__ . '-e131r1k1121', 'ri-upload-cloud-2-fill', 'display-5', 'text-muted']) @attr(['aria-hidden' => 'true'])></i>
                            <span @class([$__VIEW_ID__ . '-e131r1k1122', 'sa-admin-dropzone-title'])>@startMarker('output', 'e131r1k1122o1'){{ $dragging ? text('admin.media.drop_active') : text('admin.media.drop_title') }}@endMarker('output', 'e131r1k1122o1')</span>
                            <small @class([$__VIEW_ID__ . '-e131r1k1123', 'text-muted'])>{{ text('admin.media.drop_hint') }}</small>
                        </span>
                    </label>
                @endif
                @endMarker('reactive', 'e131r1')
                <div @class([$__VIEW_ID__ . '-e1311', 'sa-admin-media-grid']) @attr(['aria-label' => text('admin.media.title'), 'aria-busy' => $busy ? 'true' : 'false'])>
                    @startMarker('reactive', 'e1311l1', ['stateKey' => ['items'], 'type' => 'foreach'])
                    @foreach($items as $item)
                        <button @class([$__VIEW_ID__ . "-e1311l11-{$item['id']}", 'btn', 'btn-light', 'sa-admin-media-tile', 'is-selected'=> $selected && $selected['id'] === $item['id']]) @attr(['type' => 'button', 'aria-pressed' => $selected && $selected['id'] === $item['id'] ? 'true' : 'false']) @disabled($busy)>
                            @startMarker('reactive', "e1311l11r1-{$item['id']}", ['stateKey' => ['kind'], 'type' => 'if'])
                            @if($item['kind'] === 'image')
                                <img @class([$__VIEW_ID__ . "-e1311l11r1k11-{$item['id']}"]) @attr(['src' => $item['url'], 'alt' => $item['alt'], 'loading' => 'lazy'])>
                            @else
                                <span @class([$__VIEW_ID__ . "-e1311l11r1k21-{$item['id']}", 'sa-admin-media-file-kind'])>@startMarker('output', "e1311l11r1k21o1-{$item['id']}"){{ text(sprintf('admin.media.kinds.%s', $item['kind'])) }}@endMarker('output', "e1311l11r1k21o1-{$item['id']}")</span>
                            @endif
                            @endMarker('reactive', "e1311l11r1-{$item['id']}")
                            <span @class([$__VIEW_ID__ . "-e1311l111-{$item['id']}", 'sa-admin-media-filename'])>@startMarker('output', "e1311l111o1-{$item['id']}"){{ $item['title'] }}@endMarker('output', "e1311l111o1-{$item['id']}")</span>
                        </button>
                    @endforeach
                    @endMarker('reactive', 'e1311l1')
                </div>
                @startMarker('reactive', 'e131r2', ['stateKey' => ['busy', 'items'], 'type' => 'if'])
                @if(count($items) === 0 && !$busy)
                    <div @class([$__VIEW_ID__ . '-e131r2k11', 'sa-admin-media-empty']) @attr(['role' => 'status'])>
                        <svg @class([$__VIEW_ID__ . '-e131r2k111']) @attr(['viewBox' => '0 0 24 24', 'fill' => 'none', 'stroke' => 'currentColor', 'stroke-width' => '1.4', 'aria-hidden' => 'true'])><path @class([$__VIEW_ID__ . '-e131r2k1111']) @attr(['d' => 'M3 7a2 2 0 0 1 2-2h5l2 2h7a2 2 0 0 1 2 2v10H3z']) /><path @class([$__VIEW_ID__ . '-e131r2k1112']) @attr(['d' => 'M12 11v6m-3-3 3-3 3 3']) /></svg>
                        <strong @class([$__VIEW_ID__ . '-e131r2k112'])>@startMarker('output', 'e131r2k112o1'){{ $query !== '' || $status === 'trash' ? text('admin.media.no_results') : text('admin.media.empty_title') }}@endMarker('output', 'e131r2k112o1')</strong>
                        @startMarker('reactive', 'e131r2k11r1', ['stateKey' => ['editor', 'status'], 'type' => 'if'])
                        @if($editor['permissions']['upload'] && $status === 'active')
<p @class([$__VIEW_ID__ . '-e131r2k11r1k11'])>{{ text('admin.media.empty') }}</p>
@endif
@endMarker('reactive', 'e131r2k11r1')
                    </div>
                @endif
                @endMarker('reactive', 'e131r2')
                @startMarker('reactive', 'e131r3', ['stateKey' => ['total'], 'type' => 'if'])
                @if($total > 0)
                    <div @class([$__VIEW_ID__ . '-e131r3k11', 'sa-admin-media-pagination'])>
                        <span @class([$__VIEW_ID__ . '-e131r3k111'])>@startMarker('output', 'e131r3k111o1'){{ text('admin.resource.total') }}@endMarker('output', 'e131r3k111o1'): @startMarker('output', 'e131r3k111o2'){{ $total }}@endMarker('output', 'e131r3k111o2')</span>
                        @startMarker('reactive', 'e131r3k11r1', ['stateKey' => ['total'], 'type' => 'if'])
                        @if($total > 24)
                            <button @class([$__VIEW_ID__ . '-e131r3k11r1k11', 'btn', 'btn-light']) @attr(['type' => 'button']) @disabled($busy || $page <= 1)>{{ text('admin.resource.previous') }}</button>
                            <span @class([$__VIEW_ID__ . '-e131r3k11r1k12'])>@startMarker('output', 'e131r3k11r1k12o1'){{ $page }}@endMarker('output', 'e131r3k11r1k12o1')</span>
                            <button @class([$__VIEW_ID__ . '-e131r3k11r1k13', 'btn', 'btn-light']) @attr(['type' => 'button']) @disabled($busy || $page * 24 >= $total)>{{ text('admin.resource.next') }}</button>
                        @endif
                        @endMarker('reactive', 'e131r3k11r1')
                    </div>
                @endif
                @endMarker('reactive', 'e131r3')
            </div>
            @startMarker('reactive', 'e13r1', ['stateKey' => ['selected'], 'type' => 'if'])
            @if($selected)
                <aside @class([$__VIEW_ID__ . '-e13r1k11', 'sa-admin-media-details']) @attr(['aria-label' => text('admin.media.details')])>
                    @startMarker('reactive', 'e13r1k11r1', ['stateKey' => ['kind', 'selected'], 'type' => 'if'])
                    @if($selected['kind'] === 'image')
                        <img @class([$__VIEW_ID__ . '-e13r1k11r1k11', 'sa-admin-media-preview']) @attr(['src' => $selected['url'], 'alt' => $selected['alt']])>
                    @endif
                    @endMarker('reactive', 'e13r1k11r1')
                    <p @class([$__VIEW_ID__ . '-e13r1k111', 'sa-admin-media-meta'])>@startMarker('output', 'e13r1k111o1'){{ $selected['filename'] }}@endMarker('output', 'e13r1k111o1') · @startMarker('output', 'e13r1k111o2'){{ $selected['sizeLabel'] }}@endMarker('output', 'e13r1k111o2')
                        @startMarker('reactive', 'e13r1k111r1', ['stateKey' => ['selected'], 'type' => 'if'])
                        @if($selected['width'])
                            · @startMarker('output', 'e13r1k111r1k1o1'){{ $selected['width'] }}@endMarker('output', 'e13r1k111r1k1o1') × @startMarker('output', 'e13r1k111r1k1o2'){{ $selected['height'] }}@endMarker('output', 'e13r1k111r1k1o2')
                        @endif
                        @endMarker('reactive', 'e13r1k111r1')
                    </p>
                    <fieldset @class([$__VIEW_ID__ . '-e13r1k112']) @disabled($busy || $selected['trashed'] || !$editor['permissions']['update'])>
                        <label @class([$__VIEW_ID__ . '-e13r1k1121']) @attr(['for' => 'media-title'])>{{ text('admin.media.name') }}</label>
                        <input @class([$__VIEW_ID__ . '-e13r1k1122', 'form-control']) @attr(['id' => 'media-title', 'placeholder' => text('admin.media.title_placeholder'), 'type' => 'text', 'maxlength' => '200', 'value' => $title])>
                        <label @class([$__VIEW_ID__ . '-e13r1k1123']) @attr(['for' => 'media-alt'])>@startMarker('output', 'e13r1k1123o1'){{ text('admin.media.alt') }}@endMarker('output', 'e13r1k1123o1')</label>
                        <input @class([$__VIEW_ID__ . '-e13r1k1124', 'form-control']) @attr(['id' => 'media-alt', 'placeholder' => text('admin.media.alt_placeholder'), 'type' => 'text', 'maxlength' => '200', 'value' => $alt])>
                        <label @class([$__VIEW_ID__ . '-e13r1k1125']) @attr(['for' => 'media-caption'])>@startMarker('output', 'e13r1k1125o1'){{ text('admin.media.caption') }}@endMarker('output', 'e13r1k1125o1')</label>
                        <textarea @class([$__VIEW_ID__ . '-e13r1k1126', 'form-control']) @attr(['id' => 'media-caption', 'placeholder' => text('admin.media.caption_placeholder'), 'rows' => '2', 'maxlength' => '2000'])>{{ $caption }}</textarea>
                    </fieldset>
                    <label @class([$__VIEW_ID__ . '-e13r1k113']) @attr(['for' => 'media-url'])>{{ text('admin.media.url') }}</label>
                    <input @class([$__VIEW_ID__ . '-e13r1k114', 'form-control']) @attr(['id' => 'media-url', 'type' => 'text', 'readonly' => true, 'value' => $selected['url']])>
                    <div @class([$__VIEW_ID__ . '-e13r1k115', 'sa-admin-media-detail-actions'])>
                        @startMarker('reactive', 'e13r1k115r1', ['stateKey' => ['editor'], 'type' => 'if'])
                        @if($editor['permissions']['update'])
                            <button @class([$__VIEW_ID__ . '-e13r1k115r1k11', 'btn', 'btn-light']) @attr(['type' => 'button']) @disabled(!$canSave)>{{ text('admin.settings.save') }}</button>
                            <button @class([$__VIEW_ID__ . '-e13r1k115r1k12', 'btn', 'btn-light']) @attr(['type' => 'button']) @disabled($busy || !$dirty)>{{ text('admin.settings.discard') }}</button>
                        @endif
                        @endMarker('reactive', 'e13r1k115r1')
                        @startMarker('reactive', 'e13r1k115r2', ['stateKey' => ['editor', 'picker'], 'type' => 'if'])
                        @if($editor['permissions']['delete'] && !$picker)
                            <button @class([$__VIEW_ID__ . '-e13r1k115r2k11', 'btn', 'btn-light']) @attr(['type' => 'button']) @disabled($busy || $dirty)>@startMarker('output', 'e13r1k115r2k11o1'){{ $selected['trashed'] ? text('admin.media.restore') : text('admin.media.to_trash') }}@endMarker('output', 'e13r1k115r2k11o1')</button>
                        @endif
                        @endMarker('reactive', 'e13r1k115r2')
                    </div>
                </aside>
            @endif
            @endMarker('reactive', 'e13r1')
        </div>
        @startMarker('reactive', 'e1r2', ['stateKey' => ['picker'], 'type' => 'if'])
        @if($picker)
            <div @class([$__VIEW_ID__ . '-e1r2k11', 'sa-admin-form-actions'])><button @class([$__VIEW_ID__ . '-e1r2k111', 'btn', 'btn-light']) @attr(['id' => 'media-select', 'type' => 'button']) @disabled($busy || $dirty || !$selected || $selected['trashed'])>{{ text('admin.media.use') }}</button></div>
        @endif
        @endMarker('reactive', 'e1r2')
    </section>
@endWrapper
