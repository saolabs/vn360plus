@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($editor =  [])
@useState($localeDoc, $editor['document'])
@useState($permissions, $editor['permissions'])
@useState($batches, $editor['batches'])
@useState($busy, false)
@useState($dirty, false)
@useState($canSave, false)
@useState($canPublish, false)
@useState($selectedLocale, '')
@useState($baseline, '')
@useState($fileName, '')
@useState($preview, null)
@useState($changes, [])
@wrapper
<section @class([$__VIEW_ID__ . '-e1', 'card', 'sa-admin-card'])>
        <h2 @class([$__VIEW_ID__ . '-e11', 'card-header', 'fs-15'])>{{ text('admin.languages.defaults') }}</h2>
        <form @class([$__VIEW_ID__ . '-e12'])>
            <fieldset @class([$__VIEW_ID__ . '-e121', 'sa-admin-form-fieldset', 'sa-admin-locale-fields']) @disabled($busy || !$permissions['manage'])>
                <legend @class([$__VIEW_ID__ . '-e1211', 'visually-hidden', 'sa-admin-visually-hidden'])>{{ text('admin.languages.defaults') }}</legend>
                <div @class([$__VIEW_ID__ . '-e1212', 'sa-admin-locale-defaults'])>
                    <div @class([$__VIEW_ID__ . '-e12121', 'sa-admin-form-field'])>
                        <label @class([$__VIEW_ID__ . '-e121211']) @attr(['for' => 'language-ui-default'])>{{ text('admin.languages.ui_default') }}</label>
                        <select @class([$__VIEW_ID__ . '-e121212', 'form-select']) @attr(['id' => 'language-ui-default'])>
                            @startMarker('reactive', 'e121212l1', ['stateKey' => ['localeDoc'], 'type' => 'foreach'])
                            @foreach($localeDoc['locales'] as $row)
                                @startMarker('reactive', "e121212l1r1-{$loop->index}", ['stateKey' => [], 'type' => 'if'])
                                @if($row['uiEnabled'] && $row['revision'] > 0)
                                    <option @class([$__VIEW_ID__ . "-e121212l1r1k11-{$loop->index}"]) @attr(['value' => $row['code']]) @selected($row['code'] === $localeDoc['uiDefault'])>@startMarker('output', "e121212l1r1k11o1-{$loop->index}"){{ $row['name'] === $row['code'] ? $row['code'] : sprintf('%s (%s)', $row['name'], $row['code']) }}@endMarker('output', "e121212l1r1k11o1-{$loop->index}")</option>
                                @endif
                                @endMarker('reactive', "e121212l1r1-{$loop->index}")
                            @endforeach
                            @endMarker('reactive', 'e121212l1')
                        </select>
                    </div>
                    <div @class([$__VIEW_ID__ . '-e12122', 'sa-admin-form-field'])>
                        <label @class([$__VIEW_ID__ . '-e121221']) @attr(['for' => 'language-ui-fallback'])>{{ text('admin.languages.ui_fallback') }}</label>
                        <select @class([$__VIEW_ID__ . '-e121222', 'form-select']) @attr(['id' => 'language-ui-fallback'])>
                            @startMarker('reactive', 'e121222l1', ['stateKey' => ['localeDoc'], 'type' => 'foreach'])
                            @foreach($localeDoc['locales'] as $row)
                                @startMarker('reactive', "e121222l1r1-{$loop->index}", ['stateKey' => [], 'type' => 'if'])
                                @if($row['uiEnabled'] && $row['revision'] > 0)
                                    <option @class([$__VIEW_ID__ . "-e121222l1r1k11-{$loop->index}"]) @attr(['value' => $row['code']]) @selected($row['code'] === $localeDoc['uiFallback'])>@startMarker('output', "e121222l1r1k11o1-{$loop->index}"){{ $row['name'] === $row['code'] ? $row['code'] : sprintf('%s (%s)', $row['name'], $row['code']) }}@endMarker('output', "e121222l1r1k11o1-{$loop->index}")</option>
                                @endif
                                @endMarker('reactive', "e121222l1r1-{$loop->index}")
                            @endforeach
                            @endMarker('reactive', 'e121222l1')
                        </select>
                    </div>
                    <div @class([$__VIEW_ID__ . '-e12123', 'sa-admin-form-field'])>
                        <label @class([$__VIEW_ID__ . '-e121231']) @attr(['for' => 'language-content-default'])>{{ text('admin.languages.content_default') }}</label>
                        <select @class([$__VIEW_ID__ . '-e121232', 'form-select']) @attr(['id' => 'language-content-default'])>
                            @startMarker('reactive', 'e121232l1', ['stateKey' => ['localeDoc'], 'type' => 'foreach'])
                            @foreach($localeDoc['locales'] as $row)
                                @startMarker('reactive', "e121232l1r1-{$loop->index}", ['stateKey' => [], 'type' => 'if'])
                                @if($row['contentEnabled'])
                                    <option @class([$__VIEW_ID__ . "-e121232l1r1k11-{$loop->index}"]) @attr(['value' => $row['code']]) @selected($row['code'] === $localeDoc['contentDefault'])>@startMarker('output', "e121232l1r1k11o1-{$loop->index}"){{ $row['name'] === $row['code'] ? $row['code'] : sprintf('%s (%s)', $row['name'], $row['code']) }}@endMarker('output', "e121232l1r1k11o1-{$loop->index}")</option>
                                @endif
                                @endMarker('reactive', "e121232l1r1-{$loop->index}")
                            @endforeach
                            @endMarker('reactive', 'e121232l1')
                        </select>
                    </div>
                </div>
                <p @class([$__VIEW_ID__ . '-e1213', 'text-muted', 'small', 'sa-admin-muted', 'sa-admin-locale-hint'])>{{ text('admin.languages.locale_hint') }}</p>
                <div @class([$__VIEW_ID__ . '-e1214', 'table-responsive', 'sa-admin-table-scroll'])>
                    <table @class([$__VIEW_ID__ . '-e12141', 'table', 'table-hover', 'align-middle', 'mb-0', 'sa-admin-table', 'sa-admin-locales-table'])>
                        <thead @class([$__VIEW_ID__ . '-e121411'])><tr @class([$__VIEW_ID__ . '-e1214111'])><th @class([$__VIEW_ID__ . '-e12141111']) @attr(['scope' => 'col'])>{{ text('admin.languages.code') }}</th><th @class([$__VIEW_ID__ . '-e12141112']) @attr(['scope' => 'col'])>{{ text('admin.languages.name') }}</th><th @class([$__VIEW_ID__ . '-e12141113']) @attr(['scope' => 'col'])>{{ text('admin.languages.country') }}</th><th @class([$__VIEW_ID__ . '-e12141114']) @attr(['scope' => 'col'])>{{ text('admin.languages.currency') }}</th><th @class([$__VIEW_ID__ . '-e12141115', 'text-center']) @attr(['scope' => 'col'])>{{ text('admin.languages.ui_enabled') }}</th><th @class([$__VIEW_ID__ . '-e12141116', 'text-center']) @attr(['scope' => 'col'])>{{ text('admin.languages.content_enabled') }}</th><th @class([$__VIEW_ID__ . '-e12141117']) @attr(['scope' => 'col'])>{{ text('admin.languages.status_label') }}</th></tr></thead>
                        <tbody @class([$__VIEW_ID__ . '-e121412'])>
                            @startMarker('reactive', 'e121412l1', ['stateKey' => ['localeDoc'], 'type' => 'foreach'])
                            @foreach($localeDoc['locales'] as $row)
                                <tr @class([$__VIEW_ID__ . "-e121412l11-{$row['code']}"])>
                                    <td @class([$__VIEW_ID__ . "-e121412l111-{$row['code']}"])><code @class([$__VIEW_ID__ . "-e121412l1111-{$row['code']}", 'sa-admin-locale-code'])>@startMarker('output', "e121412l1111o1-{$row['code']}"){{ $row['code'] }}@endMarker('output', "e121412l1111o1-{$row['code']}")</code></td>
                                    <td @class([$__VIEW_ID__ . "-e121412l112-{$row['code']}"])><input @class([$__VIEW_ID__ . "-e121412l1121-{$row['code']}", 'form-control']) @attr(['aria-label' => (text('admin.languages.name')).' '.($row['code']), 'type' => 'text', 'maxlength' => '100', 'value' => $row['name']])></td>
                                    <td @class([$__VIEW_ID__ . "-e121412l113-{$row['code']}"])><input @class([$__VIEW_ID__ . "-e121412l1131-{$row['code']}", 'form-control', 'sa-admin-locale-short']) @attr(['list' => 'sa-admin-countries', 'placeholder' => 'VN', 'aria-label' => (text('admin.languages.country')).' '.($row['code']), 'type' => 'text', 'maxlength' => '2', 'value' => $row['country']])></td>
                                    <td @class([$__VIEW_ID__ . "-e121412l114-{$row['code']}"])><input @class([$__VIEW_ID__ . "-e121412l1141-{$row['code']}", 'form-control', 'sa-admin-locale-short']) @attr(['list' => 'sa-admin-currencies', 'placeholder' => 'VND', 'aria-label' => (text('admin.languages.currency')).' '.($row['code']), 'type' => 'text', 'maxlength' => '3', 'value' => $row['currency']])></td>
                                    <td @class([$__VIEW_ID__ . "-e121412l115-{$row['code']}", 'text-center'])><div @class([$__VIEW_ID__ . "-e121412l1151-{$row['code']}", 'form-check', 'form-switch', 'form-switch-md', 'd-inline-block'])><input @class([$__VIEW_ID__ . "-e121412l11511-{$row['code']}", 'form-check-input']) @attr(['role' => 'switch', 'aria-label' => (text('admin.languages.ui_enabled')).' '.($row['code']), 'type' => 'checkbox']) @checked($row['uiEnabled'])></div></td>
                                    <td @class([$__VIEW_ID__ . "-e121412l116-{$row['code']}", 'text-center'])><div @class([$__VIEW_ID__ . "-e121412l1161-{$row['code']}", 'form-check', 'form-switch', 'form-switch-md', 'd-inline-block'])><input @class([$__VIEW_ID__ . "-e121412l11611-{$row['code']}", 'form-check-input']) @attr(['role' => 'switch', 'aria-label' => (text('admin.languages.content_enabled')).' '.($row['code']), 'type' => 'checkbox']) @checked($row['contentEnabled'])></div></td>
                                    <td @class([$__VIEW_ID__ . "-e121412l117-{$row['code']}"])><span @class([$__VIEW_ID__ . "-e121412l1171-{$row['code']}", 'badge', 'bg-primary-subtle', 'text-primary', 'sa-admin-badge'])>@startMarker('output', "e121412l1171o1-{$row['code']}"){{ $row['revision'] > 0 ? text('admin.languages.status.published') : text('admin.languages.unpublished') }}@endMarker('output', "e121412l1171o1-{$row['code']}")</span></td>
                                </tr>
                            @endforeach
                            @endMarker('reactive', 'e121412l1')
                        </tbody>
                    </table>
                    <datalist @class([$__VIEW_ID__ . '-e12142']) @attr(['id' => 'sa-admin-countries'])>
@startMarker('reactive', 'e12142l1', ['stateKey' => ['editor'], 'type' => 'foreach'])
@foreach($editor['reference']['countries'] ?? [] as $item)
<option @class([$__VIEW_ID__ . "-e12142l11-{$loop->index}"]) @attr(['value' => $item['code'], 'label' => $item['name']])></option>
@endforeach
@endMarker('reactive', 'e12142l1')
</datalist>
                    <datalist @class([$__VIEW_ID__ . '-e12143']) @attr(['id' => 'sa-admin-currencies'])>
@startMarker('reactive', 'e12143l1', ['stateKey' => ['editor'], 'type' => 'foreach'])
@foreach($editor['reference']['currencies'] ?? [] as $item)
<option @class([$__VIEW_ID__ . "-e12143l11-{$loop->index}"]) @attr(['value' => $item['code'], 'label' => $item['name']])></option>
@endforeach
@endMarker('reactive', 'e12143l1')
</datalist>
                </div>
            </fieldset>
            <div @class([$__VIEW_ID__ . '-e122', 'sa-admin-form-actions'])>
                <button @class([$__VIEW_ID__ . '-e1221', 'btn', 'btn-primary']) @attr(['id' => 'language-save', 'type' => 'submit']) @disabled(!$canSave)><i @class([$__VIEW_ID__ . '-e12211', 'ri-save-line', 'align-bottom', 'me-1']) @attr(['aria-hidden' => 'true'])></i>{{ text('admin.settings.save') }}</button>
                <button @class([$__VIEW_ID__ . '-e1222', 'btn', 'btn-light']) @attr(['type' => 'button']) @disabled($busy || !$dirty)><i @class([$__VIEW_ID__ . '-e12221', 'ri-arrow-go-back-line', 'align-bottom', 'me-1']) @attr(['aria-hidden' => 'true'])></i>{{ text('admin.settings.discard') }}</button>
                <button @class([$__VIEW_ID__ . '-e1223', 'btn', 'btn-light']) @attr(['type' => 'button']) @disabled($busy || $dirty)><i @class([$__VIEW_ID__ . '-e12231', 'ri-refresh-line', 'align-bottom', 'me-1']) @attr(['aria-hidden' => 'true'])></i>{{ text('admin.settings.reload') }}</button>
            </div>
        </form>
        @startMarker('reactive', 'e1r1', ['stateKey' => ['permissions'], 'type' => 'if'])
        @if($permissions['manage'])
            <details @class([$__VIEW_ID__ . '-e1r1k11', 'sa-admin-add-language'])>
                <summary @class([$__VIEW_ID__ . '-e1r1k111'])>{{ text('admin.languages.add') }}</summary>
                <form @class([$__VIEW_ID__ . '-e1r1k112', 'sa-admin-locale-add-form'])>
                    <div @class([$__VIEW_ID__ . '-e1r1k1121', 'sa-admin-form-field'])><label @class([$__VIEW_ID__ . '-e1r1k11211']) @attr(['for' => 'language-new-code'])>{{ text('admin.languages.code') }}</label>
                        <input @class([$__VIEW_ID__ . '-e1r1k11212', 'form-control']) @attr(['id' => 'language-new-code', 'placeholder' => text('admin.languages.code_placeholder'), 'name' => 'code', 'type' => 'text', 'maxlength' => '40', 'required' => true]) @disabled($busy)></div>
                    <div @class([$__VIEW_ID__ . '-e1r1k1122', 'sa-admin-form-field'])><label @class([$__VIEW_ID__ . '-e1r1k11221']) @attr(['for' => 'language-new-name'])>{{ text('admin.languages.name') }}</label>
                        <input @class([$__VIEW_ID__ . '-e1r1k11222', 'form-control']) @attr(['id' => 'language-new-name', 'placeholder' => text('admin.languages.name_placeholder'), 'name' => 'name', 'type' => 'text', 'maxlength' => '100', 'required' => true]) @disabled($busy)></div>
                    <div @class([$__VIEW_ID__ . '-e1r1k1123', 'sa-admin-form-field'])><label @class([$__VIEW_ID__ . '-e1r1k11231']) @attr(['for' => 'language-new-country'])>{{ text('admin.languages.country') }}</label>
                        <input @class([$__VIEW_ID__ . '-e1r1k11232', 'form-control']) @attr(['id' => 'language-new-country', 'list' => 'sa-admin-countries', 'placeholder' => 'VN', 'name' => 'country', 'type' => 'text', 'maxlength' => '2']) @disabled($busy)></div>
                    <div @class([$__VIEW_ID__ . '-e1r1k1124', 'sa-admin-form-field'])><label @class([$__VIEW_ID__ . '-e1r1k11241']) @attr(['for' => 'language-new-currency'])>{{ text('admin.languages.currency') }}</label>
                        <input @class([$__VIEW_ID__ . '-e1r1k11242', 'form-control']) @attr(['id' => 'language-new-currency', 'list' => 'sa-admin-currencies', 'placeholder' => 'VND', 'name' => 'currency', 'type' => 'text', 'maxlength' => '3']) @disabled($busy)></div>
                    <button @class([$__VIEW_ID__ . '-e1r1k1125', 'btn', 'btn-primary']) @attr(['type' => 'submit']) @disabled($busy)><i @class([$__VIEW_ID__ . '-e1r1k11251', 'ri-add-line', 'align-bottom', 'me-1']) @attr(['aria-hidden' => 'true'])></i>{{ text('admin.languages.add') }}</button>
                </form>
            </details>
        @endif
        @endMarker('reactive', 'e1r1')
    </section>
    <section @class([$__VIEW_ID__ . '-e2', 'card', 'sa-admin-card'])>
        <h2 @class([$__VIEW_ID__ . '-e21', 'card-header', 'fs-15'])>{{ text('admin.languages.translations') }}</h2>
        <div @class([$__VIEW_ID__ . '-e22', 'sa-admin-form-fields', 'sa-admin-translation-fields'])>
            <div @class([$__VIEW_ID__ . '-e221', 'sa-admin-translation-tools'])>
                <div @class([$__VIEW_ID__ . '-e2211', 'sa-admin-form-field'])>
                    <label @class([$__VIEW_ID__ . '-e22111']) @attr(['for' => 'language-target'])>{{ text('admin.languages.target') }}</label>
                    <select @class([$__VIEW_ID__ . '-e22112', 'form-select']) @attr(['id' => 'language-target']) @disabled($busy || $dirty)>
                        @startMarker('reactive', 'e22112l1', ['stateKey' => ['localeDoc'], 'type' => 'foreach'])
                        @foreach($localeDoc['locales'] as $row)
                            <option @class([$__VIEW_ID__ . "-e22112l11-{$loop->index}"]) @attr(['value' => $row['code']]) @selected($row['code'] === $selectedLocale)>@startMarker('output', "e22112l11o1-{$loop->index}"){{ $row['name'] === $row['code'] ? $row['code'] : sprintf('%s (%s)', $row['name'], $row['code']) }}@endMarker('output', "e22112l11o1-{$loop->index}")</option>
                        @endforeach
                        @endMarker('reactive', 'e22112l1')
                    </select>
                </div>
                @startMarker('reactive', 'e221r1', ['stateKey' => ['permissions'], 'type' => 'if'])
                @if($permissions['export'])
                    <button @class([$__VIEW_ID__ . '-e221r1k11', 'btn', 'btn-light']) @attr(['id' => 'language-export', 'type' => 'button']) @disabled($busy || $dirty)><i @class([$__VIEW_ID__ . '-e221r1k111', 'ri-download-2-line', 'align-bottom', 'me-1']) @attr(['aria-hidden' => 'true'])></i>{{ text('admin.languages.export') }}</button>
                @endif
                @endMarker('reactive', 'e221r1')
                @startMarker('reactive', 'e221r2', ['stateKey' => ['permissions'], 'type' => 'if'])
                @if($permissions['import'])
                    <div @class([$__VIEW_ID__ . '-e221r2k11', 'sa-admin-form-field', 'sa-admin-file-field'])>
                        <label @class([$__VIEW_ID__ . '-e221r2k111']) @attr(['for' => 'language-file'])>{{ text('admin.languages.file') }}</label>
                        <input @class([$__VIEW_ID__ . '-e221r2k112', 'form-control']) @attr(['id' => 'language-file', 'type' => 'file', 'accept' => 'application/json,.json']) @disabled($busy)>
                    </div>
                    <button @class([$__VIEW_ID__ . '-e221r2k12', 'btn', 'btn-primary']) @attr(['id' => 'language-preview', 'type' => 'button']) @disabled($busy || $fileName === '' || $baseline === '')><i @class([$__VIEW_ID__ . '-e221r2k121', 'ri-eye-line', 'align-bottom', 'me-1']) @attr(['aria-hidden' => 'true'])></i>@startMarker('output', 'e221r2k12o1'){{ text('admin.languages.preview') }}@endMarker('output', 'e221r2k12o1')</button>
                @endif
                @endMarker('reactive', 'e221r2')
            </div>
            <details @class([$__VIEW_ID__ . '-e222', 'sa-admin-help'])>
                <summary @class([$__VIEW_ID__ . '-e2221'])>{{ text('admin.languages.import_options') }}</summary>
                <p @class([$__VIEW_ID__ . '-e2222'])>{{ text('admin.languages.json_hint') }}</p>
                <p @class([$__VIEW_ID__ . '-e2223'])>{{ text('admin.languages.defaults_hint') }}</p>
                @startMarker('reactive', 'e222r1', ['stateKey' => ['permissions'], 'type' => 'if'])
                @if($permissions['import'])
                    <div @class([$__VIEW_ID__ . '-e222r1k11', 'sa-admin-form-field'])>
                        <label @class([$__VIEW_ID__ . '-e222r1k111']) @attr(['for' => 'language-baseline'])>@startMarker('output', 'e222r1k111o1'){{ text('admin.languages.baseline') }}@endMarker('output', 'e222r1k111o1')</label>
                        <input @class([$__VIEW_ID__ . '-e222r1k112', 'form-control']) @attr(['id' => 'language-baseline', 'placeholder' => text('admin.languages.baseline_placeholder'), 'type' => 'text', 'value' => $baseline]) @disabled($busy)>
                    </div>
                @endif
                @endMarker('reactive', 'e222r1')
            </details>
            @startMarker('reactive', 'e22r1', ['stateKey' => ['preview'], 'type' => 'if'])
            @if($preview)
                <p @class([$__VIEW_ID__ . '-e22r1k11', 'sa-admin-preview-status'])><span @class([$__VIEW_ID__ . '-e22r1k111', 'badge', 'bg-primary-subtle', 'text-primary', 'sa-admin-badge'])>@startMarker('output', 'e22r1k111o1'){{ text(sprintf('admin.languages.status.%s', $preview['status'])) }}@endMarker('output', 'e22r1k111o1')</span> @startMarker('output', 'e22r1k11o1'){{ $preview['locale'] }}@endMarker('output', 'e22r1k11o1') · {{ text('admin.languages.untranslated') }}: @startMarker('output', 'e22r1k11o2'){{ count($preview['untranslated']) }}@endMarker('output', 'e22r1k11o2')</p>
                <p @class([$__VIEW_ID__ . '-e22r1k12', 'text-muted', 'small', 'sa-admin-muted'])>{{ text('admin.languages.preview_limit') }}</p>
                <dl @class([$__VIEW_ID__ . '-e22r1k13', 'sa-admin-language-preview'])>
                    @startMarker('reactive', 'e22r1k13l1', ['stateKey' => ['changes'], 'type' => 'foreach'])
                    @foreach($changes as $change)
                        <div @class([$__VIEW_ID__ . "-e22r1k13l11-{$change['key']}"])><dt @class([$__VIEW_ID__ . "-e22r1k13l111-{$change['key']}"])>@startMarker('output', "e22r1k13l111o1-{$change['key']}"){{ $change['key'] }}@endMarker('output', "e22r1k13l111o1-{$change['key']}")</dt><dd @class([$__VIEW_ID__ . "-e22r1k13l112-{$change['key']}"])>@startMarker('output', "e22r1k13l112o1-{$change['key']}"){{ $change['value'] }}@endMarker('output', "e22r1k13l112o1-{$change['key']}")</dd></div>
                    @endforeach
                    @endMarker('reactive', 'e22r1k13l1')
                </dl>
                <div @class([$__VIEW_ID__ . '-e22r1k14', 'sa-admin-form-actions'])>
                    <button @class([$__VIEW_ID__ . '-e22r1k141', 'btn', 'btn-light']) @attr(['id' => 'language-draft', 'type' => 'button']) @disabled($busy || $dirty || $preview['status'] === 'published')><i @class([$__VIEW_ID__ . '-e22r1k1411', 'ri-draft-line', 'align-bottom', 'me-1']) @attr(['aria-hidden' => 'true'])></i>{{ text('admin.languages.draft') }}</button>
                    @startMarker('reactive', 'e22r1k14r1', ['stateKey' => ['permissions'], 'type' => 'if'])
                    @if($permissions['publish'])
                        <button @class([$__VIEW_ID__ . '-e22r1k14r1k11', 'btn', 'btn-primary']) @attr(['id' => 'language-publish', 'type' => 'button']) @disabled(!$canPublish)><i @class([$__VIEW_ID__ . '-e22r1k14r1k111', 'ri-upload-2-line', 'align-bottom', 'me-1']) @attr(['aria-hidden' => 'true'])></i>{{ text('admin.languages.publish') }}</button>
                    @endif
                    @endMarker('reactive', 'e22r1k14r1')
                </div>
            @endif
            @endMarker('reactive', 'e22r1')
        </div>
    </section>
    <details @class([$__VIEW_ID__ . '-e3', 'card', 'sa-admin-card', 'sa-admin-history'])>
        <summary @class([$__VIEW_ID__ . '-e31'])>{{ text('admin.languages.recent') }} <span @class([$__VIEW_ID__ . '-e311', 'badge', 'bg-primary-subtle', 'text-primary', 'sa-admin-badge'])>@startMarker('output', 'e311o1'){{ count($batches) }}@endMarker('output', 'e311o1')</span></summary>
        <div @class([$__VIEW_ID__ . '-e32', 'sa-admin-history-list'])>
            @startMarker('reactive', 'e32l1', ['stateKey' => ['batches'], 'type' => 'foreach'])
            @foreach($batches as $batch)
                <div @class([$__VIEW_ID__ . "-e32l11-{$batch['batch']}", 'sa-admin-history-item']) @attr(['title' => $batch['batch']])>
                    <span @class([$__VIEW_ID__ . "-e32l111-{$batch['batch']}"])>@startMarker('output', "e32l111o1-{$batch['batch']}"){{ $batch['locale'] }}@endMarker('output', "e32l111o1-{$batch['batch']}") · @startMarker('output', "e32l111o2-{$batch['batch']}"){{ text(sprintf('admin.languages.status.%s', $batch['status'])) }}@endMarker('output', "e32l111o2-{$batch['batch']}")</span>
                    @startMarker('reactive', "e32l11r1-{$batch['batch']}", ['stateKey' => [], 'type' => 'if'])
                    @if($batch['kind'] === 'export')
                        <button @class([$__VIEW_ID__ . "-e32l11r1k11-{$batch['batch']}", 'btn', 'btn-light']) @attr(['type' => 'button']) @disabled($busy || $dirty)>@startMarker('output', "e32l11r1k11o1-{$batch['batch']}"){{ text('admin.languages.use_baseline') }}@endMarker('output', "e32l11r1k11o1-{$batch['batch']}")</button>
                    @elseif($permissions['import'])
                        <button @class([$__VIEW_ID__ . "-e32l11r1k21-{$batch['batch']}", 'btn', 'btn-light']) @attr(['type' => 'button']) @disabled($busy || $dirty)>@startMarker('output', "e32l11r1k21o1-{$batch['batch']}"){{ text('admin.languages.open_preview') }}@endMarker('output', "e32l11r1k21o1-{$batch['batch']}")</button>
                    @endif
                    @endMarker('reactive', "e32l11r1-{$batch['batch']}")
                </div>
            @endforeach
            @endMarker('reactive', 'e32l1')
            @startMarker('reactive', 'e32r2', ['stateKey' => ['batches'], 'type' => 'if'])
            @if(count($batches) === 0)
                <p @class([$__VIEW_ID__ . '-e32r2k11', 'text-muted', 'text-center', 'p-4', 'sa-admin-empty'])>{{ text('admin.resource.empty') }}</p>
            @endif
            @endMarker('reactive', 'e32r2')
        </div>
    </details>
@endWrapper
