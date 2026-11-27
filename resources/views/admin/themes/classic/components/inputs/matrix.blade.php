@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($field =  [], $error =  '', $locked =  false, $onChange =  null, $onMedia =  null, $mediaAvailable =  false)
@wrapper
<div @class([$__VIEW_ID__ . '-e1', 'sa-admin-matrix', 'table-responsive']) @attr(['id' => 'resource-field-'.($field['key']), 'tabindex' => '-1', 'role' => 'group', 'aria-labelledby' => 'resource-label-'.($field['key']), 'aria-describedby' => 'resource-help-'.($field['key']).' resource-error-'.($field['key']), 'aria-invalid' => $error ? 'true' : 'false'])>
            <table @class([$__VIEW_ID__ . '-e11', 'table', 'table-sm', 'align-middle', 'sa-admin-matrix-table'])>
                <thead @class([$__VIEW_ID__ . '-e111'])>
                    <tr @class([$__VIEW_ID__ . '-e1111'])>
                        <th @class([$__VIEW_ID__ . '-e11111', 'sa-admin-matrix-name']) @attr(['scope' => 'col'])>{{ text('admin.matrix.item') }}</th>
                        <th @class([$__VIEW_ID__ . '-e11112', 'sa-admin-matrix-cell']) @attr(['scope' => 'col'])><label @class([$__VIEW_ID__ . '-e111121', 'sa-admin-choice'])><input @class([$__VIEW_ID__ . '-e1111211', 'form-check-input']) @attr(['type' => 'checkbox', 'aria-label' => text('admin.matrix.all')]) @checked($field['matrix']['all']) @disabled($locked || $field['readOnly'])><span @class([$__VIEW_ID__ . '-e1111212'])>{{ text('admin.matrix.all') }}</span></label></th>
                        @startMarker('reactive', 'e1111l1', ['stateKey' => ['field'], 'type' => 'foreach'])
                        @foreach($field['matrix']['headers'] as $header)
                            <th @class([$__VIEW_ID__ . "-e1111l11-{$header['key']}", 'sa-admin-matrix-cell']) @attr(['scope' => 'col'])><label @class([$__VIEW_ID__ . "-e1111l111-{$header['key']}", 'sa-admin-choice'])><input @class([$__VIEW_ID__ . "-e1111l1111-{$header['key']}", 'form-check-input']) @attr(['type' => 'checkbox', 'aria-label' => ($header['label'] ?? '') ? $header['label'] : text($header['labelKey'])]) @checked($header['all']) @disabled($locked || $field['readOnly'] || !$header['any'])><span @class([$__VIEW_ID__ . "-e1111l1112-{$header['key']}"])>@startMarker('output', "e1111l1112o1-{$header['key']}"){{ ($header['label'] ?? '') ? $header['label'] : text($header['labelKey']) }}@endMarker('output', "e1111l1112o1-{$header['key']}")</span></label></th>
                        @endforeach
                        @endMarker('reactive', 'e1111l1')
                    </tr>
                </thead>
                <tbody @class([$__VIEW_ID__ . '-e112'])>
                    @startMarker('reactive', 'e112l1', ['stateKey' => ['field'], 'type' => 'foreach'])
                    @foreach($field['matrix']['rows'] as $row)
                        <tr @class([$__VIEW_ID__ . "-e112l11-{$row['key']}", 'sa-admin-matrix-row', 'sa-admin-matrix-'.($row['kind']), 'sa-admin-matrix-depth-'.($row['depth'])])>
                            <th @class([$__VIEW_ID__ . "-e112l111-{$row['key']}", 'sa-admin-matrix-name']) @attr(['scope' => 'row'])>@startMarker('output', "e112l111o1-{$row['key']}"){{ ($row['label'] ?? '') ? $row['label'] : text($row['labelKey']) }}@endMarker('output', "e112l111o1-{$row['key']}")</th>
                            <td @class([$__VIEW_ID__ . "-e112l112-{$row['key']}", 'sa-admin-matrix-cell'])><input @class([$__VIEW_ID__ . "-e112l1121-{$row['key']}", 'form-check-input']) @attr(['type' => 'checkbox', 'aria-label' => text('admin.matrix.all')]) @checked($row['all']) @disabled($locked || $field['readOnly'] || !$row['any'])></td>
                            @foreach($row['cells'] as $cell)
                                <td @class([$__VIEW_ID__ . "-e112l11l11-{$row['key']}-{$loop->index}", 'sa-admin-matrix-cell'])>
@startMarker('reactive', "e112l11l11r1-{$row['key']}-{$loop->index}", ['stateKey' => [], 'type' => 'if'])
@if($cell['enabled'])
<input @class([$__VIEW_ID__ . "-e112l11l11r1k11-{$row['key']}-{$loop->index}", 'form-check-input']) @attr(['type' => 'checkbox']) @checked($cell['all']) @disabled($locked || $field['readOnly'])>
@endif
@endMarker('reactive', "e112l11l11r1-{$row['key']}-{$loop->index}")
</td>
                            @endforeach
                        </tr>
                    @endforeach
                    @endMarker('reactive', 'e112l1')
                </tbody>
            </table>
        </div>
@endWrapper
