@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($page =  [])
@wrapper
@startMarker('reactive', 'r1', ['stateKey' => ['page'], 'type' => 'if'])
@if(count($page['fields']) > 0)
    <section @class([$__VIEW_ID__ . '-r1k11', 'card', 'sa-admin-card']) @attr(['aria-label' => text('admin.resource.details')])>
        <h2 @class([$__VIEW_ID__ . '-r1k111', 'card-header', 'fs-15'])>{{ text('admin.resource.details') }}</h2>
        <dl @class([$__VIEW_ID__ . '-r1k112', 'sa-admin-fields'])>
            @startMarker('reactive', 'r1k112l1', ['stateKey' => ['page'], 'type' => 'foreach'])
            @foreach($page['fields'] as $field)
                <div @class([$__VIEW_ID__ . "-r1k112l11-{$field['key']}", 'sa-admin-field'])>
                    <dt @class([$__VIEW_ID__ . "-r1k112l111-{$field['key']}"])>@startMarker('output', "r1k112l111o1-{$field['key']}"){{ text($field['labelKey']) }}@endMarker('output', "r1k112l111o1-{$field['key']}")</dt>
                    <dd @class([$__VIEW_ID__ . "-r1k112l112-{$field['key']}"])>@startMarker('output', "r1k112l112o1-{$field['key']}"){{ $field['value'] }}@endMarker('output', "r1k112l112o1-{$field['key']}")</dd>
                </div>
            @endforeach
            @endMarker('reactive', 'r1k112l1')
        </dl>
    </section>
    @endif
    @endMarker('reactive', 'r1')
    @startMarker('reactive', 'r2', ['stateKey' => ['page'], 'type' => 'if'])
    @if(count($page['columns']) > 0)
        <section @class([$__VIEW_ID__ . '-r2k11', 'card', 'sa-admin-card']) @attr(['aria-label' => text('admin.resource.records')])>
            @startMarker('reactive', 'r2k11r1', ['stateKey' => ['page'], 'type' => 'if'])
            @if(count($page['fields']) > 0)
                <h2 @class([$__VIEW_ID__ . '-r2k11r1k11', 'card-header', 'fs-15'])>{{ text('admin.resource.records') }}</h2>
            @endif
            @endMarker('reactive', 'r2k11r1')
            @startMarker('reactive', 'r2k11r2', ['stateKey' => ['page'], 'type' => 'if'])
            @if($page['listing'] ?? null)
                <form @class([$__VIEW_ID__ . '-r2k11r2k11', 'sa-admin-list-filters']) @attr(['action' => $page['listing']['action'], 'method' => 'get'])>
                    <input @class([$__VIEW_ID__ . '-r2k11r2k111']) @attr(['type' => 'hidden', 'name' => 'locale', 'value' => $page['listing']['locale']])>
                    <label @class([$__VIEW_ID__ . '-r2k11r2k112']) @attr(['for' => 'resource-search'])>{{ text('admin.resource.search') }}</label>
                    <input @class([$__VIEW_ID__ . '-r2k11r2k113', 'form-control']) @attr(['id' => 'resource-search', 'placeholder' => text('admin.resource.search'), 'name' => 'q', 'type' => 'search', 'maxlength' => '100', 'value' => $page['listing']['search']])>
                    <label @class([$__VIEW_ID__ . '-r2k11r2k114']) @attr(['for' => 'resource-sort'])>{{ text('admin.resource.sort') }}</label>
                    <select @class([$__VIEW_ID__ . '-r2k11r2k115', 'form-select']) @attr(['id' => 'resource-sort', 'name' => 'sort'])>
                        @startMarker('reactive', 'r2k11r2k115l1', ['stateKey' => ['page'], 'type' => 'foreach'])
                        @foreach($page['listing']['sortOptions'] as $option)
                            <option @class([$__VIEW_ID__ . "-r2k11r2k115l11-{$loop->index}"]) @attr(['value' => $option['key']]) @selected($option['key'] === $page['listing']['sort'])>@startMarker('output', "r2k11r2k115l11o1-{$loop->index}"){{ text($option['labelKey']) }}@endMarker('output', "r2k11r2k115l11o1-{$loop->index}")</option>
                        @endforeach
                        @endMarker('reactive', 'r2k11r2k115l1')
                    </select>
                    <label @class([$__VIEW_ID__ . '-r2k11r2k116', 'visually-hidden', 'sa-admin-visually-hidden']) @attr(['for' => 'resource-direction'])>{{ text('admin.resource.direction') }}</label>
                    <select @class([$__VIEW_ID__ . '-r2k11r2k117', 'form-select']) @attr(['id' => 'resource-direction', 'name' => 'direction'])>
                        <option @class([$__VIEW_ID__ . '-r2k11r2k1171']) @attr(['value' => 'asc']) @selected($page['listing']['direction'] === 'asc')>{{ text('admin.resource.ascending') }}</option>
                        <option @class([$__VIEW_ID__ . '-r2k11r2k1172']) @attr(['value' => 'desc']) @selected($page['listing']['direction'] === 'desc')>{{ text('admin.resource.descending') }}</option>
                    </select>
                    <label @class([$__VIEW_ID__ . '-r2k11r2k118']) @attr(['for' => 'resource-size'])>{{ text('admin.resource.per_page') }}</label>
                    <select @class([$__VIEW_ID__ . '-r2k11r2k119', 'form-select']) @attr(['id' => 'resource-size', 'name' => 'per_page'])>
                        @startMarker('reactive', 'r2k11r2k119l1', ['stateKey' => ['page'], 'type' => 'foreach'])
                        @foreach($page['listing']['pageSizes'] as $size)
                            <option @class([$__VIEW_ID__ . "-r2k11r2k119l11-{$loop->index}"]) @attr(['value' => $size]) @selected($size === $page['listing']['perPage'])>@startMarker('output', "r2k11r2k119l11o1-{$loop->index}"){{ $size }}@endMarker('output', "r2k11r2k119l11o1-{$loop->index}")</option>
                        @endforeach
                        @endMarker('reactive', 'r2k11r2k119l1')
                    </select>
                    <button @class([$__VIEW_ID__ . '-r2k11r2k11e10_', 'btn', 'btn-light']) @attr(['type' => 'submit'])>{{ text('admin.resource.apply') }}</button>
                </form>
            @endif
            @endMarker('reactive', 'r2k11r2')
            <div @class([$__VIEW_ID__ . '-r2k111', 'table-responsive', 'sa-admin-table-scroll'])>
                <table @class([$__VIEW_ID__ . '-r2k1111', 'table', 'table-hover', 'align-middle', 'mb-0', 'sa-admin-table'])>
                    <thead @class([$__VIEW_ID__ . '-r2k11111'])><tr @class([$__VIEW_ID__ . '-r2k111111'])>
                        @startMarker('reactive', 'r2k111111l1', ['stateKey' => ['page'], 'type' => 'foreach'])
                        @foreach($page['columns'] as $column)
                            <th @class([$__VIEW_ID__ . "-r2k111111l11-{$column['key']}"]) @attr(['scope' => 'col'])>@startMarker('output', "r2k111111l11o1-{$column['key']}"){{ text($column['labelKey']) }}@endMarker('output', "r2k111111l11o1-{$column['key']}")</th>
                        @endforeach
                        @endMarker('reactive', 'r2k111111l1')
                    </tr></thead>
                    <tbody @class([$__VIEW_ID__ . '-r2k11112'])>
                        @startMarker('reactive', 'r2k11112l1', ['stateKey' => ['page'], 'type' => 'foreach'])
                        @foreach($page['rows'] as $row)
                            <tr @class([$__VIEW_ID__ . "-r2k11112l11-{$loop->index}"])>
                                @startMarker('reactive', "r2k11112l11l1-{$loop->index}", ['stateKey' => ['page'], 'type' => 'foreach'])
                                @foreach($page['columns'] as $column)
                                    <td @class([$__VIEW_ID__ . "-r2k11112l11l11-{$loop->index}-{$column['key']}"])>
                                        @startMarker('reactive', "r2k11112l11l11r1-{$loop->index}-{$column['key']}", ['stateKey' => [], 'type' => 'if'])
                                        @if($column['renderer'] === 'badge')
                                            <span @class([$__VIEW_ID__ . "-r2k11112l11l11r1k11-{$loop->index}-{$column['key']}", 'badge', 'bg-primary-subtle', 'text-primary', 'sa-admin-badge'])>@startMarker('output', "r2k11112l11l11r1k11o1-{$loop->index}-{$column['key']}"){{ $row[$column['key']] }}@endMarker('output', "r2k11112l11l11r1k11o1-{$loop->index}-{$column['key']}")</span>
                                        @else
                                            @startMarker('output', "r2k11112l11l11r1k2o1-{$loop->index}-{$column['key']}"){{ $row[$column['key']] }}@endMarker('output', "r2k11112l11l11r1k2o1-{$loop->index}-{$column['key']}")
                                        @endif
                                        @endMarker('reactive', "r2k11112l11l11r1-{$loop->index}-{$column['key']}")
                                    </td>
                                @endforeach
                                @endMarker('reactive', "r2k11112l11l1-{$loop->index}")
                            </tr>
                        @endforeach
                        @endMarker('reactive', 'r2k11112l1')
                    </tbody>
                </table>
                @startMarker('reactive', 'r2k111r1', ['stateKey' => ['page'], 'type' => 'if'])
                @if(count($page['rows']) === 0)
                    <p @class([$__VIEW_ID__ . '-r2k111r1k11', 'text-muted', 'text-center', 'p-4', 'sa-admin-empty'])>{{ text('admin.resource.empty') }}</p>
                @endif
                @endMarker('reactive', 'r2k111r1')
            </div>
            @startMarker('reactive', 'r2k11r3', ['stateKey' => ['page'], 'type' => 'if'])
            @if($page['listing'] ?? null)
                <nav @class([$__VIEW_ID__ . '-r2k11r3k11', 'sa-admin-pagination']) @attr(['aria-label' => text('admin.resource.pagination')])>
                    <span @class([$__VIEW_ID__ . '-r2k11r3k111'])>{{ text('admin.resource.total') }}: @startMarker('output', 'r2k11r3k111o1'){{ $page['listing']['total'] }}@endMarker('output', 'r2k11r3k111o1') · @startMarker('output', 'r2k11r3k111o2'){{ text('admin.resource.page') }}@endMarker('output', 'r2k11r3k111o2') @startMarker('output', 'r2k11r3k111o3'){{ $page['listing']['page'] }}@endMarker('output', 'r2k11r3k111o3') / @startMarker('output', 'r2k11r3k111o4'){{ $page['listing']['lastPage'] }}@endMarker('output', 'r2k11r3k111o4')</span>
                    @startMarker('reactive', 'r2k11r3k11r1', ['stateKey' => ['page'], 'type' => 'if'])
                    @if($page['listing']['previous'])
                        <a @class([$__VIEW_ID__ . '-r2k11r3k11r1k11']) @attr(['rel' => 'prev', 'href' => $page['listing']['previous']])>{{ text('admin.resource.previous') }}</a>
                    @endif
                    @endMarker('reactive', 'r2k11r3k11r1')
                    @startMarker('reactive', 'r2k11r3k11r2', ['stateKey' => ['page'], 'type' => 'if'])
                    @if($page['listing']['next'])
                        <a @class([$__VIEW_ID__ . '-r2k11r3k11r2k11']) @attr(['rel' => 'next', 'href' => $page['listing']['next']])>{{ text('admin.resource.next') }}</a>
                    @endif
                    @endMarker('reactive', 'r2k11r3k11r2')
                </nav>
            @endif
            @endMarker('reactive', 'r2k11r3')
        </section>
    @endif
    @endMarker('reactive', 'r2')
@endWrapper
