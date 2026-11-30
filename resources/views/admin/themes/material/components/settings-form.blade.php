@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($editor =  [])
@useState($fields, $editor['fields'])
@useState($busy, false)
@useState($dirty, false)
@useState($canSave, false)
@useState($canUpdate, $editor['canUpdate'])
@useState($errors, [])
@useState($mediaOpen, false)
@useState($fieldEpoch, 0)
@useState($mailTestBusy, false)
@wrapper
<div @class([$__VIEW_ID__ . '-e1', 'sa-admin-settings-layout'=> true, 'has-nav'=> count($editor['tabs']) > 1])>
    @startMarker('reactive', 'e1r1', ['stateKey' => ['editor'], 'type' => 'if'])
    @if(count($editor['tabs']) > 1)
        <nav @class([$__VIEW_ID__ . '-e1r1k11', 'card', 'sa-admin-settings-nav']) @attr(['id' => 'settings-group-navigation', 'aria-label' => text('admin.settings.groups')])>
            <div @class([$__VIEW_ID__ . '-e1r1k111', 'nav', 'nav-pills', 'flex-column'])>
            @startMarker('reactive', 'e1r1k111l1', ['stateKey' => ['editor'], 'type' => 'foreach'])
            @foreach($editor['tabs'] as $group)
                <a @class([$__VIEW_ID__ . "-e1r1k111l11-{$group['key']}", 'nav-link'=> true, 'active'=> $group['key'] === $editor['group']]) @attr(['href' => $group['url'], 'aria-current' => $group['key'] === $editor['group'] ? 'page' : 'false'])>@startMarker('output', "e1r1k111l11o1-{$group['key']}"){{ text($group['titleKey']) }}@endMarker('output', "e1r1k111l11o1-{$group['key']}")</a>
            @endforeach
            @endMarker('reactive', 'e1r1k111l1')
            </div>
        </nav>
    @endif
    @endMarker('reactive', 'e1r1')
    <section @class([$__VIEW_ID__ . '-e11', 'card', 'sa-admin-card'])>
        <form @class([$__VIEW_ID__ . '-e111']) @attr(['data-settings-group' => $editor['group'], 'action' => $editor['endpoint'], 'method' => 'post'])>
            <input @class([$__VIEW_ID__ . '-e1111']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $editor['csrfToken']])>
            <input @class([$__VIEW_ID__ . '-e1112']) @attr(['type' => 'hidden', 'name' => '_method', 'value' => 'PUT'])>
            @startMarker('reactive', 'e111r1', ['stateKey' => ['editor'], 'type' => 'if'])
            @if($editor['localizedGroup'])
            <div @class([$__VIEW_ID__ . '-e111r1k11', 'sa-admin-form-toolbar'])>
                <label @class([$__VIEW_ID__ . '-e111r1k111']) @attr(['for' => 'settings-content-locale'])>{{ text('admin.settings.content_locale') }}</label>
                <select @class([$__VIEW_ID__ . '-e111r1k112', 'form-select']) @attr(['id' => 'settings-content-locale']) @disabled($busy)>
                    @startMarker('reactive', 'e111r1k112l1', ['stateKey' => ['editor'], 'type' => 'foreach'])
                    @foreach($editor['document']['contentLocales'] as $code)
                        <option @class([$__VIEW_ID__ . "-e111r1k112l11-{$loop->index}"]) @attr(['value' => $code]) @selected($code === $editor['contentLocale'])>@startMarker('output', "e111r1k112l11o1-{$loop->index}"){{ $code }}@endMarker('output', "e111r1k112l11o1-{$loop->index}")</option>
                    @endforeach
                    @endMarker('reactive', 'e111r1k112l1')
                </select>
            </div>
            @else
                <div @class([$__VIEW_ID__ . '-e111r1k21', 'sa-admin-form-toolbar'])><span @class([$__VIEW_ID__ . '-e111r1k211', 'text-muted', 'small', 'sa-admin-muted'])>{{ text('admin.settings.shared') }}</span></div>
            @endif
            @endMarker('reactive', 'e111r1')
            @startMarker('reactive', 'e111r2', ['stateKey' => ['canUpdate'], 'type' => 'if'])
            @if(!$canUpdate)
                <p @class([$__VIEW_ID__ . '-e111r2k11', 'text-muted', 'text-center', 'p-4', 'sa-admin-empty'])>{{ text('admin.settings.read_only') }}</p>
            @endif
            @endMarker('reactive', 'e111r2')
            @startMarker('reactive', 'e111l3', ['stateKey' => ['fieldEpoch'], 'type' => 'foreach'])
            @foreach([$fieldEpoch] as $epoch)
            <fieldset @class([$__VIEW_ID__ . "-e111l31-{$epoch}", 'sa-admin-form-fieldset']) @disabled($busy || !$canUpdate)>
                <legend @class([$__VIEW_ID__ . "-e111l311-{$epoch}", 'visually-hidden', 'sa-admin-visually-hidden'])>@startMarker('output', "e111l311o1-{$epoch}"){{ text($editor['titleKey']) }}@endMarker('output', "e111l311o1-{$epoch}")</legend>
                <div @class([$__VIEW_ID__ . "-e111l312-{$epoch}", 'sa-admin-form-fields', 'sa-admin-settings-fields'])>
                @startMarker('reactive', "e111l312l1-{$epoch}", ['stateKey' => ['fields'], 'type' => 'foreach'])
                @foreach($fields as $field)
                    <div @class([$__VIEW_ID__ . "-e111l312l11-{$epoch}-{$field['key']}", 'sa-admin-form-field', 'sa-admin-field-wide'=> $field['type'] === 'textarea' || $field['type'] === 'richtext'])>
                        <label @class([$__VIEW_ID__ . "-e111l312l111-{$epoch}-{$field['key']}"]) @attr(['for' => 'setting-'.($field['key'])])>@startMarker('output', "e111l312l111o1-{$epoch}-{$field['key']}"){{ text($field['labelKey']) }}@endMarker('output', "e111l312l111o1-{$epoch}-{$field['key']}")
                            @startMarker('reactive', "e111l312l111r1-{$epoch}-{$field['key']}", ['stateKey' => ['editor'], 'type' => 'if'])
                            @if($editor['localizedGroup'] && !$field['localized'])
                                <span @class([$__VIEW_ID__ . "-e111l312l111r1k11-{$epoch}-{$field['key']}", 'sa-admin-field-scope'])>@startMarker('output', "e111l312l111r1k11o1-{$epoch}-{$field['key']}"){{ text('admin.settings.shared_short') }}@endMarker('output', "e111l312l111r1k11o1-{$epoch}-{$field['key']}")</span>
                            @endif
                            @endMarker('reactive', "e111l312l111r1-{$epoch}-{$field['key']}")
                        </label>
                        @startMarker('reactive', "e111l312l11r1-{$epoch}-{$field['key']}", ['stateKey' => ['editor'], 'type' => 'if'])
                        @if($field['media'] && $editor['mediaEditor'])
                            <div @class([$__VIEW_ID__ . "-e111l312l11r1k11-{$epoch}-{$field['key']}", 'sa-admin-media-field'])>
                                <button @class([$__VIEW_ID__ . "-e111l312l11r1k111-{$epoch}-{$field['key']}", 'sa-admin-media-thumb']) @attr(['type' => 'button', 'title' => text('admin.media.choose'), 'aria-label' => text('admin.media.choose')])>
                                    @startMarker('reactive', "e111l312l11r1k111r1-{$epoch}-{$field['key']}", ['stateKey' => [], 'type' => 'if'])
                                    @if($field['value'] !== '')
                                        <img @class([$__VIEW_ID__ . "-e111l312l11r1k111r1k11-{$epoch}-{$field['key']}"]) @attr(['src' => $field['value'], 'alt' => text($field['labelKey'])])>
                                    @else
                                        <span @class([$__VIEW_ID__ . "-e111l312l11r1k111r1k21-{$epoch}-{$field['key']}", 'sa-admin-media-thumb-empty'])><i @class([$__VIEW_ID__ . "-e111l312l11r1k111r1k211-{$epoch}-{$field['key']}", 'ri-image-add-line']) @attr(['aria-hidden' => 'true'])></i></span>
                                    @endif
                                    @endMarker('reactive', "e111l312l11r1k111r1-{$epoch}-{$field['key']}")
                                </button>
                                <div @class([$__VIEW_ID__ . "-e111l312l11r1k112-{$epoch}-{$field['key']}", 'sa-admin-media-field-body'])>
                                    <input @class([$__VIEW_ID__ . "-e111l312l11r1k1121-{$epoch}-{$field['key']}", 'form-control']) @attr(['id' => 'setting-'.($field['key']), 'type' => 'text', 'readonly' => true, 'value' => $field['value'], 'placeholder' => ($field['placeholderKey'] ? text($field['placeholderKey']) : ''), 'aria-label' => text($field['labelKey'])])>
                                    <div @class([$__VIEW_ID__ . "-e111l312l11r1k1122-{$epoch}-{$field['key']}", 'sa-admin-media-field-actions'])>
                                        <button @class([$__VIEW_ID__ . "-e111l312l11r1k11221-{$epoch}-{$field['key']}", 'btn', 'btn-soft-primary', 'btn-sm']) @attr(['type' => 'button'])><i @class([$__VIEW_ID__ . "-e111l312l11r1k112211-{$epoch}-{$field['key']}", 'ri-gallery-line', 'align-bottom', 'me-1']) @attr(['aria-hidden' => 'true'])></i>@startMarker('output', "e111l312l11r1k11221o1-{$epoch}-{$field['key']}"){{ text('admin.media.choose') }}@endMarker('output', "e111l312l11r1k11221o1-{$epoch}-{$field['key']}")</button>
                                        <button @class([$__VIEW_ID__ . "-e111l312l11r1k11222-{$epoch}-{$field['key']}", 'btn', 'btn-light', 'btn-sm']) @attr(['type' => 'button']) @disabled($field['value'] === '')><i @class([$__VIEW_ID__ . "-e111l312l11r1k112221-{$epoch}-{$field['key']}", 'ri-delete-bin-line', 'align-bottom', 'me-1']) @attr(['aria-hidden' => 'true'])></i>@startMarker('output', "e111l312l11r1k11222o1-{$epoch}-{$field['key']}"){{ text('admin.media.remove') }}@endMarker('output', "e111l312l11r1k11222o1-{$epoch}-{$field['key']}")</button>
                                    </div>
                                </div>
                            </div>
                        @elseif($field['type'] === 'boolean')
                            <div @class([$__VIEW_ID__ . "-e111l312l11r1k21-{$epoch}-{$field['key']}", 'form-check', 'form-switch', 'form-switch-md'])>
                                <input @class([$__VIEW_ID__ . "-e111l312l11r1k211-{$epoch}-{$field['key']}", 'form-check-input']) @attr(['id' => 'setting-'.($field['key']), 'name' => $field['key'], 'aria-invalid' => ($errors[$field['key']] ?? '') ? 'true' : 'false', 'type' => 'checkbox', 'role' => 'switch', 'aria-describedby' => 'error-'.($field['key'])]) @checked($field['value'] === true)>
                            </div>
                        @elseif($field['type'] === 'richtext')
                            <div @class([$__VIEW_ID__ . "-e111l312l11r1k31-{$epoch}-{$field['key']}", 'sa-admin-rich'])>
                                <div @class([$__VIEW_ID__ . "-e111l312l11r1k311-{$epoch}-{$field['key']}", 'sa-admin-rich-toolbar']) @attr(['role' => 'toolbar', 'aria-label' => text('admin.settings.rich.label'), 'mousedown.prevent' => true])>
                                    <button @class([$__VIEW_ID__ . "-e111l312l11r1k3111-{$epoch}-{$field['key']}", 'btn', 'btn-sm', 'btn-light']) @attr(['type' => 'button', 'title' => text('admin.settings.rich.bold'), 'aria-label' => text('admin.settings.rich.bold')])><i @class([$__VIEW_ID__ . "-e111l312l11r1k31111-{$epoch}-{$field['key']}", 'ri-bold']) @attr(['aria-hidden' => 'true'])></i></button>
                                    <button @class([$__VIEW_ID__ . "-e111l312l11r1k3112-{$epoch}-{$field['key']}", 'btn', 'btn-sm', 'btn-light']) @attr(['type' => 'button', 'title' => text('admin.settings.rich.italic'), 'aria-label' => text('admin.settings.rich.italic')])><i @class([$__VIEW_ID__ . "-e111l312l11r1k31121-{$epoch}-{$field['key']}", 'ri-italic']) @attr(['aria-hidden' => 'true'])></i></button>
                                    <button @class([$__VIEW_ID__ . "-e111l312l11r1k3113-{$epoch}-{$field['key']}", 'btn', 'btn-sm', 'btn-light']) @attr(['type' => 'button', 'title' => text('admin.settings.rich.underline'), 'aria-label' => text('admin.settings.rich.underline')])><i @class([$__VIEW_ID__ . "-e111l312l11r1k31131-{$epoch}-{$field['key']}", 'ri-underline']) @attr(['aria-hidden' => 'true'])></i></button>
                                    <span @class([$__VIEW_ID__ . "-e111l312l11r1k3114-{$epoch}-{$field['key']}", 'sa-admin-rich-sep']) @attr(['aria-hidden' => 'true'])></span>
                                    <button @class([$__VIEW_ID__ . "-e111l312l11r1k3115-{$epoch}-{$field['key']}", 'btn', 'btn-sm', 'btn-light']) @attr(['type' => 'button', 'title' => text('admin.settings.rich.bullets'), 'aria-label' => text('admin.settings.rich.bullets')])><i @class([$__VIEW_ID__ . "-e111l312l11r1k31151-{$epoch}-{$field['key']}", 'ri-list-unordered']) @attr(['aria-hidden' => 'true'])></i></button>
                                    <button @class([$__VIEW_ID__ . "-e111l312l11r1k3116-{$epoch}-{$field['key']}", 'btn', 'btn-sm', 'btn-light']) @attr(['type' => 'button', 'title' => text('admin.settings.rich.numbers'), 'aria-label' => text('admin.settings.rich.numbers')])><i @class([$__VIEW_ID__ . "-e111l312l11r1k31161-{$epoch}-{$field['key']}", 'ri-list-ordered']) @attr(['aria-hidden' => 'true'])></i></button>
                                    <span @class([$__VIEW_ID__ . "-e111l312l11r1k3117-{$epoch}-{$field['key']}", 'sa-admin-rich-sep']) @attr(['aria-hidden' => 'true'])></span>
                                    <button @class([$__VIEW_ID__ . "-e111l312l11r1k3118-{$epoch}-{$field['key']}", 'btn', 'btn-sm', 'btn-light']) @attr(['type' => 'button', 'title' => text('admin.settings.rich.link'), 'aria-label' => text('admin.settings.rich.link')])><i @class([$__VIEW_ID__ . "-e111l312l11r1k31181-{$epoch}-{$field['key']}", 'ri-link']) @attr(['aria-hidden' => 'true'])></i></button>
                                    <button @class([$__VIEW_ID__ . "-e111l312l11r1k3119-{$epoch}-{$field['key']}", 'btn', 'btn-sm', 'btn-light']) @attr(['type' => 'button', 'title' => text('admin.settings.rich.unlink'), 'aria-label' => text('admin.settings.rich.unlink')])><i @class([$__VIEW_ID__ . "-e111l312l11r1k31191-{$epoch}-{$field['key']}", 'ri-link-unlink']) @attr(['aria-hidden' => 'true'])></i></button>
                                    <button @class([$__VIEW_ID__ . "-e111l312l11r1k311e10_-{$epoch}-{$field['key']}", 'btn', 'btn-sm', 'btn-light']) @attr(['type' => 'button', 'title' => text('admin.settings.rich.clear'), 'aria-label' => text('admin.settings.rich.clear')])><i @class([$__VIEW_ID__ . "-e111l312l11r1k311e10_1-{$epoch}-{$field['key']}", 'ri-format-clear']) @attr(['aria-hidden' => 'true'])></i></button>
                                </div>
                                <div @class([$__VIEW_ID__ . "-e111l312l11r1k312-{$epoch}-{$field['key']}", 'sa-admin-rich-body', 'form-control']) @attr(['id' => 'setting-'.($field['key']), 'data-rich-body' => $field['key'], 'contenteditable' => 'true', 'role' => 'textbox', 'aria-multiline' => 'true', 'aria-label' => text($field['labelKey']), 'aria-invalid' => ($errors[$field['key']] ?? '') ? 'true' : 'false', 'aria-describedby' => 'hint-'.($field['key']).' error-'.($field['key']), 'data-placeholder' => ($field['placeholderKey'] ? text($field['placeholderKey']) : '')])></div>
                            </div>
                        @elseif($field['type'] === 'textarea')
                            <textarea @class([$__VIEW_ID__ . "-e111l312l11r1k41-{$epoch}-{$field['key']}", 'form-control']) @attr(['id' => 'setting-'.($field['key']), 'placeholder' => $field['inherited'] ? $field['inherited'] : ($field['placeholderKey'] ? text($field['placeholderKey']) : ''), 'name' => $field['key'], 'aria-invalid' => ($errors[$field['key']] ?? '') ? 'true' : 'false', 'rows' => '3', 'maxlength' => $field['maxLength'], 'aria-describedby' => 'hint-'.($field['key']).' error-'.($field['key'])])>{{ $field['value'] }}</textarea>
                        @elseif($field['type'] === 'select')
                            <select @class([$__VIEW_ID__ . "-e111l312l11r1k51-{$epoch}-{$field['key']}", 'form-select']) @attr(['id' => 'setting-'.($field['key']), 'name' => $field['key'], 'aria-invalid' => ($errors[$field['key']] ?? '') ? 'true' : 'false', 'aria-describedby' => 'error-'.($field['key'])])>
                                @foreach($field['options'] as $option)
                                    <option @class([$__VIEW_ID__ . "-e111l312l11r1k51l11-{$epoch}-{$field['key']}-{$loop->index}"]) @attr(['value' => $option['value']]) @selected($option['value'] === $field['value'])>@startMarker('output', "e111l312l11r1k51l11o1-{$epoch}-{$field['key']}-{$loop->index}"){{ $option['label'] }}@endMarker('output', "e111l312l11r1k51l11o1-{$epoch}-{$field['key']}-{$loop->index}")</option>
                                @endforeach
                            </select>
                        @elseif($field['type'] === 'integer')
                            <input @class([$__VIEW_ID__ . "-e111l312l11r1k61-{$epoch}-{$field['key']}", 'form-control']) @attr(['id' => 'setting-'.($field['key']), 'name' => $field['key'], 'aria-invalid' => ($errors[$field['key']] ?? '') ? 'true' : 'false', 'type' => 'number', 'placeholder' => ($field['placeholderKey'] ? text($field['placeholderKey']) : ''), 'step' => '1', 'min' => $field['min'], 'max' => $field['max'], 'value' => $field['value'], 'aria-describedby' => 'hint-'.($field['key']).' error-'.($field['key'])])>
                        @else
                            <input @class([$__VIEW_ID__ . "-e111l312l11r1k71-{$epoch}-{$field['key']}", 'form-control']) @attr(['id' => 'setting-'.($field['key']), 'name' => $field['key'], 'aria-invalid' => ($errors[$field['key']] ?? '') ? 'true' : 'false', 'type' => $field['type'] === 'secret' ? 'password' : 'text', 'autocomplete' => $field['type'] === 'secret' ? 'new-password' : 'off', 'placeholder' => $field['type'] === 'secret' && $field['present'] ? '••••••••' : ($field['inherited'] ? $field['inherited'] : ($field['placeholderKey'] ? text($field['placeholderKey']) : '')), 'inputmode' => $field['type'] === 'url' ? 'url' : 'text', 'maxlength' => $field['maxLength'], 'value' => $field['value'], 'aria-describedby' => 'hint-'.($field['key']).' error-'.($field['key'])])>
                        @endif
                        @endMarker('reactive', "e111l312l11r1-{$epoch}-{$field['key']}")
                        <small @class([$__VIEW_ID__ . "-e111l312l112-{$epoch}-{$field['key']}"]) @attr(['id' => 'hint-'.($field['key'])])>
                            @startMarker('reactive', "e111l312l112r1-{$epoch}-{$field['key']}", ['stateKey' => [], 'type' => 'if'])
                            @if($field['localized'] && !$field['present'] && ($field['inherited'] || $field['value'] !== ''))
                                @startMarker('output', "e111l312l112r1k1o1-{$epoch}-{$field['key']}"){{ text('admin.settings.fallback') }}@endMarker('output', "e111l312l112r1k1o1-{$epoch}-{$field['key']}")
                            @endif
                            @endMarker('reactive', "e111l312l112r1-{$epoch}-{$field['key']}")
                        </small>
                        @startMarker('reactive', "e111l312l11r2-{$epoch}-{$field['key']}", ['stateKey' => ['errors'], 'type' => 'if'])
                        @if($errors[$field['key']] ?? '')
                            <p @class([$__VIEW_ID__ . "-e111l312l11r2k11-{$epoch}-{$field['key']}", 'invalid-feedback', 'd-block', 'sa-admin-field-error']) @attr(['id' => 'error-'.($field['key']), 'role' => 'alert'])>@startMarker('output', "e111l312l11r2k11o1-{$epoch}-{$field['key']}"){{ text($errors[$field['key']]) }}@endMarker('output', "e111l312l11r2k11o1-{$epoch}-{$field['key']}")</p>
                        @endif
                        @endMarker('reactive', "e111l312l11r2-{$epoch}-{$field['key']}")
                    </div>
                @endforeach
                @endMarker('reactive', "e111l312l1-{$epoch}")
                </div>
            </fieldset>
            @endforeach
            @endMarker('reactive', 'e111l3')
            <div @class([$__VIEW_ID__ . '-e1113', 'sa-admin-form-actions'])>
                <button @class([$__VIEW_ID__ . '-e11131', 'btn', 'btn-primary']) @attr(['id' => 'settings-save', 'type' => 'submit']) @disabled(!$canSave)><i @class([$__VIEW_ID__ . '-e111311', 'ri-save-line', 'align-bottom', 'me-1']) @attr(['aria-hidden' => 'true'])></i>@startMarker('output', 'e11131o1'){{ $busy ? text('admin.settings.saving') : text('admin.settings.save') }}@endMarker('output', 'e11131o1')</button>
                <button @class([$__VIEW_ID__ . '-e11132', 'btn', 'btn-light']) @attr(['id' => 'settings-discard', 'type' => 'button']) @disabled($busy || !$dirty)><i @class([$__VIEW_ID__ . '-e111321', 'ri-arrow-go-back-line', 'align-bottom', 'me-1']) @attr(['aria-hidden' => 'true'])></i>{{ text('admin.settings.discard') }}</button>
                <button @class([$__VIEW_ID__ . '-e11133', 'btn', 'btn-light']) @attr(['id' => 'settings-reload', 'type' => 'button']) @disabled($busy || $dirty)><i @class([$__VIEW_ID__ . '-e111331', 'ri-refresh-line', 'align-bottom', 'me-1']) @attr(['aria-hidden' => 'true'])></i>{{ text('admin.settings.reload') }}</button>
            </div>
        </form>
        @startMarker('reactive', 'e11r1', ['stateKey' => ['canUpdate', 'editor'], 'type' => 'if'])
        @if($editor['mailTestEndpoint'] && $canUpdate)
            <form @class([$__VIEW_ID__ . '-e11r1k11', 'sa-admin-mail-test']) @attr(['action' => $editor['mailTestEndpoint'], 'method' => 'post'])>
                <input @class([$__VIEW_ID__ . '-e11r1k111']) @attr(['type' => 'hidden', 'name' => '_token', 'value' => $editor['csrfToken']])>
                <label @class([$__VIEW_ID__ . '-e11r1k112']) @attr(['for' => 'mail-test-recipient'])>{{ text('admin.mail.recipient') }}</label>
                <input @class([$__VIEW_ID__ . '-e11r1k113', 'form-control']) @attr(['id' => 'mail-test-recipient', 'name' => 'recipient', 'type' => 'email', 'autocomplete' => 'email', 'maxlength' => '254', 'required' => true])>
                <button @class([$__VIEW_ID__ . '-e11r1k114', 'btn', 'btn-light']) @attr(['type' => 'submit']) @disabled($dirty || $busy || $mailTestBusy)>@startMarker('output', 'e11r1k114o1'){{ $mailTestBusy ? text('admin.mail.test_sending') : text('admin.mail.test_send') }}@endMarker('output', 'e11r1k114o1')</button>
                @startMarker('reactive', 'e11r1k11r1', ['stateKey' => ['dirty'], 'type' => 'if'])
                @if($dirty)
                    <small @class([$__VIEW_ID__ . '-e11r1k11r1k11'])>{{ text('admin.mail.test_save_first') }}</small>
                @endif
                @endMarker('reactive', 'e11r1k11r1')
            </form>
        @endif
        @endMarker('reactive', 'e11r1')
    </section>
    </div>
    @startMarker('reactive', 'r1', ['stateKey' => ['mediaOpen'], 'type' => 'if'])
    @if($mediaOpen)
        <div @class([$__VIEW_ID__ . '-r1k11', 'sa-admin-media-overlay'])>
            @startMarker('component', 'r1k11c1')
            @include($__base__ . 'components.media-library', ['editor'=> $editor['mediaEditor'], 'picker'=> true, 'imageOnly'=> true, 'onSelect'=> $selectMedia, 'onClose'=> $closeMedia])
            @endMarker('component', 'r1k11c1')
        </div>
    @endif
    @endMarker('reactive', 'r1')
@endWrapper
