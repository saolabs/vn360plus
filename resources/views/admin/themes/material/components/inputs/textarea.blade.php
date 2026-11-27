@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($field =  [], $error =  '', $locked =  false, $onChange =  null, $onMedia =  null, $mediaAvailable =  false)
@wrapper
@startMarker('reactive', 'r1', ['stateKey' => ['field'], 'type' => 'if'])
@if($field['type'] === 'markdown' || $field['type'] === 'richtext')
            <div @class([$__VIEW_ID__ . '-r1k11', 'sa-admin-editor-toolbar']) @attr(['role' => 'toolbar', 'aria-label' => text('admin.input.formatting')])>
                @startMarker('reactive', 'r1k11l1', ['stateKey' => ['field'], 'type' => 'foreach'])
                @foreach($field['commands'] ?? [] as $command)
                    <button @class([$__VIEW_ID__ . "-r1k11l11-{$loop->index}", 'btn', 'btn-light', 'btn-sm']) @attr(['type' => 'button']) @disabled($locked || $field['readOnly'])>@startMarker('output', "r1k11l11o1-{$loop->index}"){{ text($command['labelKey']) }}@endMarker('output', "r1k11l11o1-{$loop->index}")</button>
                @endforeach
                @endMarker('reactive', 'r1k11l1')
            </div>
        @elseif($field['type'] === 'json')
            <div @class([$__VIEW_ID__ . '-r1k21', 'sa-admin-editor-toolbar'])><button @class([$__VIEW_ID__ . '-r1k211', 'btn', 'btn-light', 'btn-sm']) @attr(['type' => 'button']) @disabled($locked || $field['readOnly'])>{{ text('admin.input.format_json') }}</button></div>
        @endif
        @endMarker('reactive', 'r1')
        <textarea @class([$__VIEW_ID__ . '-e1', 'form-control', ($field['type'] === 'textarea' ? '' : 'sa-admin-code-input')]) @attr(['id' => 'resource-field-'.($field['key']), 'name' => $field['key'], 'rows' => $field['rows'] ?? 6, 'maxlength' => $field['maxLength'], 'placeholder' => ($field['placeholderKey'] ?? '') ? text($field['placeholderKey']) : '', 'aria-invalid' => $error ? 'true' : 'false', 'aria-describedby' => 'resource-help-'.($field['key']).' resource-error-'.($field['key'])]) @disabled($locked || $field['readOnly']) @required($field['required'])>{{ $field['value'] }}</textarea>
        @startMarker('reactive', 'r2', ['stateKey' => ['field'], 'type' => 'if'])
        @if($field['type'] === 'richtext')
<small @class([$__VIEW_ID__ . '-r2k11'])>{{ text('admin.input.html_hint') }}</small>
@endif
@endMarker('reactive', 'r2')
@endWrapper
