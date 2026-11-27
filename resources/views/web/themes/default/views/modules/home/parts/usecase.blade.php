@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@useState($activeUsecase, 0)
@wrapper
<section @class([$__VIEW_ID__ . '-e1', 'home-section']) @attr(['id' => 'usecase'])>
        <div @class([$__VIEW_ID__ . '-e11', 'section-head', 'section-head-split'])>
            <div @class([$__VIEW_ID__ . '-e111'])>
                <p @class([$__VIEW_ID__ . '-e1111', 'kicker'])><span @class([$__VIEW_ID__ . '-e11111'])>{{ trans('site.home.usecase.kicker_highlight') }}</span> {{ trans('site.home.usecase.kicker') }}</p>
                <h2 @class([$__VIEW_ID__ . '-e1112'])>{{ trans('site.home.usecase.title') }}<br @class([$__VIEW_ID__ . '-e11121'])>{{ trans('site.home.usecase.subtitle') }}</h2>
            </div>
            <p @class([$__VIEW_ID__ . '-e112'])>{{ trans('site.home.usecase.description') }}</p>
        </div>
        
        <div @class([$__VIEW_ID__ . '-e12', 'usecase-tab-container'])>
            <div @class([$__VIEW_ID__ . '-e121', 'usecase-tab-list'])>
                <button @class([$__VIEW_ID__ . '-e1211', 'usecase-tab-item', 'active'=> $activeUsecase === 0])>
                    <span @class([$__VIEW_ID__ . '-e12111', 'tab-num'])>01</span>
                    <div @class([$__VIEW_ID__ . '-e12112', 'tab-content'])>
                        <h3 @class([$__VIEW_ID__ . '-e121121'])>{{ trans('site.home.usecase.item1_title') }}</h3>
                        <p @class([$__VIEW_ID__ . '-e121122'])>{{ trans('site.home.usecase.item1_desc') }}</p>
                    </div>
                </button>
                <button @class([$__VIEW_ID__ . '-e1212', 'usecase-tab-item', 'active'=> $activeUsecase === 1])>
                    <span @class([$__VIEW_ID__ . '-e12121', 'tab-num'])>02</span>
                    <div @class([$__VIEW_ID__ . '-e12122', 'tab-content'])>
                        <h3 @class([$__VIEW_ID__ . '-e121221'])>{{ trans('site.home.usecase.item2_title') }}</h3>
                        <p @class([$__VIEW_ID__ . '-e121222'])>{{ trans('site.home.usecase.item2_desc') }}</p>
                    </div>
                </button>
                <button @class([$__VIEW_ID__ . '-e1213', 'usecase-tab-item', 'active'=> $activeUsecase === 2])>
                    <span @class([$__VIEW_ID__ . '-e12131', 'tab-num'])>03</span>
                    <div @class([$__VIEW_ID__ . '-e12132', 'tab-content'])>
                        <h3 @class([$__VIEW_ID__ . '-e121321'])>{{ trans('site.home.usecase.item3_title') }}</h3>
                        <p @class([$__VIEW_ID__ . '-e121322'])>{{ trans('site.home.usecase.item3_desc') }}</p>
                    </div>
                </button>
                <button @class([$__VIEW_ID__ . '-e1214', 'usecase-tab-item', 'active'=> $activeUsecase === 3])>
                    <span @class([$__VIEW_ID__ . '-e12141', 'tab-num'])>04</span>
                    <div @class([$__VIEW_ID__ . '-e12142', 'tab-content'])>
                        <h3 @class([$__VIEW_ID__ . '-e121421'])>{{ trans('site.home.usecase.item4_title') }}</h3>
                        <p @class([$__VIEW_ID__ . '-e121422'])>{{ trans('site.home.usecase.item4_desc') }}</p>
                    </div>
                </button>
            </div>
            
            <div @class([$__VIEW_ID__ . '-e122', 'usecase-tab-panel'])>
                @startMarker('reactive', 'e122r1', ['stateKey' => ['activeUsecase'], 'type' => 'if'])
                @if($activeUsecase === 0)
<div @class([$__VIEW_ID__ . '-e122r1k11', 'usecase-mockup', 'mockup-admin'])>
                    <div @class([$__VIEW_ID__ . '-e122r1k111', 'mockup-header'])>
                        <div @class([$__VIEW_ID__ . '-e122r1k1111', 'dots'])><i @class([$__VIEW_ID__ . '-e122r1k11111'])></i><i @class([$__VIEW_ID__ . '-e122r1k11112'])></i><i @class([$__VIEW_ID__ . '-e122r1k11113'])></i></div>
                        <div @class([$__VIEW_ID__ . '-e122r1k1112', 'title'])>User Management</div>
                    </div>
                    <div @class([$__VIEW_ID__ . '-e122r1k112', 'mockup-body'])>
                        <div @class([$__VIEW_ID__ . '-e122r1k1121', 'mockup-toolbar'])>
                            <div @class([$__VIEW_ID__ . '-e122r1k11211', 'mockup-search'])>🔍 Search users...</div>
                            <div @class([$__VIEW_ID__ . '-e122r1k11212', 'mockup-btn'])>Add New</div>
                        </div>
                        <div @class([$__VIEW_ID__ . '-e122r1k1122', 'mockup-table'])>
                            <div @class([$__VIEW_ID__ . '-e122r1k11221', 'mockup-tr', 'head'])><span @class([$__VIEW_ID__ . '-e122r1k112211'])>Name</span><span @class([$__VIEW_ID__ . '-e122r1k112212'])>Role</span><span @class([$__VIEW_ID__ . '-e122r1k112213'])>Status</span><span @class([$__VIEW_ID__ . '-e122r1k112214'])>Action</span></div>
                            <div @class([$__VIEW_ID__ . '-e122r1k11222', 'mockup-tr'])><span @class([$__VIEW_ID__ . '-e122r1k112221'])>John Doe</span><span @class([$__VIEW_ID__ . '-e122r1k112222'])>Admin</span><span @class([$__VIEW_ID__ . '-e122r1k112223', 'badge', 'active'])>Active</span><span @class([$__VIEW_ID__ . '-e122r1k112224', 'action'])>Edit</span></div>
                            <div @class([$__VIEW_ID__ . '-e122r1k11223', 'mockup-tr'])><span @class([$__VIEW_ID__ . '-e122r1k112231'])>Jane Smith</span><span @class([$__VIEW_ID__ . '-e122r1k112232'])>Editor</span><span @class([$__VIEW_ID__ . '-e122r1k112233', 'badge', 'inactive'])>Inactive</span><span @class([$__VIEW_ID__ . '-e122r1k112234', 'action'])>Edit</span></div>
                            <div @class([$__VIEW_ID__ . '-e122r1k11224', 'mockup-tr'])><span @class([$__VIEW_ID__ . '-e122r1k112241'])>Mike Ross</span><span @class([$__VIEW_ID__ . '-e122r1k112242'])>User</span><span @class([$__VIEW_ID__ . '-e122r1k112243', 'badge', 'active'])>Active</span><span @class([$__VIEW_ID__ . '-e122r1k112244', 'action'])>Edit</span></div>
                        </div>
                    </div>
                </div>
                
                @elseif($activeUsecase === 1)
<div @class([$__VIEW_ID__ . '-e122r1k21', 'usecase-mockup', 'mockup-shop'])>
                    <div @class([$__VIEW_ID__ . '-e122r1k211', 'mockup-header'])>
                        <div @class([$__VIEW_ID__ . '-e122r1k2111', 'dots'])><i @class([$__VIEW_ID__ . '-e122r1k21111'])></i><i @class([$__VIEW_ID__ . '-e122r1k21112'])></i><i @class([$__VIEW_ID__ . '-e122r1k21113'])></i></div>
                        <div @class([$__VIEW_ID__ . '-e122r1k2112', 'title'])>Shop / Laptops</div>
                    </div>
                    <div @class([$__VIEW_ID__ . '-e122r1k212', 'mockup-body'])>
                        <div @class([$__VIEW_ID__ . '-e122r1k2121', 'mockup-grid'])>
                            <div @class([$__VIEW_ID__ . '-e122r1k21211', 'mockup-card'])>
                                <div @class([$__VIEW_ID__ . '-e122r1k212111', 'card-img'])>💻</div>
                                <div @class([$__VIEW_ID__ . '-e122r1k212112', 'card-title'])>MacBook Pro 16"</div>
                                <div @class([$__VIEW_ID__ . '-e122r1k212113', 'card-price'])>$2,499</div>
                                <div @class([$__VIEW_ID__ . '-e122r1k212114', 'card-btn'])>Buy Now</div>
                            </div>
                            <div @class([$__VIEW_ID__ . '-e122r1k21212', 'mockup-card'])>
                                <div @class([$__VIEW_ID__ . '-e122r1k212121', 'card-img'])>💻</div>
                                <div @class([$__VIEW_ID__ . '-e122r1k212122', 'card-title'])>ThinkPad X1 Carbon</div>
                                <div @class([$__VIEW_ID__ . '-e122r1k212123', 'card-price'])>$1,899</div>
                                <div @class([$__VIEW_ID__ . '-e122r1k212124', 'card-btn'])>Buy Now</div>
                            </div>
                        </div>
                    </div>
                </div>
                
                @elseif($activeUsecase === 2)
<div @class([$__VIEW_ID__ . '-e122r1k31', 'usecase-mockup', 'mockup-platform'])>
                    <div @class([$__VIEW_ID__ . '-e122r1k311', 'mockup-header'])>
                        <div @class([$__VIEW_ID__ . '-e122r1k3111', 'dots'])><i @class([$__VIEW_ID__ . '-e122r1k31111'])></i><i @class([$__VIEW_ID__ . '-e122r1k31112'])></i><i @class([$__VIEW_ID__ . '-e122r1k31113'])></i></div>
                        <div @class([$__VIEW_ID__ . '-e122r1k3112', 'title'])>Multi-Context Architecture</div>
                    </div>
                    <div @class([$__VIEW_ID__ . '-e122r1k312', 'mockup-body', 'layout-split'])>
                       <div @class([$__VIEW_ID__ . '-e122r1k3121', 'mockup-sidebar'])>
                           <div @class([$__VIEW_ID__ . '-e122r1k31211', 'sidebar-item', 'active'])>🌐 Web (Public SSR)</div>
                           <div @class([$__VIEW_ID__ . '-e122r1k31212', 'sidebar-item'])>🛡️ Admin (Protected)</div>
                           <div @class([$__VIEW_ID__ . '-e122r1k31213', 'sidebar-item'])>📱 Mobile (PWA/Hybrid)</div>
                       </div>
                       <div @class([$__VIEW_ID__ . '-e122r1k3122', 'mockup-content-area'])>
                           <div @class([$__VIEW_ID__ . '-e122r1k31221', 'platform-box'])>
                               <h4 @class([$__VIEW_ID__ . '-e122r1k312211'])>Shared Core (Laravel)</h4>
                               <div @class([$__VIEW_ID__ . '-e122r1k312212', 'tags'])><span @class([$__VIEW_ID__ . '-e122r1k3122121'])>Models</span><span @class([$__VIEW_ID__ . '-e122r1k3122122'])>Policies</span><span @class([$__VIEW_ID__ . '-e122r1k3122123'])>Services</span><span @class([$__VIEW_ID__ . '-e122r1k3122124'])>Database</span></div>
                           </div>
                       </div>
                    </div>
                </div>
                
                @elseif($activeUsecase === 3)
<div @class([$__VIEW_ID__ . '-e122r1k41', 'usecase-mockup', 'mockup-code'])>
                    <div @class([$__VIEW_ID__ . '-e122r1k411', 'mockup-header'])>
                        <div @class([$__VIEW_ID__ . '-e122r1k4111', 'dots'])><i @class([$__VIEW_ID__ . '-e122r1k41111'])></i><i @class([$__VIEW_ID__ . '-e122r1k41112'])></i><i @class([$__VIEW_ID__ . '-e122r1k41113'])></i></div>
                        <div @class([$__VIEW_ID__ . '-e122r1k4112', 'title'])>counter.sao</div>
                    </div>
                    <div @class([$__VIEW_ID__ . '-e122r1k412', 'mockup-body'])>
<div @class([$__VIEW_ID__ . '-e122r1k4121', 'mockup-code-lines']) @attr(['style' => 'font-family: monospace; font-size: 13px; line-height: 1.6;'])>
    <div @class([$__VIEW_ID__ . '-e122r1k41211']) @attr(['style' => 'display: block;'])><span @class([$__VIEW_ID__ . '-e122r1k412111', 'token', 'keyword'])><span @class([$__VIEW_ID__ . '-e122r1k4121111'])>@</span>states</span><span @class([$__VIEW_ID__ . '-e122r1k412112', 'token', 'punctuation'])>({</span><span @class([$__VIEW_ID__ . '-e122r1k412113', 'token', 'property']) @attr(['style' => 'margin-left: 0.5em;'])>count</span><span @class([$__VIEW_ID__ . '-e122r1k412114', 'token', 'punctuation'])>:</span><span @class([$__VIEW_ID__ . '-e122r1k412115', 'token', 'number']) @attr(['style' => 'margin-left: 0.5em;'])>0</span><span @class([$__VIEW_ID__ . '-e122r1k412116', 'token', 'punctuation']) @attr(['style' => 'margin-left: 0.5em;'])>})</span></div>
    <div @class([$__VIEW_ID__ . '-e122r1k41212']) @attr(['style' => 'display: block; min-height: 1.6em;'])></div>
    <div @class([$__VIEW_ID__ . '-e122r1k41213']) @attr(['style' => 'display: block;'])><span @class([$__VIEW_ID__ . '-e122r1k412131', 'token', 'tag'])>&lt;template&gt;</span></div>
    <div @class([$__VIEW_ID__ . '-e122r1k41214']) @attr(['style' => 'display: block; padding-left: 2em;'])><span @class([$__VIEW_ID__ . '-e122r1k412141', 'token', 'tag'])>&lt;div&gt;</span></div>
    <div @class([$__VIEW_ID__ . '-e122r1k41215']) @attr(['style' => 'display: block; padding-left: 4em;'])><span @class([$__VIEW_ID__ . '-e122r1k412151', 'token', 'tag'])>&lt;h3&gt;</span>Count:<span @class([$__VIEW_ID__ . '-e122r1k412152', 'token', 'punctuation']) @attr(['style' => 'margin-left: 0.5em;'])><span @class([$__VIEW_ID__ . '-e122r1k4121521'])>{</span>{</span><span @class([$__VIEW_ID__ . '-e122r1k412153', 'token', 'property']) @attr(['style' => 'margin-left: 0.5em;'])>count</span><span @class([$__VIEW_ID__ . '-e122r1k412154', 'token', 'punctuation']) @attr(['style' => 'margin-left: 0.5em;'])>}<span @class([$__VIEW_ID__ . '-e122r1k4121541'])>}</span></span><span @class([$__VIEW_ID__ . '-e122r1k412155', 'token', 'tag'])>&lt;/h3&gt;</span></div>
    <div @class([$__VIEW_ID__ . '-e122r1k41216']) @attr(['style' => 'display: block; padding-left: 4em;'])><span @class([$__VIEW_ID__ . '-e122r1k412161', 'token', 'tag'])>&lt;button</span><span @class([$__VIEW_ID__ . '-e122r1k412162', 'token', 'attr-name']) @attr(['style' => 'margin-left: 0.5em;'])><span @class([$__VIEW_ID__ . '-e122r1k4121621'])>@</span>click</span><span @class([$__VIEW_ID__ . '-e122r1k412163', 'token', 'punctuation'])>(</span><span @class([$__VIEW_ID__ . '-e122r1k412164', 'token', 'function'])>setCount</span><span @class([$__VIEW_ID__ . '-e122r1k412165', 'token', 'punctuation'])>(</span><span @class([$__VIEW_ID__ . '-e122r1k412166', 'token', 'property'])>count</span><span @class([$__VIEW_ID__ . '-e122r1k412167', 'token', 'operator']) @attr(['style' => 'margin-left: 0.5em;'])>+</span><span @class([$__VIEW_ID__ . '-e122r1k412168', 'token', 'number']) @attr(['style' => 'margin-left: 0.5em;'])>1</span><span @class([$__VIEW_ID__ . '-e122r1k412169', 'token', 'punctuation'])>))</span><span @class([$__VIEW_ID__ . '-e122r1k41216e10_', 'token', 'tag'])>&gt;</span>+<span @class([$__VIEW_ID__ . '-e122r1k41216e11_', 'token', 'tag'])>&lt;/button&gt;</span></div>
    <div @class([$__VIEW_ID__ . '-e122r1k41217']) @attr(['style' => 'display: block; min-height: 1.6em;'])></div>
    <div @class([$__VIEW_ID__ . '-e122r1k41218']) @attr(['style' => 'display: block; padding-left: 4em;'])><span @class([$__VIEW_ID__ . '-e122r1k412181', 'token', 'tag'])>&lt;p</span><span @class([$__VIEW_ID__ . '-e122r1k412182', 'token', 'attr-name']) @attr(['style' => 'margin-left: 0.5em;'])>#if</span><span @class([$__VIEW_ID__ . '-e122r1k412183', 'token', 'punctuation'])>=</span><span @class([$__VIEW_ID__ . '-e122r1k412184', 'token', 'string'])>"count &gt; 10"</span><span @class([$__VIEW_ID__ . '-e122r1k412185', 'token', 'tag'])>&gt;</span>You clicked many times!<span @class([$__VIEW_ID__ . '-e122r1k412186', 'token', 'tag'])>&lt;/p&gt;</span></div>
    <div @class([$__VIEW_ID__ . '-e122r1k41219']) @attr(['style' => 'display: block; padding-left: 2em;'])><span @class([$__VIEW_ID__ . '-e122r1k412191', 'token', 'tag'])>&lt;/div&gt;</span></div>
    <div @class([$__VIEW_ID__ . '-e122r1k4121e10_']) @attr(['style' => 'display: block;'])><span @class([$__VIEW_ID__ . '-e122r1k4121e10_1', 'token', 'tag'])>&lt;/template&gt;</span></div>
</div>
                    </div>
                </div>
@endif
@endMarker('reactive', 'e122r1')
            </div>
        </div>

        <div @class([$__VIEW_ID__ . '-e13', 'ov-note', 'ov-note--warn']) @attr(['style' => 'margin-top: 30px;'])>
            <strong @class([$__VIEW_ID__ . '-e131'])>{{ trans('site.home.usecase.warn_title') }}</strong> {{ trans('site.home.usecase.warn_desc') }}
        </div>
    </section>
@endWrapper
