@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@wrapper
<section @class([$__VIEW_ID__ . '-e1', 'home-section', 'home-section--fog']) @attr(['id' => 'compare'])>
        <div @class([$__VIEW_ID__ . '-e11', 'section-head', 'section-head-split'])>
            <div @class([$__VIEW_ID__ . '-e111'])>
                <p @class([$__VIEW_ID__ . '-e1111', 'kicker'])><span @class([$__VIEW_ID__ . '-e11111'])>{{ trans('site.home.compare.kicker_highlight') }}</span> {{ trans('site.home.compare.kicker') }}</p>
                <h2 @class([$__VIEW_ID__ . '-e1112'])>{{ trans('site.home.compare.title') }}<br @class([$__VIEW_ID__ . '-e11121'])>{{ trans('site.home.compare.subtitle') }}</h2>
            </div>
            <p @class([$__VIEW_ID__ . '-e112'])>{{ trans('site.home.compare.description') }}</p>
        </div>
        <div @class([$__VIEW_ID__ . '-e12', 'compare-table'])>
            <table @class([$__VIEW_ID__ . '-e121'])>
                <thead @class([$__VIEW_ID__ . '-e1211'])>
                    <tr @class([$__VIEW_ID__ . '-e12111'])>
                        <th @class([$__VIEW_ID__ . '-e121111']) @attr(['scope' => 'col'])>{{ trans('site.home.compare.th_criteria') }}</th>
                        <th @class([$__VIEW_ID__ . '-e121112', 'col-sao']) @attr(['scope' => 'col'])>{{ trans('site.home.compare.th_saola') }}</th>
                        <th @class([$__VIEW_ID__ . '-e121113']) @attr(['scope' => 'col'])>{{ trans('site.home.compare.th_blade_alpine') }}</th>
                        <th @class([$__VIEW_ID__ . '-e121114']) @attr(['scope' => 'col'])>{{ trans('site.home.compare.th_livewire') }}</th>
                        <th @class([$__VIEW_ID__ . '-e121115']) @attr(['scope' => 'col'])>{{ trans('site.home.compare.th_inertia') }}</th>
                        <th @class([$__VIEW_ID__ . '-e121116']) @attr(['scope' => 'col'])>{{ trans('site.home.compare.th_spa_rest') }}</th>
                    </tr>
                </thead>
                <tbody @class([$__VIEW_ID__ . '-e1212'])>
                    <tr @class([$__VIEW_ID__ . '-e12121', 'cmp-band'])><th @class([$__VIEW_ID__ . '-e121211']) @attr(['scope' => 'row', 'colspan' => '6'])>{{ trans('site.home.compare.band_arch') }}</th></tr>
                    <tr @class([$__VIEW_ID__ . '-e12122'])>
                        <th @class([$__VIEW_ID__ . '-e121221']) @attr(['scope' => 'row'])>{{ trans('site.home.compare.row_org') }}</th>
                        <td @class([$__VIEW_ID__ . '-e121222', 'col-sao'])><span @class([$__VIEW_ID__ . '-e1212221', 'cmp-yes'])>{{ trans('site.home.compare.row_org_saola') }}</span></td>
                        <td @class([$__VIEW_ID__ . '-e121223'])>{{ trans('site.home.compare.row_org_common') }}</td>
                        <td @class([$__VIEW_ID__ . '-e121224'])>{{ trans('site.home.compare.row_org_common') }}</td>
                        <td @class([$__VIEW_ID__ . '-e121225'])>{{ trans('site.home.compare.row_org_common') }}</td>
                        <td @class([$__VIEW_ID__ . '-e121226'])>{{ trans('site.home.compare.row_org_spa') }}</td>
                    </tr>
                    <tr @class([$__VIEW_ID__ . '-e12123'])>
                        <th @class([$__VIEW_ID__ . '-e121231']) @attr(['scope' => 'row'])>{{ trans('site.home.compare.row_multisite') }}</th>
                        <td @class([$__VIEW_ID__ . '-e121232', 'col-sao'])><span @class([$__VIEW_ID__ . '-e1212321', 'cmp-yes'])>{{ trans('site.home.compare.row_multisite_saola') }}</span></td>
                        <td @class([$__VIEW_ID__ . '-e121233'])>{{ trans('site.home.compare.row_multisite_custom') }}</td>
                        <td @class([$__VIEW_ID__ . '-e121234'])>{{ trans('site.home.compare.row_multisite_custom') }}</td>
                        <td @class([$__VIEW_ID__ . '-e121235'])>{{ trans('site.home.compare.row_multisite_custom') }}</td>
                        <td @class([$__VIEW_ID__ . '-e121236'])>{{ trans('site.home.compare.row_multisite_custom') }}</td>
                    </tr>
                    <tr @class([$__VIEW_ID__ . '-e12124'])>
                        <th @class([$__VIEW_ID__ . '-e121241']) @attr(['scope' => 'row'])>{{ trans('site.home.compare.row_octane') }}</th>
                        <td @class([$__VIEW_ID__ . '-e121242', 'col-sao'])><span @class([$__VIEW_ID__ . '-e1212421', 'cmp-yes'])>{{ trans('site.home.compare.row_octane_saola') }}</span></td>
                        <td @class([$__VIEW_ID__ . '-e121243'])>{{ trans('site.home.compare.row_octane_self') }}</td>
                        <td @class([$__VIEW_ID__ . '-e121244'])>{{ trans('site.home.compare.row_octane_self') }}</td>
                        <td @class([$__VIEW_ID__ . '-e121245'])>{{ trans('site.home.compare.row_octane_self') }}</td>
                        <td @class([$__VIEW_ID__ . '-e121246'])>{{ trans('site.home.compare.row_octane_na') }}</td>
                    </tr>
                    <tr @class([$__VIEW_ID__ . '-e12125'])>
                        <th @class([$__VIEW_ID__ . '-e121251']) @attr(['scope' => 'row'])>{{ trans('site.home.compare.row_response') }}</th>
                        <td @class([$__VIEW_ID__ . '-e121252', 'col-sao'])>{{ trans('site.home.compare.row_response_saola') }}</td>
                        <td @class([$__VIEW_ID__ . '-e121253'])>{{ trans('site.home.compare.row_response_custom') }}</td>
                        <td @class([$__VIEW_ID__ . '-e121254'])>{{ trans('site.home.compare.row_response_livewire') }}</td>
                        <td @class([$__VIEW_ID__ . '-e121255'])>{{ trans('site.home.compare.row_response_inertia') }}</td>
                        <td @class([$__VIEW_ID__ . '-e121256'])>{{ trans('site.home.compare.row_response_api') }}</td>
                    </tr>

                    <tr @class([$__VIEW_ID__ . '-e12126', 'cmp-band'])><th @class([$__VIEW_ID__ . '-e121261']) @attr(['scope' => 'row', 'colspan' => '6'])>{{ trans('site.home.compare.band_view') }}</th></tr>
                    <tr @class([$__VIEW_ID__ . '-e12127'])>
                        <th @class([$__VIEW_ID__ . '-e121271']) @attr(['scope' => 'row'])>{{ trans('site.home.compare.row_ast') }}</th>
                        <td @class([$__VIEW_ID__ . '-e121272', 'col-sao'])><span @class([$__VIEW_ID__ . '-e1212721', 'cmp-yes'])>{{ trans('site.home.compare.row_ast_saola') }}</span></td>
                        <td @class([$__VIEW_ID__ . '-e121273'])>{{ trans('site.home.compare.row_ast_two') }}</td>
                        <td @class([$__VIEW_ID__ . '-e121274'])>{{ trans('site.home.compare.row_ast_livewire') }}</td>
                        <td @class([$__VIEW_ID__ . '-e121275'])>{{ trans('site.home.compare.row_ast_two') }}</td>
                        <td @class([$__VIEW_ID__ . '-e121276'])>{{ trans('site.home.compare.row_ast_spa') }}</td>
                    </tr>
                    <tr @class([$__VIEW_ID__ . '-e12128'])>
                        <th @class([$__VIEW_ID__ . '-e121281']) @attr(['scope' => 'row'])>{{ trans('site.home.compare.row_first_load') }}</th>
                        <td @class([$__VIEW_ID__ . '-e121282', 'col-sao'])>{{ trans('site.home.compare.row_first_load_full') }}</td>
                        <td @class([$__VIEW_ID__ . '-e121283'])>{{ trans('site.home.compare.row_first_load_full') }}</td>
                        <td @class([$__VIEW_ID__ . '-e121284'])>{{ trans('site.home.compare.row_first_load_full') }}</td>
                        <td @class([$__VIEW_ID__ . '-e121285'])>{{ trans('site.home.compare.row_first_load_inertia') }}</td>
                        <td @class([$__VIEW_ID__ . '-e121286'])><span @class([$__VIEW_ID__ . '-e1212861', 'cmp-no'])>{{ trans('site.home.compare.row_first_load_empty') }}</span></td>
                    </tr>
                    <tr @class([$__VIEW_ID__ . '-e12129'])>
                        <th @class([$__VIEW_ID__ . '-e121291']) @attr(['scope' => 'row'])>{{ trans('site.home.compare.row_interaction') }}</th>
                        <td @class([$__VIEW_ID__ . '-e121292', 'col-sao'])>{{ trans('site.home.compare.row_interaction_client') }}</td>
                        <td @class([$__VIEW_ID__ . '-e121293'])>{{ trans('site.home.compare.row_interaction_alpine') }}</td>
                        <td @class([$__VIEW_ID__ . '-e121294'])><span @class([$__VIEW_ID__ . '-e1212941', 'cmp-no'])>{{ trans('site.home.compare.row_interaction_livewire') }}</span></td>
                        <td @class([$__VIEW_ID__ . '-e121295'])>{{ trans('site.home.compare.row_interaction_spa') }}</td>
                        <td @class([$__VIEW_ID__ . '-e121296'])>{{ trans('site.home.compare.row_interaction_spa') }}</td>
                    </tr>
                    <tr @class([$__VIEW_ID__ . '-e1212e10_'])>
                        <th @class([$__VIEW_ID__ . '-e1212e10_1']) @attr(['scope' => 'row'])>{{ trans('site.home.compare.row_syntax') }}</th>
                        <td @class([$__VIEW_ID__ . '-e1212e10_2', 'col-sao'])>{{ trans('site.home.compare.row_syntax_saola') }}</td>
                        <td @class([$__VIEW_ID__ . '-e1212e10_3'])>{{ trans('site.home.compare.row_syntax_blade_js') }}</td>
                        <td @class([$__VIEW_ID__ . '-e1212e10_4'])>{{ trans('site.home.compare.row_syntax_blade_php') }}</td>
                        <td @class([$__VIEW_ID__ . '-e1212e10_5'])>{{ trans('site.home.compare.row_syntax_vue_react') }}</td>
                        <td @class([$__VIEW_ID__ . '-e1212e10_6'])>{{ trans('site.home.compare.row_syntax_js_fw') }}</td>
                    </tr>
                    <tr @class([$__VIEW_ID__ . '-e1212e11_'])>
                        <th @class([$__VIEW_ID__ . '-e1212e11_1']) @attr(['scope' => 'row'])>{{ trans('site.home.compare.row_api_need') }}</th>
                        <td @class([$__VIEW_ID__ . '-e1212e11_2', 'col-sao'])>{{ trans('site.home.compare.row_api_optional') }}</td>
                        <td @class([$__VIEW_ID__ . '-e1212e11_3'])>{{ trans('site.home.compare.row_api_no') }}</td>
                        <td @class([$__VIEW_ID__ . '-e1212e11_4'])>{{ trans('site.home.compare.row_api_no') }}</td>
                        <td @class([$__VIEW_ID__ . '-e1212e11_5'])>{{ trans('site.home.compare.row_api_adapter') }}</td>
                        <td @class([$__VIEW_ID__ . '-e1212e11_6'])><span @class([$__VIEW_ID__ . '-e1212e11_61', 'cmp-no'])>{{ trans('site.home.compare.row_api_required') }}</span></td>
                    </tr>
                    <tr @class([$__VIEW_ID__ . '-e1212e12_'])>
                        <th @class([$__VIEW_ID__ . '-e1212e12_1']) @attr(['scope' => 'row'])>{{ trans('site.home.compare.row_lifecycle') }}</th>
                        <td @class([$__VIEW_ID__ . '-e1212e12_2', 'col-sao'])>{{ trans('site.home.compare.row_lifecycle_saola') }}</td>
                        <td @class([$__VIEW_ID__ . '-e1212e12_3'])>{{ trans('site.home.compare.row_lifecycle_none') }}</td>
                        <td @class([$__VIEW_ID__ . '-e1212e12_4'])>{{ trans('site.home.compare.row_lifecycle_livewire') }}</td>
                        <td @class([$__VIEW_ID__ . '-e1212e12_5'])>{{ trans('site.home.compare.row_lifecycle_js') }}</td>
                        <td @class([$__VIEW_ID__ . '-e1212e12_6'])>{{ trans('site.home.compare.row_lifecycle_js') }}</td>
                    </tr>
                    <tr @class([$__VIEW_ID__ . '-e1212e13_'])>
                        <th @class([$__VIEW_ID__ . '-e1212e13_1']) @attr(['scope' => 'row'])>{{ trans('site.home.compare.row_maturity') }}</th>
                        <td @class([$__VIEW_ID__ . '-e1212e13_2', 'col-sao'])><span @class([$__VIEW_ID__ . '-e1212e13_21', 'cmp-no'])>{{ trans('site.home.compare.row_maturity_saola') }}</span></td>
                        <td @class([$__VIEW_ID__ . '-e1212e13_3'])>{{ trans('site.home.compare.row_maturity_mature') }}</td>
                        <td @class([$__VIEW_ID__ . '-e1212e13_4'])>{{ trans('site.home.compare.row_maturity_mature') }}</td>
                        <td @class([$__VIEW_ID__ . '-e1212e13_5'])>{{ trans('site.home.compare.row_maturity_mature') }}</td>
                        <td @class([$__VIEW_ID__ . '-e1212e13_6'])>{{ trans('site.home.compare.row_maturity_mature') }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
@endWrapper
