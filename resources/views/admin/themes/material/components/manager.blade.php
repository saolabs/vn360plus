@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($resource =  [])
@useState($data, $resource)
@useState($fields, $resource['fields'] ?? [])
@useState($rows, $resource['rows'] ?? [])
@useState($fieldEpoch, 0)
@useState($busy, false)
@useState($dirty, false)
@useState($canSave, false)
@useState($errors, [])
@useState($selectedCount, 0)
@useState($allSelected, false)
@useState($canTrash, false)
@useState($canRestore, false)
@useState($locked, false)
@useState($canSelect, $resource['selectable'] ?? false)
@useState($partiallySelected, false)
@useState($filtersOpen, false)
@useState($sections, $resource['groups'] ?? [])
@useState($activeSection, $resource['firstSection'] ?? 'main')
@useState($mediaOpen, false)
@useState($imageOnly, false)
@wrapper
<div @class([$__VIEW_ID__ . '-e1', 'sa-admin-resource-manager']) @attr(['aria-busy' => $busy ? 'true' : 'false'])>
        @startMarker('reactive', 'e1r1', ['stateKey' => ['data'], 'type' => 'if'])
        @if($data['mode'] === 'list')
            <section @class([$__VIEW_ID__ . '-e1r1k11', 'card', 'sa-admin-card']) @attr(['aria-label' => text('admin.resource.records')])>
            <div @class([$__VIEW_ID__ . '-e1r1k111', 'sa-admin-resource-toolbar'])>
                <nav @class([$__VIEW_ID__ . '-e1r1k1111', 'sa-admin-settings-tabs']) @attr(['aria-label' => text('admin.resource.status')])>
                    <a @class([$__VIEW_ID__ . '-e1r1k11111']) @attr(['href' => $data['activeUrl'], 'aria-current' => $data['status'] === 'active' ? 'page' : 'false'])>@startMarker('output', 'e1r1k11111o1'){{ text('admin.resource.active') }}@endMarker('output', 'e1r1k11111o1') (@startMarker('output', 'e1r1k11111o2'){{ $data['counts']['active'] }}@endMarker('output', 'e1r1k11111o2'))</a>
                    @startMarker('reactive', 'e1r1k1111r1', ['stateKey' => ['data'], 'type' => 'if'])
                    @if($data['trashUrl'])
                        <a @class([$__VIEW_ID__ . '-e1r1k1111r1k11']) @attr(['href' => $data['trashUrl'], 'aria-current' => $data['status'] === 'trash' ? 'page' : 'false'])>@startMarker('output', 'e1r1k1111r1k11o1'){{ text('admin.resource.trashed') }}@endMarker('output', 'e1r1k1111r1k11o1') (@startMarker('output', 'e1r1k1111r1k11o2'){{ $data['counts']['trash'] }}@endMarker('output', 'e1r1k1111r1k11o2'))</a>
                    @endif
                    @endMarker('reactive', 'e1r1k1111r1')
                </nav>
                @startMarker('reactive', 'e1r1k111r1', ['stateKey' => ['data'], 'type' => 'if'])
                @if($data['createUrl'])
                    <a @class([$__VIEW_ID__ . '-e1r1k111r1k11', 'btn', 'btn-success', 'btn-sm', 'btn-icon', 'sa-admin-resource-primary', 'sa-admin-icon-action']) @attr(['href' => $data['createUrl'], 'title' => text('admin.resource.create'), 'aria-label' => text('admin.resource.create')])><svg @class([$__VIEW_ID__ . '-e1r1k111r1k111']) @attr(['viewBox' => '0 0 24 24', 'fill' => 'none', 'stroke' => 'currentColor', 'stroke-width' => '1.8', 'aria-hidden' => 'true'])><path @class([$__VIEW_ID__ . '-e1r1k111r1k1111']) @attr(['d' => 'M12 5v14M5 12h14']) /></svg></a>
                @endif
                @endMarker('reactive', 'e1r1k111r1')
            </div>
                @startMarker('reactive', 'e1r1k11r1', ['stateKey' => ['data'], 'type' => 'if'])
                @if($data['listing']['total'] === 0 && !($data['listing']['filtered'] ?? false) && $data['listing']['q'] === '')
                    <div @class([$__VIEW_ID__ . '-e1r1k11r1k11', 'sa-admin-resource-empty', 'sa-admin-resource-blank'])>
                        <svg @class([$__VIEW_ID__ . '-e1r1k11r1k111']) @attr(['viewBox' => '0 0 24 24', 'fill' => 'none', 'stroke' => 'currentColor', 'stroke-width' => '1.5', 'aria-hidden' => 'true'])><path @class([$__VIEW_ID__ . '-e1r1k11r1k1111']) @attr(['d' => 'M4 5h16v14H4zM4 14h4l2 3h4l2-3h4']) /></svg>
                        <strong @class([$__VIEW_ID__ . '-e1r1k11r1k112'])>@startMarker('output', 'e1r1k11r1k112o1'){{ $data['status'] === 'trash' ? text('admin.resource.trash_empty') : text('admin.resource.empty') }}@endMarker('output', 'e1r1k11r1k112o1')</strong>
                        @startMarker('reactive', 'e1r1k11r1k11r1', ['stateKey' => ['data'], 'type' => 'if'])
                        @if($data['createUrl'] && $data['status'] !== 'trash')
<a @class([$__VIEW_ID__ . '-e1r1k11r1k11r1k11', 'btn', 'btn-success', 'btn-sm']) @attr(['href' => $data['createUrl']])>@startMarker('output', 'e1r1k11r1k11r1k11o1'){{ text('admin.resource.create') }}@endMarker('output', 'e1r1k11r1k11r1k11o1')</a>
@endif
@endMarker('reactive', 'e1r1k11r1k11r1')
                    </div>
                @else
                <form @class([$__VIEW_ID__ . '-e1r1k11r1k21', 'sa-admin-list-filters', 'sa-admin-resource-filters']) @attr(['action' => $data['listing']['action'], 'method' => 'get'])>
                    <input @class([$__VIEW_ID__ . '-e1r1k11r1k211']) @attr(['type' => 'hidden', 'name' => 'status', 'value' => $data['status']])>
                    <input @class([$__VIEW_ID__ . '-e1r1k11r1k212']) @attr(['type' => 'hidden', 'name' => 'locale', 'value' => $data['listing']['locale']])>
                    <div @class([$__VIEW_ID__ . '-e1r1k11r1k213', 'sa-admin-filter-field', 'sa-admin-filter-search'])><label @class([$__VIEW_ID__ . '-e1r1k11r1k2131', 'visually-hidden', 'sa-admin-visually-hidden']) @attr(['for' => 'managed-search'])>@startMarker('output', 'e1r1k11r1k2131o1'){{ text('admin.resource.search') }}@endMarker('output', 'e1r1k11r1k2131o1')</label>
                    <input @class([$__VIEW_ID__ . '-e1r1k11r1k2132', 'form-control']) @attr(['id' => 'managed-search', 'name' => 'q', 'type' => 'search', 'maxlength' => '100', 'value' => $data['listing']['q'], 'placeholder' => text('admin.resource.search_placeholder')]) @disabled($busy)></div>
                    <div @class([$__VIEW_ID__ . '-e1r1k11r1k214', 'sa-admin-resource-filter-options', ($filtersOpen ? 'is-open' : '')]) @attr(['id' => 'managed-filter-options'])>
                    @startMarker('reactive', 'e1r1k11r1k214r1', ['stateKey' => ['data'], 'type' => 'if'])
                    @if(count(($data['listing']['searchOptions'] ?? [])) > 1)
                        <div @class([$__VIEW_ID__ . '-e1r1k11r1k214r1k11', 'sa-admin-filter-field'])><label @class([$__VIEW_ID__ . '-e1r1k11r1k214r1k111', 'visually-hidden', 'sa-admin-visually-hidden']) @attr(['for' => 'managed-search-by'])>@startMarker('output', 'e1r1k11r1k214r1k111o1'){{ text('admin.resource.search_by') }}@endMarker('output', 'e1r1k11r1k214r1k111o1')</label>
                            <select @class([$__VIEW_ID__ . '-e1r1k11r1k214r1k112', 'form-select']) @attr(['id' => 'managed-search-by', 'name' => 'search_by']) @disabled($busy)>
                                <option @class([$__VIEW_ID__ . '-e1r1k11r1k214r1k1121']) @attr(['value' => '']) @selected(($data['listing']['searchBy'] ?? '') === '')>@startMarker('output', 'e1r1k11r1k214r1k1121o1'){{ text('admin.resource.search_all') }}@endMarker('output', 'e1r1k11r1k214r1k1121o1')</option>
                                @startMarker('reactive', 'e1r1k11r1k214r1k112l1', ['stateKey' => ['data'], 'type' => 'foreach'])
                                @foreach($data['listing']['searchOptions'] as $option)
                                    <option @class([$__VIEW_ID__ . "-e1r1k11r1k214r1k112l11-{$loop->index}"]) @attr(['value' => $option['key']]) @selected($option['key'] === $data['listing']['searchBy'])>@startMarker('output', "e1r1k11r1k214r1k112l11o1-{$loop->index}"){{ text($option['labelKey']) }}@endMarker('output', "e1r1k11r1k214r1k112l11o1-{$loop->index}")</option>
                                @endforeach
                                @endMarker('reactive', 'e1r1k11r1k214r1k112l1')
                            </select>
                        </div>
                    @endif
                    @endMarker('reactive', 'e1r1k11r1k214r1')
                    <div @class([$__VIEW_ID__ . '-e1r1k11r1k2141', 'sa-admin-filter-field'])><label @class([$__VIEW_ID__ . '-e1r1k11r1k21411', 'visually-hidden', 'sa-admin-visually-hidden']) @attr(['for' => 'managed-sort'])>@startMarker('output', 'e1r1k11r1k21411o1'){{ text('admin.resource.sort') }}@endMarker('output', 'e1r1k11r1k21411o1')</label>
                    <select @class([$__VIEW_ID__ . '-e1r1k11r1k21412', 'form-select']) @attr(['id' => 'managed-sort', 'name' => 'sort', 'title' => text('admin.resource.sort')]) @disabled($busy)>
                        @startMarker('reactive', 'e1r1k11r1k21412l1', ['stateKey' => ['data'], 'type' => 'foreach'])
                        @foreach($data['listing']['sortOptions'] as $option)
                            <option @class([$__VIEW_ID__ . "-e1r1k11r1k21412l11-{$loop->index}"]) @attr(['value' => $option['key']]) @selected($option['key'] === $data['listing']['sort'])>@startMarker('output', "e1r1k11r1k21412l11o1-{$loop->index}"){{ text($option['labelKey']) }}@endMarker('output', "e1r1k11r1k21412l11o1-{$loop->index}")</option>
                        @endforeach
                        @endMarker('reactive', 'e1r1k11r1k21412l1')
                    </select>
                    </div>
                    <div @class([$__VIEW_ID__ . '-e1r1k11r1k2142', 'sa-admin-filter-field'])><label @class([$__VIEW_ID__ . '-e1r1k11r1k21421', 'visually-hidden', 'sa-admin-visually-hidden']) @attr(['for' => 'managed-direction'])>@startMarker('output', 'e1r1k11r1k21421o1'){{ text('admin.resource.direction') }}@endMarker('output', 'e1r1k11r1k21421o1')</label>
                    <select @class([$__VIEW_ID__ . '-e1r1k11r1k21422', 'form-select']) @attr(['id' => 'managed-direction', 'name' => 'direction', 'title' => text('admin.resource.direction')]) @disabled($busy)>
                        <option @class([$__VIEW_ID__ . '-e1r1k11r1k214221']) @attr(['value' => 'asc']) @selected($data['listing']['direction'] === 'asc')>@startMarker('output', 'e1r1k11r1k214221o1'){{ text('admin.resource.ascending') }}@endMarker('output', 'e1r1k11r1k214221o1')</option>
                        <option @class([$__VIEW_ID__ . '-e1r1k11r1k214222']) @attr(['value' => 'desc']) @selected($data['listing']['direction'] === 'desc')>@startMarker('output', 'e1r1k11r1k214222o1'){{ text('admin.resource.descending') }}@endMarker('output', 'e1r1k11r1k214222o1')</option>
                    </select>
                    </div>
                    <div @class([$__VIEW_ID__ . '-e1r1k11r1k2143', 'sa-admin-filter-field', 'sa-admin-filter-size'])><label @class([$__VIEW_ID__ . '-e1r1k11r1k21431', 'visually-hidden', 'sa-admin-visually-hidden']) @attr(['for' => 'managed-size'])>@startMarker('output', 'e1r1k11r1k21431o1'){{ text('admin.resource.per_page') }}@endMarker('output', 'e1r1k11r1k21431o1')</label>
                    <select @class([$__VIEW_ID__ . '-e1r1k11r1k21432', 'form-select']) @attr(['id' => 'managed-size', 'name' => 'per_page', 'title' => text('admin.resource.per_page')]) @disabled($busy)>
                        @foreach([10, 25, 50] as $size)
                            <option @class([$__VIEW_ID__ . "-e1r1k11r1k21432l11-{$loop->index}"]) @attr(['value' => $size]) @selected($size === $data['listing']['perPage'])>@startMarker('output', "e1r1k11r1k21432l11o1-{$loop->index}"){{ $size }}@endMarker('output', "e1r1k11r1k21432l11o1-{$loop->index}") / @startMarker('output', "e1r1k11r1k21432l11o2-{$loop->index}"){{ text('admin.resource.page_short') }}@endMarker('output', "e1r1k11r1k21432l11o2-{$loop->index}")</option>
                        @endforeach
                    </select>
                    </div>
                    </div>
                    <div @class([$__VIEW_ID__ . '-e1r1k11r1k215', 'sa-admin-filter-actions'])>
                        <button @class([$__VIEW_ID__ . '-e1r1k11r1k2151', 'btn', 'btn-sm', 'btn-light', 'btn-icon', 'sa-admin-icon-action']) @attr(['type' => 'submit', 'title' => text('admin.resource.apply'), 'aria-label' => text('admin.resource.apply')]) @disabled($busy)><svg @class([$__VIEW_ID__ . '-e1r1k11r1k21511']) @attr(['viewBox' => '0 0 24 24', 'fill' => 'none', 'stroke' => 'currentColor', 'stroke-width' => '1.8', 'aria-hidden' => 'true'])><circle @class([$__VIEW_ID__ . '-e1r1k11r1k215111']) @attr(['cx' => '10.5', 'cy' => '10.5', 'r' => '6.5']) /><path @class([$__VIEW_ID__ . '-e1r1k11r1k215112']) @attr(['d' => 'm16 16 5 5']) /></svg></button>
                        <button @class([$__VIEW_ID__ . '-e1r1k11r1k2152', 'btn', 'btn-sm', 'btn-light', 'btn-icon', 'sa-admin-icon-action']) @attr(['type' => 'button', 'title' => text('admin.resource.reload'), 'aria-label' => text('admin.resource.reload')]) @disabled($busy)><svg @class([$__VIEW_ID__ . '-e1r1k11r1k21521']) @attr(['viewBox' => '0 0 24 24', 'fill' => 'none', 'stroke' => 'currentColor', 'stroke-width' => '1.8', 'aria-hidden' => 'true'])><path @class([$__VIEW_ID__ . '-e1r1k11r1k215211']) @attr(['d' => 'M20 7v5h-5M4 17v-5h5M5 8a8 8 0 0 1 13-3l2 3M19 16a8 8 0 0 1-13 3l-2-3']) /></svg></button>
                        @startMarker('reactive', 'e1r1k11r1k215r1', ['stateKey' => ['data'], 'type' => 'if'])
                        @if($data['listing']['filtered'] ?? false)
<a @class([$__VIEW_ID__ . '-e1r1k11r1k215r1k11', 'btn', 'btn-sm', 'btn-light', 'btn-icon', 'sa-admin-icon-action']) @attr(['href' => $data['resetUrl'], 'title' => text('admin.resource.reset_filters'), 'aria-label' => text('admin.resource.reset_filters')])><svg @class([$__VIEW_ID__ . '-e1r1k11r1k215r1k111']) @attr(['viewBox' => '0 0 24 24', 'fill' => 'none', 'stroke' => 'currentColor', 'stroke-width' => '1.8', 'aria-hidden' => 'true'])><path @class([$__VIEW_ID__ . '-e1r1k11r1k215r1k1111']) @attr(['d' => 'm6 6 12 12M6 18 18 6']) /></svg></a>
@endif
@endMarker('reactive', 'e1r1k11r1k215r1')
                    </div>
                    <button @class([$__VIEW_ID__ . '-e1r1k11r1k216', 'sa-admin-filter-toggle']) @attr(['type' => 'button', 'aria-controls' => 'managed-filter-options', 'aria-expanded' => $filtersOpen ? 'true' : 'false'])>@startMarker('output', 'e1r1k11r1k216o1'){{ text('admin.resource.filters') }}@endMarker('output', 'e1r1k11r1k216o1') <span @class([$__VIEW_ID__ . '-e1r1k11r1k2161']) @attr(['aria-hidden' => 'true'])>@startMarker('output', 'e1r1k11r1k2161o1'){{ $filtersOpen ? '−' : '+' }}@endMarker('output', 'e1r1k11r1k2161o1')</span></button>
                </form>
                <div @class([$__VIEW_ID__ . '-e1r1k11r1k22', 'table-responsive', 'sa-admin-table-scroll'])>
                    <table @class([$__VIEW_ID__ . '-e1r1k11r1k221', 'table', 'table-hover', 'align-middle', 'mb-0', 'sa-admin-table'])>
                        <thead @class([$__VIEW_ID__ . '-e1r1k11r1k2211'])><tr @class([$__VIEW_ID__ . '-e1r1k11r1k22111'])>
                            @startMarker('reactive', 'e1r1k11r1k22111r1', ['stateKey' => ['canSelect'], 'type' => 'if'])
                            @if($canSelect)
<th @class([$__VIEW_ID__ . '-e1r1k11r1k22111r1k11', 'sa-admin-select-cell']) @attr(['scope' => 'col'])><input @class([$__VIEW_ID__ . '-e1r1k11r1k22111r1k111', 'form-check-input']) @attr(['type' => 'checkbox', 'aria-label' => text('admin.resource.select_page'), 'aria-checked' => $partiallySelected ? 'mixed' : ($allSelected ? 'true' : 'false')]) @checked($allSelected) @disabled($locked)></th>
@endif
@endMarker('reactive', 'e1r1k11r1k22111r1')
                            @startMarker('reactive', 'e1r1k11r1k22111l2', ['stateKey' => ['data'], 'type' => 'foreach'])
                            @foreach($data['columns'] as $column)
                                <th @class([$__VIEW_ID__ . "-e1r1k11r1k22111l21-{$column['key']}"]) @attr(['scope' => 'col', 'aria-sort' => $column['key'] === $data['listing']['sort'] ? ($data['listing']['direction'] === 'asc' ? 'ascending' : 'descending') : 'none'])>
                                    @startMarker('reactive', "e1r1k11r1k22111l21r1-{$column['key']}", ['stateKey' => [], 'type' => 'if'])
                                    @if($column['sortUrl'] ?? '')
                                        <a @class([$__VIEW_ID__ . "-e1r1k11r1k22111l21r1k11-{$column['key']}", 'sa-admin-sort-link']) @attr(['href' => $column['sortUrl']])>@startMarker('output', "e1r1k11r1k22111l21r1k11o1-{$column['key']}"){{ text($column['labelKey']) }}@endMarker('output', "e1r1k11r1k22111l21r1k11o1-{$column['key']}")<span @class([$__VIEW_ID__ . "-e1r1k11r1k22111l21r1k111-{$column['key']}"]) @attr(['aria-hidden' => 'true'])>@startMarker('output', "e1r1k11r1k22111l21r1k111o1-{$column['key']}"){{ $column['key'] === $data['listing']['sort'] ? ($data['listing']['direction'] === 'asc' ? '↑' : '↓') : '↕' }}@endMarker('output', "e1r1k11r1k22111l21r1k111o1-{$column['key']}")</span></a>
                                    @else
@startMarker('output', "e1r1k11r1k22111l21r1k2o1-{$column['key']}"){{ text($column['labelKey']) }}@endMarker('output', "e1r1k11r1k22111l21r1k2o1-{$column['key']}")
@endif
@endMarker('reactive', "e1r1k11r1k22111l21r1-{$column['key']}")
                                </th>
                            @endforeach
                            @endMarker('reactive', 'e1r1k11r1k22111l2')
                            <th @class([$__VIEW_ID__ . '-e1r1k11r1k221111']) @attr(['scope' => 'col'])>@startMarker('output', 'e1r1k11r1k221111o1'){{ text('admin.resource.actions') }}@endMarker('output', 'e1r1k11r1k221111o1')</th>
                        </tr></thead>
                        <tbody @class([$__VIEW_ID__ . '-e1r1k11r1k2212'])>
                            @startMarker('reactive', 'e1r1k11r1k2212l1', ['stateKey' => ['rows'], 'type' => 'foreach'])
                            @foreach($rows as $row)
                                <tr @class([$__VIEW_ID__ . "-e1r1k11r1k2212l11-{$row['id']}", (($row['selected'] ?? false) ? 'is-selected' : '')])>
                                    @startMarker('reactive', "e1r1k11r1k2212l11r1-{$row['id']}", ['stateKey' => ['canSelect'], 'type' => 'if'])
                                    @if($canSelect)
<td @class([$__VIEW_ID__ . "-e1r1k11r1k2212l11r1k11-{$row['id']}", 'sa-admin-select-cell'])><input @class([$__VIEW_ID__ . "-e1r1k11r1k2212l11r1k111-{$row['id']}", 'form-check-input']) @attr(['type' => 'checkbox', 'aria-label' => text('admin.resource.select_record')]) @checked(($row['selected'] ?? false) ?? false) @disabled($locked || !$row['selectable'])></td>
@endif
@endMarker('reactive', "e1r1k11r1k2212l11r1-{$row['id']}")
                                    @startMarker('reactive', "e1r1k11r1k2212l11l2-{$row['id']}", ['stateKey' => ['data'], 'type' => 'foreach'])
                                    @foreach($data['columns'] as $column)
                                        <td @class([$__VIEW_ID__ . "-e1r1k11r1k2212l11l21-{$row['id']}-{$column['key']}"]) @attr(['data-column' => $column['key']])>
                                            @startMarker('reactive', "e1r1k11r1k2212l11l21r1-{$row['id']}-{$column['key']}", ['stateKey' => [], 'type' => 'if'])
                                            @if(($column['renderer'] ?? 'text') === 'image')
                                                @startMarker('reactive', "e1r1k11r1k2212l11l21r1k1r1-{$row['id']}-{$column['key']}", ['stateKey' => [], 'type' => 'if'])
                                                @if($row['values'][$column['key']] !== '')
<img @class([$__VIEW_ID__ . "-e1r1k11r1k2212l11l21r1k1r1k11-{$row['id']}-{$column['key']}", 'sa-admin-cell-image']) @attr(['src' => $row['values'][$column['key']], 'alt' => text($column['labelKey']), 'loading' => 'lazy'])>
@endif
@endMarker('reactive', "e1r1k11r1k2212l11l21r1k1r1-{$row['id']}-{$column['key']}")
                                            @elseif(($column['renderer'] ?? 'text') === 'link')
                                                @startMarker('reactive', "e1r1k11r1k2212l11l21r1k2r1-{$row['id']}-{$column['key']}", ['stateKey' => [], 'type' => 'if'])
                                                @if($row['values'][$column['key']] !== '')
<a @class([$__VIEW_ID__ . "-e1r1k11r1k2212l11l21r1k2r1k11-{$row['id']}-{$column['key']}"]) @attr(['href' => $row['values'][$column['key']], 'rel' => 'noopener noreferrer'])>@startMarker('output', "e1r1k11r1k2212l11l21r1k2r1k11o1-{$row['id']}-{$column['key']}"){{ $row['values'][$column['key']] }}@endMarker('output', "e1r1k11r1k2212l11l21r1k2r1k11o1-{$row['id']}-{$column['key']}")</a>
@endif
@endMarker('reactive', "e1r1k11r1k2212l11l21r1k2r1-{$row['id']}-{$column['key']}")
                                            @elseif(($column['renderer'] ?? 'text') === 'boolean')
                                                <span @class([$__VIEW_ID__ . "-e1r1k11r1k2212l11l21r1k31-{$row['id']}-{$column['key']}", 'sa-admin-badge'])>@startMarker('output', "e1r1k11r1k2212l11l21r1k31o1-{$row['id']}-{$column['key']}"){{ $row['values'][$column['key']] === '1' ? text('admin.input.yes') : text('admin.input.no') }}@endMarker('output', "e1r1k11r1k2212l11l21r1k31o1-{$row['id']}-{$column['key']}")</span>
                                            @elseif(($column['view'] ?? '') !== '')
                                                @startMarker('component', "e1r1k11r1k2212l11l21r1k4c1-{$row['id']}-{$column['key']}")
                                                @include($column['view'], ['value'=> $row['values'][$column['key']], 'row'=> $row, 'column'=> $column])
                                                @endMarker('component', "e1r1k11r1k2212l11l21r1k4c1-{$row['id']}-{$column['key']}")
                                            @elseif(($column['renderer'] ?? 'text') === 'badge')
<span @class([$__VIEW_ID__ . "-e1r1k11r1k2212l11l21r1k51-{$row['id']}-{$column['key']}", 'sa-admin-badge'])>@startMarker('output', "e1r1k11r1k2212l11l21r1k51o1-{$row['id']}-{$column['key']}"){{ $row['values'][$column['key']] }}@endMarker('output', "e1r1k11r1k2212l11l21r1k51o1-{$row['id']}-{$column['key']}")</span>
                                            @else
<span @class([$__VIEW_ID__ . "-e1r1k11r1k2212l11l21r1k61-{$row['id']}-{$column['key']}"])>@startMarker('output', "e1r1k11r1k2212l11l21r1k61o1-{$row['id']}-{$column['key']}"){{ $row['values'][$column['key']] }}@endMarker('output', "e1r1k11r1k2212l11l21r1k61o1-{$row['id']}-{$column['key']}")</span>
@endif
@endMarker('reactive', "e1r1k11r1k2212l11l21r1-{$row['id']}-{$column['key']}")
                                        </td>
                                    @endforeach
                                    @endMarker('reactive', "e1r1k11r1k2212l11l2-{$row['id']}")
                                    <td @class([$__VIEW_ID__ . "-e1r1k11r1k2212l111-{$row['id']}"])><div @class([$__VIEW_ID__ . "-e1r1k11r1k2212l1111-{$row['id']}", 'sa-admin-resource-actions'])>
                                        @foreach($row['actions'] as $action)
                                            @startMarker('reactive', "e1r1k11r1k2212l1111l1r1-{$row['id']}-{$action['operation']}", ['stateKey' => [], 'type' => 'if'])
                                            @if($action['operation'] === 'edit')
                                                <a @class([$__VIEW_ID__ . "-e1r1k11r1k2212l1111l1r1k11-{$row['id']}-{$action['operation']}", 'btn btn-sm btn-icon sa-admin-icon-action', 'btn-ghost-info'=> $action['labelKey'] === 'admin.resource.view', 'btn-ghost-success'=> $action['labelKey'] !== 'admin.resource.view']) @attr(['href' => $action['url'], 'title' => text($action['labelKey']), 'aria-label' => text($action['labelKey'])])><svg @class([$__VIEW_ID__ . "-e1r1k11r1k2212l1111l1r1k111-{$row['id']}-{$action['operation']}"]) @attr(['viewBox' => '0 0 24 24', 'fill' => 'none', 'stroke' => 'currentColor', 'stroke-width' => '1.8', 'aria-hidden' => 'true'])><path @class([$__VIEW_ID__ . "-e1r1k11r1k2212l1111l1r1k1111-{$row['id']}-{$action['operation']}"]) @attr(['d' => $action['labelKey'] === 'admin.resource.view' ? 'M2 12s3-7 10-7 10 7 10 7-3 7-10 7S2 12 2 12Zm10-3a3 3 0 1 0 0 6 3 3 0 0 0 0-6' : 'm15 5 4 4M4 20l4-1L20 7a2.8 2.8 0 0 0-4-4L4 15z']) /></svg></a>
                                            @else
                                                <button @class([$__VIEW_ID__ . "-e1r1k11r1k2212l1111l1r1k21-{$row['id']}-{$action['operation']}", 'btn btn-sm btn-icon sa-admin-icon-action', 'btn-ghost-success'=> $action['operation'] === 'restore', 'btn-ghost-danger'=> $action['operation'] !== 'restore']) @attr(['type' => 'button', 'title' => text($action['labelKey']), 'aria-label' => text($action['labelKey']), 'data-resource-operation' => $action['operation'], 'data-resource-id' => $row['id']]) @disabled($locked)><svg @class([$__VIEW_ID__ . "-e1r1k11r1k2212l1111l1r1k211-{$row['id']}-{$action['operation']}"]) @attr(['viewBox' => '0 0 24 24', 'fill' => 'none', 'stroke' => 'currentColor', 'stroke-width' => '1.8', 'aria-hidden' => 'true'])><path @class([$__VIEW_ID__ . "-e1r1k11r1k2212l1111l1r1k2111-{$row['id']}-{$action['operation']}"]) @attr(['d' => $action['operation'] === 'restore' ? 'M4 4v6h6M4 10a8 8 0 1 1 0 5' : 'M3 6h18M9 6V3h6v3M5 6l1 15h12l1-15M10 10v7M14 10v7']) /></svg></button>
                                            @endif
                                            @endMarker('reactive', "e1r1k11r1k2212l1111l1r1-{$row['id']}-{$action['operation']}")
                                        @endforeach
                                    </div></td>
                                </tr>
                            @endforeach
                            @endMarker('reactive', 'e1r1k11r1k2212l1')
                        </tbody>
                    </table>
                    @startMarker('reactive', 'e1r1k11r1k22r1', ['stateKey' => ['rows'], 'type' => 'if'])
                    @if(count($rows) === 0)
                        <div @class([$__VIEW_ID__ . '-e1r1k11r1k22r1k11', 'sa-admin-resource-empty'])>
                            <svg @class([$__VIEW_ID__ . '-e1r1k11r1k22r1k111']) @attr(['viewBox' => '0 0 24 24', 'fill' => 'none', 'stroke' => 'currentColor', 'stroke-width' => '1.5', 'aria-hidden' => 'true'])><path @class([$__VIEW_ID__ . '-e1r1k11r1k22r1k1111']) @attr(['d' => 'M4 5h16v14H4zM4 14h4l2 3h4l2-3h4']) /></svg>
                            <strong @class([$__VIEW_ID__ . '-e1r1k11r1k22r1k112'])>@startMarker('output', 'e1r1k11r1k22r1k112o1'){{ $data['listing']['q'] !== '' ? text('admin.resource.no_results') : ($data['status'] === 'trash' ? text('admin.resource.trash_empty') : text('admin.resource.empty')) }}@endMarker('output', 'e1r1k11r1k22r1k112o1')</strong>
                            @startMarker('reactive', 'e1r1k11r1k22r1k11r1', ['stateKey' => ['data'], 'type' => 'if'])
                            @if($data['listing']['q'] !== '')
<a @class([$__VIEW_ID__ . '-e1r1k11r1k22r1k11r1k11']) @attr(['href' => $data['resetUrl']])>@startMarker('output', 'e1r1k11r1k22r1k11r1k11o1'){{ text('admin.resource.reset_filters') }}@endMarker('output', 'e1r1k11r1k22r1k11r1k11o1')</a>
@endif
@endMarker('reactive', 'e1r1k11r1k22r1k11r1')
                        </div>
                    @endif
                    @endMarker('reactive', 'e1r1k11r1k22r1')
                </div>
                <p @class([$__VIEW_ID__ . '-e1r1k11r1k23', 'sa-admin-resource-range'])>@startMarker('output', 'e1r1k11r1k23o1'){{ text('admin.resource.showing') }}@endMarker('output', 'e1r1k11r1k23o1') @startMarker('output', 'e1r1k11r1k23o2'){{ $data['listing']['from'] ?? 0 }}@endMarker('output', 'e1r1k11r1k23o2')–@startMarker('output', 'e1r1k11r1k23o3'){{ $data['listing']['to'] ?? 0 }}@endMarker('output', 'e1r1k11r1k23o3') / @startMarker('output', 'e1r1k11r1k23o4'){{ $data['listing']['total'] }}@endMarker('output', 'e1r1k11r1k23o4') @startMarker('output', 'e1r1k11r1k23o5'){{ text('admin.resource.results') }}@endMarker('output', 'e1r1k11r1k23o5')</p>
                <div @class([$__VIEW_ID__ . '-e1r1k11r1k24', 'sa-admin-resource-footer'])>
                @startMarker('reactive', 'e1r1k11r1k24r1', ['stateKey' => ['canSelect'], 'type' => 'if'])
                @if($canSelect)
                    <div @class([$__VIEW_ID__ . '-e1r1k11r1k24r1k11', 'sa-admin-resource-bulk'])>
                        <span @class([$__VIEW_ID__ . '-e1r1k11r1k24r1k111'])>@startMarker('output', 'e1r1k11r1k24r1k111o1'){{ text('admin.resource.selected') }}@endMarker('output', 'e1r1k11r1k24r1k111o1'): <strong @class([$__VIEW_ID__ . '-e1r1k11r1k24r1k1111'])>@startMarker('output', 'e1r1k11r1k24r1k1111o1'){{ $selectedCount }}@endMarker('output', 'e1r1k11r1k24r1k1111o1')</strong></span>
                        <button @class([$__VIEW_ID__ . '-e1r1k11r1k24r1k112', 'btn', 'btn-light']) @attr(['type' => 'button']) @disabled($locked)>@startMarker('output', 'e1r1k11r1k24r1k112o1'){{ text('admin.resource.clear_selection') }}@endMarker('output', 'e1r1k11r1k24r1k112o1')</button>
                        @startMarker('reactive', 'e1r1k11r1k24r1k11r1', ['stateKey' => ['data'], 'type' => 'if'])
                        @if($data['status'] === 'active')
                            <button @class([$__VIEW_ID__ . '-e1r1k11r1k24r1k11r1k11', 'btn', 'btn-soft-danger']) @attr(['type' => 'button']) @disabled(!$canTrash)><i @class([$__VIEW_ID__ . '-e1r1k11r1k24r1k11r1k111', 'ri-delete-bin-line', 'align-bottom', 'me-1']) @attr(['aria-hidden' => 'true'])></i>@startMarker('output', 'e1r1k11r1k24r1k11r1k11o1'){{ text('admin.resource.trash_selected') }}@endMarker('output', 'e1r1k11r1k24r1k11r1k11o1')</button>
                        @else
                            <button @class([$__VIEW_ID__ . '-e1r1k11r1k24r1k11r1k21', 'btn', 'btn-soft-success']) @attr(['type' => 'button']) @disabled(!$canRestore)><i @class([$__VIEW_ID__ . '-e1r1k11r1k24r1k11r1k211', 'ri-restart-line', 'align-bottom', 'me-1']) @attr(['aria-hidden' => 'true'])></i>@startMarker('output', 'e1r1k11r1k24r1k11r1k21o1'){{ text('admin.resource.restore_selected') }}@endMarker('output', 'e1r1k11r1k24r1k11r1k21o1')</button>
                        @endif
                        @endMarker('reactive', 'e1r1k11r1k24r1k11r1')
                    </div>
                @endif
                @endMarker('reactive', 'e1r1k11r1k24r1')
                <nav @class([$__VIEW_ID__ . '-e1r1k11r1k241', 'sa-admin-pagination']) @attr(['aria-label' => text('admin.resource.pagination')])>
                    @startMarker('reactive', 'e1r1k11r1k241r1', ['stateKey' => ['data'], 'type' => 'if'])
                    @if($data['listing']['previous'])
<a @class([$__VIEW_ID__ . '-e1r1k11r1k241r1k11']) @attr(['rel' => 'prev', 'href' => $data['listing']['previous']])>@startMarker('output', 'e1r1k11r1k241r1k11o1'){{ text('admin.resource.previous') }}@endMarker('output', 'e1r1k11r1k241r1k11o1')</a>
@else
<span @class([$__VIEW_ID__ . '-e1r1k11r1k241r1k21', 'sa-admin-page-disabled']) @attr(['aria-disabled' => 'true'])>@startMarker('output', 'e1r1k11r1k241r1k21o1'){{ text('admin.resource.previous') }}@endMarker('output', 'e1r1k11r1k241r1k21o1')</span>
@endif
@endMarker('reactive', 'e1r1k11r1k241r1')
                    @startMarker('reactive', 'e1r1k11r1k241l2', ['stateKey' => ['data'], 'type' => 'foreach'])
                    @foreach($data['listing']['pages'] ?? [] as $page)
                        @startMarker('reactive', "e1r1k11r1k241l2r1-{$page['key']}", ['stateKey' => [], 'type' => 'if'])
                        @if($page['current'])
<span @class([$__VIEW_ID__ . "-e1r1k11r1k241l2r1k11-{$page['key']}", 'sa-admin-page-current']) @attr(['aria-current' => 'page'])>@startMarker('output', "e1r1k11r1k241l2r1k11o1-{$page['key']}"){{ $page['label'] }}@endMarker('output', "e1r1k11r1k241l2r1k11o1-{$page['key']}")</span>
                        @elseif($page['url'])
<a @class([$__VIEW_ID__ . "-e1r1k11r1k241l2r1k21-{$page['key']}"]) @attr(['href' => $page['url'], 'aria-label' => (text('admin.resource.page')).' '.($page['label'])])>@startMarker('output', "e1r1k11r1k241l2r1k21o1-{$page['key']}"){{ $page['label'] }}@endMarker('output', "e1r1k11r1k241l2r1k21o1-{$page['key']}")</a>
                        @else
<span @class([$__VIEW_ID__ . "-e1r1k11r1k241l2r1k31-{$page['key']}", 'sa-admin-page-gap'])>@startMarker('output', "e1r1k11r1k241l2r1k31o1-{$page['key']}"){{ $page['label'] }}@endMarker('output', "e1r1k11r1k241l2r1k31o1-{$page['key']}")</span>
@endif
@endMarker('reactive', "e1r1k11r1k241l2r1-{$page['key']}")
                    @endforeach
                    @endMarker('reactive', 'e1r1k11r1k241l2')
                    @startMarker('reactive', 'e1r1k11r1k241r3', ['stateKey' => ['data'], 'type' => 'if'])
                    @if($data['listing']['next'])
<a @class([$__VIEW_ID__ . '-e1r1k11r1k241r3k11']) @attr(['rel' => 'next', 'href' => $data['listing']['next']])>@startMarker('output', 'e1r1k11r1k241r3k11o1'){{ text('admin.resource.next') }}@endMarker('output', 'e1r1k11r1k241r3k11o1')</a>
@else
<span @class([$__VIEW_ID__ . '-e1r1k11r1k241r3k21', 'sa-admin-page-disabled']) @attr(['aria-disabled' => 'true'])>@startMarker('output', 'e1r1k11r1k241r3k21o1'){{ text('admin.resource.next') }}@endMarker('output', 'e1r1k11r1k241r3k21o1')</span>
@endif
@endMarker('reactive', 'e1r1k11r1k241r3')
                </nav>
                </div>
                @endif
                @endMarker('reactive', 'e1r1k11r1')
            </section>
        @else
            <nav @class([$__VIEW_ID__ . '-e1r1k21', 'breadcrumb', 'sa-admin-resource-breadcrumb']) @attr(['aria-label' => text('admin.resource.location')])>
                <a @class([$__VIEW_ID__ . '-e1r1k211']) @attr(['href' => $data['listUrl'] ?? $data['returnUrl']])>@startMarker('output', 'e1r1k211o1'){{ text($data['titleKey']) }}@endMarker('output', 'e1r1k211o1')</a><span @class([$__VIEW_ID__ . '-e1r1k212']) @attr(['aria-hidden' => 'true'])>/</span>
                <span @class([$__VIEW_ID__ . '-e1r1k213'])>@startMarker('output', 'e1r1k213o1'){{ $data['mode'] === 'create' ? text('admin.resource.create') : ($data['canSave'] ? text('admin.resource.edit') : text('admin.resource.view')) }}@endMarker('output', 'e1r1k213o1')</span>
            </nav>
            <section @class([$__VIEW_ID__ . '-e1r1k22', 'card', 'sa-admin-card', 'sa-admin-resource-editor']) @attr(['aria-label' => text('admin.resource.details')])>
                <div @class([$__VIEW_ID__ . '-e1r1k221', 'sa-admin-resource-form-heading'])>
                    <h2 @class([$__VIEW_ID__ . '-e1r1k2211', 'card-header', 'fs-15'])>@startMarker('output', 'e1r1k2211o1'){{ $data['mode'] === 'create' ? text('admin.resource.create') : ($data['canSave'] ? text('admin.resource.edit') : text('admin.resource.view')) }}@endMarker('output', 'e1r1k2211o1')</h2>
                    <p @class([$__VIEW_ID__ . '-e1r1k2212'])>@startMarker('output', 'e1r1k2212o1'){{ $data['canSave'] ? text('admin.resource.required_hint') : text('admin.resource.read_only') }}@endMarker('output', 'e1r1k2212o1')</p>
                </div>
                <form @class([$__VIEW_ID__ . '-e1r1k222']) @attr(['method' => 'post', 'autocomplete' => 'off'])>
                    @startMarker('reactive', 'e1r1k222r1', ['stateKey' => ['data', 'sections'], 'type' => 'if'])
                    @if(($data['formLayout'] ?? 'sections') === 'tabs' && count($sections) > 1)
                        <div @class([$__VIEW_ID__ . '-e1r1k222r1k11', 'sa-admin-settings-tabs', 'sa-admin-form-tabs']) @attr(['role' => 'tablist', 'aria-label' => text('admin.input.form_sections')])>
                            @startMarker('reactive', 'e1r1k222r1k11l1', ['stateKey' => ['sections'], 'type' => 'foreach'])
                            @foreach($sections as $section)
                                <button @class([$__VIEW_ID__ . "-e1r1k222r1k11l11-{$section['key']}"]) @attr(['type' => 'button', 'role' => 'tab', 'tabindex' => $activeSection === $section['key'] ? '0' : '-1', 'id' => 'resource-tab-'.($section['key']), 'aria-controls' => 'resource-section-'.($section['key']), 'aria-selected' => $activeSection === $section['key'] ? 'true' : 'false'])>@startMarker('output', "e1r1k222r1k11l11o1-{$section['key']}"){{ text($section['labelKey']) }}@endMarker('output', "e1r1k222r1k11l11o1-{$section['key']}")</button>
                            @endforeach
                            @endMarker('reactive', 'e1r1k222r1k11l1')
                        </div>
                    @endif
                    @endMarker('reactive', 'e1r1k222r1')
                    @startMarker('reactive', 'e1r1k222l2', ['stateKey' => ['fieldEpoch'], 'type' => 'foreach'])
                    @foreach([$fieldEpoch] as $epoch)
                        @startMarker('reactive', "e1r1k222l2l1-{$epoch}", ['stateKey' => ['sections'], 'type' => 'foreach'])
                        @foreach($sections as $section)
                            @startMarker('reactive', "e1r1k222l2l1r1-{$epoch}-{$section['key']}", ['stateKey' => ['activeSection', 'data', 'sections'], 'type' => 'if'])
                            @if(($data['formLayout'] ?? 'sections') !== 'tabs' || $activeSection === $section['key'])
                                <fieldset @class([$__VIEW_ID__ . "-e1r1k222l2l1r1k11-{$epoch}-{$section['key']}", 'sa-admin-form-fields', 'sa-admin-resource-fields']) @attr(['id' => 'resource-section-'.($section['key'])]) @disabled($locked)>
                                    <legend @class([$__VIEW_ID__ . "-e1r1k222l2l1r1k111-{$epoch}-{$section['key']}", ($section['labelKey'] ? 'sa-admin-section-title' : 'visually-hidden sa-admin-visually-hidden')])>@startMarker('output', "e1r1k222l2l1r1k111o1-{$epoch}-{$section['key']}"){{ $section['labelKey'] ? text($section['labelKey']) : text('admin.resource.details') }}@endMarker('output', "e1r1k222l2l1r1k111o1-{$epoch}-{$section['key']}")</legend>
                                    @startMarker('reactive', "e1r1k222l2l1r1k11r1-{$epoch}-{$section['key']}", ['stateKey' => [], 'type' => 'if'])
                                    @if($section['descriptionKey'] ?? '')
<p @class([$__VIEW_ID__ . "-e1r1k222l2l1r1k11r1k11-{$epoch}-{$section['key']}", 'sa-admin-field-wide'])>@startMarker('output', "e1r1k222l2l1r1k11r1k11o1-{$epoch}-{$section['key']}"){{ text($section['descriptionKey']) }}@endMarker('output', "e1r1k222l2l1r1k11r1k11o1-{$epoch}-{$section['key']}")</p>
@endif
@endMarker('reactive', "e1r1k222l2l1r1k11r1-{$epoch}-{$section['key']}")
                                    @startMarker('reactive', "e1r1k222l2l1r1k11l2-{$epoch}-{$section['key']}", ['stateKey' => ['fields'], 'type' => 'foreach'])
                                    @foreach($section['fields'] as $field)
                                        <div @class([$__VIEW_ID__ . "-e1r1k222l2l1r1k11l21-{$epoch}-{$section['key']}-{$field['key']}", 'sa-admin-form-field', (($field['span'] ?? '') === 'full' || $field['type'] === 'textarea' ? 'sa-admin-field-wide' : '')])>
                                            @startMarker('component', "e1r1k222l2l1r1k11l21c1-{$epoch}-{$section['key']}-{$field['key']}")
                                            @include($__base__ . 'components.input', ['field'=> $field, 'error'=> $errors[$field['key']] ?? '', 'locked'=> $locked, 'onChange'=> $changeValue ?? null, 'onMedia'=> $openMedia ?? null, 'mediaAvailable'=> ($data['mediaEditor'] ?? null) !== null])
                                            @endMarker('component', "e1r1k222l2l1r1k11l21c1-{$epoch}-{$section['key']}-{$field['key']}")
                                        </div>
                                    @endforeach
                                    @endMarker('reactive', "e1r1k222l2l1r1k11l2-{$epoch}-{$section['key']}")
                                </fieldset>
                            @endif
                            @endMarker('reactive', "e1r1k222l2l1r1-{$epoch}-{$section['key']}")
                        @endforeach
                        @endMarker('reactive', "e1r1k222l2l1-{$epoch}")
                    @endforeach
                    @endMarker('reactive', 'e1r1k222l2')
                    <div @class([$__VIEW_ID__ . '-e1r1k2221', 'sa-admin-form-actions'])>
                        @startMarker('reactive', 'e1r1k2221r1', ['stateKey' => ['canSave', 'data'], 'type' => 'if'])
                        @if($data['canSave'])
<button @class([$__VIEW_ID__ . '-e1r1k2221r1k11', 'btn', 'btn-primary']) @attr(['id' => 'resource-save', 'type' => 'submit']) @disabled(!$canSave)><i @class([$__VIEW_ID__ . '-e1r1k2221r1k111', 'ri-save-line', 'align-bottom', 'me-1']) @attr(['aria-hidden' => 'true'])></i>@startMarker('output', 'e1r1k2221r1k11o1'){{ $busy ? text('admin.resource.saving') : text('admin.resource.save') }}@endMarker('output', 'e1r1k2221r1k11o1')</button>
                        <button @class([$__VIEW_ID__ . '-e1r1k2221r1k12', 'btn', 'btn-light']) @attr(['type' => 'button']) @disabled($busy || !$dirty)><i @class([$__VIEW_ID__ . '-e1r1k2221r1k121', 'ri-arrow-go-back-line', 'align-bottom', 'me-1']) @attr(['aria-hidden' => 'true'])></i>@startMarker('output', 'e1r1k2221r1k12o1'){{ text('admin.resource.discard') }}@endMarker('output', 'e1r1k2221r1k12o1')</button>
@endif
@endMarker('reactive', 'e1r1k2221r1')
                        <button @class([$__VIEW_ID__ . '-e1r1k22211', 'btn', 'btn-light']) @attr(['type' => 'button']) @disabled($busy || $dirty)><i @class([$__VIEW_ID__ . '-e1r1k222111', 'ri-refresh-line', 'align-bottom', 'me-1']) @attr(['aria-hidden' => 'true'])></i>@startMarker('output', 'e1r1k22211o1'){{ text('admin.resource.reload') }}@endMarker('output', 'e1r1k22211o1')</button>
                        <button @class([$__VIEW_ID__ . '-e1r1k22212', 'btn', 'btn-light']) @attr(['type' => 'button']) @disabled($busy)><i @class([$__VIEW_ID__ . '-e1r1k222121', 'ri-close-line', 'align-bottom', 'me-1']) @attr(['aria-hidden' => 'true'])></i>@startMarker('output', 'e1r1k22212o1'){{ text('admin.resource.cancel') }}@endMarker('output', 'e1r1k22212o1')</button>
                    </div>
                </form>
            </section>
        @endif
        @endMarker('reactive', 'e1r1')
        @startMarker('reactive', 'e1r2', ['stateKey' => ['mediaOpen'], 'type' => 'if'])
        @if($mediaOpen)
            <div @class([$__VIEW_ID__ . '-e1r2k11', 'sa-admin-media-overlay'])>
@startMarker('component', 'e1r2k11c1')
@include($__base__ . 'components.media-library', ['editor'=> $data['mediaEditor'], 'picker'=> true, 'imageOnly'=> $imageOnly, 'onSelect'=> $selectMedia, 'onClose'=> $closeMedia])
@endMarker('component', 'e1r2k11c1')
</div>
        @endif
        @endMarker('reactive', 'e1r2')
    </div>
@endWrapper
