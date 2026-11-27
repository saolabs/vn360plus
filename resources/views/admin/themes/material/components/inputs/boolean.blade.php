@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($field =  [], $error =  '', $locked =  false, $onChange =  null, $onMedia =  null, $mediaAvailable =  false)
@wrapper
<div @class([$__VIEW_ID__ . '-e1', 'form-check', 'sa-admin-input-check', (($field['template'] ?? '') === 'switch' ? 'sa-admin-input-switch' : '')])>
            <input @class([$__VIEW_ID__ . '-e11', 'form-check-input']) @attr(['id' => 'resource-field-'.($field['key']), 'name' => $field['key'], 'type' => 'checkbox', 'role' => ($field['template'] ?? '') === 'switch' ? 'switch' : 'checkbox', 'aria-invalid' => $error ? 'true' : 'false', 'aria-describedby' => 'resource-help-'.($field['key']).' resource-error-'.($field['key'])]) @checked($field['value']) @disabled($locked || $field['readOnly'])>
        </div>
@endWrapper
