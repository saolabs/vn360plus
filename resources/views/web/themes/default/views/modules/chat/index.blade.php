@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($pageTheme =  'classic', $authUser =  [], $csrfToken =  '', $flashNotice =  '')
@await
@extends($__layout__ . "y360", [ 'pageTheme'=> $pageTheme, 'authUser'=> $authUser, 'csrfToken'=> $csrfToken, 'flashNotice'=> $flashNotice ])
    @section('html:lang', 'vi')
    @section('meta:title', 'Tin nhắn — ' . $__site['general']['website_name'])
    @block('content')
        <!-- Nội dung hai khung do services/ChatPage.ts dựng; view chỉ giữ các khung rỗng. -->
        <div @class([$__VIEW_ID__ . '-scontent-1', 'y360-welcome', 'y360-chat']) @attr(['data-chat' => true, 'data-csrf' => $csrfToken, 'data-me' => $authUser['username']])>
            <aside @class([$__VIEW_ID__ . '-scontent-11'])>
                <section @class([$__VIEW_ID__ . '-scontent-111', 'y360-box'])>
                    <div @class([$__VIEW_ID__ . '-scontent-1111', 'y360-box-head'])><span @class([$__VIEW_ID__ . '-scontent-11111'])>Bạn bè</span></div>
                    <div @class([$__VIEW_ID__ . '-scontent-1112', 'y360-box-body'])>
                        <input @class([$__VIEW_ID__ . '-scontent-11121', 'y360-input']) @attr(['type' => 'search', 'data-chat-search' => true, 'placeholder' => 'Tìm bạn', 'aria-label' => 'Tìm bạn'])>
                        <div @class([$__VIEW_ID__ . '-scontent-11122', 'y360-chat-friends']) @attr(['data-chat-friends' => true])></div>
                    </div>
                </section>
            </aside>
            <div @class([$__VIEW_ID__ . '-scontent-12'])>
                <section @class([$__VIEW_ID__ . '-scontent-121', 'y360-box'])>
                    <div @class([$__VIEW_ID__ . '-scontent-1211', 'y360-box-head'])>
                        <button @class([$__VIEW_ID__ . '-scontent-12111', 'y360-chat-back']) @attr(['type' => 'button', 'data-chat-back' => true, 'aria-label' => 'Về danh sách bạn bè'])>‹</button>
                        <span @class([$__VIEW_ID__ . '-scontent-12112']) @attr(['data-chat-title' => true])>Tin nhắn</span>
                        <a @class([$__VIEW_ID__ . '-scontent-12113']) @attr(['data-chat-blog' => true, 'href' => '/ban-be'])>Sổ bạn bè</a>
                    </div>
                    <div @class([$__VIEW_ID__ . '-scontent-1212', 'y360-box-body'])>
                        <div @class([$__VIEW_ID__ . '-scontent-12121', 'y360-chat-log']) @attr(['data-chat-log' => true, 'aria-live' => 'polite'])></div>
                        <p @class([$__VIEW_ID__ . '-scontent-12122', 'y360-chat-error']) @attr(['data-chat-error' => true, 'role' => 'alert', 'hidden' => true])></p>
                        <form @class([$__VIEW_ID__ . '-scontent-12123', 'y360-chat-form']) @attr(['data-chat-form' => true, 'hidden' => true])>
                            <button @class([$__VIEW_ID__ . '-scontent-121231', 'y360-btn', 'y360-btn-secondary']) @attr(['type' => 'button', 'data-chat-buzz' => true, 'title' => 'Rung khung chat của bạn ấy'])>BUZZ!</button>
                            <button @class([$__VIEW_ID__ . '-scontent-121232', 'y360-btn', 'y360-btn-secondary']) @attr(['type' => 'button', 'data-chat-faces' => true, 'title' => 'Chèn mặt cười', 'aria-label' => 'Chèn mặt cười'])>☺</button>
                            <textarea @class([$__VIEW_ID__ . '-scontent-121233', 'y360-textarea']) @attr(['data-chat-input' => true, 'rows' => '1', 'maxlength' => '2000', 'placeholder' => 'Nhập tin nhắn…', 'aria-label' => 'Tin nhắn'])></textarea>
                            <button @class([$__VIEW_ID__ . '-scontent-121234', 'y360-btn']) @attr(['type' => 'submit'])>Gửi</button>
                        </form>
                    </div>
                </section>
            </div>
        </div>
    @endblock
