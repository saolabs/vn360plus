@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($pageTheme =  'classic', $authUser =  [], $csrfToken =  '', $flashNotice =  '')
@await
@extends($__layout__ . "y360", [ 'pageTheme'=> $pageTheme, 'authUser'=> $authUser, 'csrfToken'=> $csrfToken, 'flashNotice'=> $flashNotice ])
    @section('html:lang', 'vi')
    @section('meta:title', 'Tin nhắn — ' . $__site['general']['website_name'])
    @block('content')
        <!-- Cửa sổ theo Buzz! Messenger. Nội dung do services/ChatPage.ts dựng; view chỉ giữ các khung rỗng. -->
        <div @class([$__VIEW_ID__ . '-scontent-1', 'y360-welcome', 'y360-chat']) @attr(['data-chat' => true, 'data-csrf' => $csrfToken, 'data-me' => $authUser['username'], 'data-me-name' => $authUser['display_name']])>
            <aside @class([$__VIEW_ID__ . '-scontent-11', 'ym'])>
                <div @class([$__VIEW_ID__ . '-scontent-111', 'ym-title'])><span @class([$__VIEW_ID__ . '-scontent-1111'])>Bạn bè</span></div>
                <div @class([$__VIEW_ID__ . '-scontent-112', 'ym-body'])>
                    <input @class([$__VIEW_ID__ . '-scontent-1121', 'ym-search']) @attr(['type' => 'search', 'data-chat-search' => true, 'placeholder' => 'Tìm bạn', 'aria-label' => 'Tìm bạn'])>
                    <div @class([$__VIEW_ID__ . '-scontent-1122', 'ym-friends']) @attr(['data-chat-friends' => true])></div>
                </div>
            </aside>
            <section @class([$__VIEW_ID__ . '-scontent-12', 'ym', 'ym-window']) @attr(['data-chat-window' => true])>
                <div @class([$__VIEW_ID__ . '-scontent-121', 'ym-title'])>
                    <button @class([$__VIEW_ID__ . '-scontent-1211', 'ym-back']) @attr(['type' => 'button', 'data-chat-back' => true, 'aria-label' => 'Về danh sách bạn bè'])>‹</button>
                    <i @class([$__VIEW_ID__ . '-scontent-1212', 'ym-status']) @attr(['data-chat-status' => true])></i>
                    <span @class([$__VIEW_ID__ . '-scontent-1213']) @attr(['data-chat-title' => true])>Tin nhắn</span>
                </div>
                <div @class([$__VIEW_ID__ . '-scontent-122', 'ym-body'])>
                    <div @class([$__VIEW_ID__ . '-scontent-1221', 'ym-bar'])>
                        <button @class([$__VIEW_ID__ . '-scontent-12211']) @attr(['type' => 'button', 'aria-disabled' => 'true', 'title' => 'Gọi video (chưa hỗ trợ)'])><i @class([$__VIEW_ID__ . '-scontent-122111', 'ym-i-video'])></i>Gọi video</button>
                        <button @class([$__VIEW_ID__ . '-scontent-12212']) @attr(['type' => 'button', 'aria-disabled' => 'true', 'title' => 'Gọi thoại (chưa hỗ trợ)'])><i @class([$__VIEW_ID__ . '-scontent-122121', 'ym-i-voice'])></i>Gọi thoại</button>
                        <span @class([$__VIEW_ID__ . '-scontent-12213', 'ym-grow'])></span>
                        <button @class([$__VIEW_ID__ . '-scontent-12214']) @attr(['type' => 'button', 'aria-disabled' => 'true', 'title' => 'IMVironment (chưa hỗ trợ)'])><i @class([$__VIEW_ID__ . '-scontent-122141', 'ym-i-imvironment'])></i>IMVironment</button>
                        <a @class([$__VIEW_ID__ . '-scontent-12215']) @attr(['data-chat-blog' => true, 'href' => '/ban-be'])><i @class([$__VIEW_ID__ . '-scontent-122151', 'ym-i-activities'])></i>Blog</a>
                        <a @class([$__VIEW_ID__ . '-scontent-12216']) @attr(['data-chat-album' => true, 'href' => '/ban-be'])><i @class([$__VIEW_ID__ . '-scontent-122161', 'ym-i-photos'])></i>Ảnh</a>
                    </div>
                    <div @class([$__VIEW_ID__ . '-scontent-1222', 'ym-friendbar']) @attr(['data-chat-friendbar' => true, 'hidden' => true])>
                        <i @class([$__VIEW_ID__ . '-scontent-12221', 'ym-status']) @attr(['data-chat-status' => true])></i><b @class([$__VIEW_ID__ . '-scontent-12222']) @attr(['data-chat-name' => true])></b><span @class([$__VIEW_ID__ . '-scontent-12223']) @attr(['data-chat-tagline' => true])></span>
                    </div>
                    <div @class([$__VIEW_ID__ . '-scontent-1223', 'ym-main'])>
                        <div @class([$__VIEW_ID__ . '-scontent-12231', 'ym-left'])>
                            <div @class([$__VIEW_ID__ . '-scontent-122311', 'ym-history']) @attr(['data-chat-log' => true, 'aria-live' => 'polite'])></div>
                            <p @class([$__VIEW_ID__ . '-scontent-122312', 'ym-error']) @attr(['data-chat-error' => true, 'role' => 'alert', 'hidden' => true])></p>
                            <form @class([$__VIEW_ID__ . '-scontent-122313', 'ym-panel']) @attr(['data-chat-form' => true, 'inert' => true])>
                                <div @class([$__VIEW_ID__ . '-scontent-1223131', 'ym-tools'])>
                                    <button @class([$__VIEW_ID__ . '-scontent-12231311']) @attr(['type' => 'button', 'data-chat-panel' => 'emoji', 'aria-pressed' => 'false', 'title' => 'Biểu tượng cảm xúc', 'aria-label' => 'Biểu tượng cảm xúc'])><i @class([$__VIEW_ID__ . '-scontent-122313111', 'ym-i-emoticon'])></i></button>
                                    <button @class([$__VIEW_ID__ . '-scontent-12231312']) @attr(['type' => 'button', 'data-chat-panel' => 'audibles', 'aria-pressed' => 'false', 'title' => 'Âm thanh vui', 'aria-label' => 'Âm thanh vui'])><i @class([$__VIEW_ID__ . '-scontent-122313121', 'ym-i-audibles'])></i></button>
                                    <button @class([$__VIEW_ID__ . '-scontent-12231313']) @attr(['type' => 'button', 'data-chat-panel' => 'format', 'aria-pressed' => 'false', 'title' => 'Định dạng chữ', 'aria-label' => 'Định dạng chữ'])><i @class([$__VIEW_ID__ . '-scontent-122313131', 'ym-i-format'])></i></button>
                                    <button @class([$__VIEW_ID__ . '-scontent-12231314']) @attr(['type' => 'button', 'data-chat-buzz' => true, 'title' => 'BUZZ!', 'aria-label' => 'BUZZ!'])><i @class([$__VIEW_ID__ . '-scontent-122313141', 'ym-i-buzz'])></i></button>
                                    <button @class([$__VIEW_ID__ . '-scontent-12231315']) @attr(['type' => 'button', 'data-chat-attach' => true, 'title' => 'Gửi ảnh (tối đa 5 MB, GIF 2 MB; có thể dán hoặc kéo thả)', 'aria-label' => 'Gửi ảnh'])><i @class([$__VIEW_ID__ . '-scontent-122313151', 'ym-i-sendfile'])></i></button>
                                    <input @class([$__VIEW_ID__ . '-scontent-12231316']) @attr(['type' => 'file', 'data-chat-file' => true, 'accept' => 'image/png,image/jpeg,image/gif,image/webp', 'multiple' => true, 'tabindex' => '-1', 'aria-label' => 'Chọn ảnh', 'hidden' => true])>
                                </div>
                                <div @class([$__VIEW_ID__ . '-scontent-1223132', 'ym-pop']) @attr(['data-chat-pop' => 'audibles', 'role' => 'dialog', 'aria-label' => 'Âm thanh vui', 'hidden' => true])></div>
                                <div @class([$__VIEW_ID__ . '-scontent-1223133', 'ym-pop', 'ym-font']) @attr(['data-chat-pop' => 'format', 'role' => 'dialog', 'aria-label' => 'Định dạng chữ', 'hidden' => true])></div>
                                <div @class([$__VIEW_ID__ . '-scontent-1223134', 'ym-queue']) @attr(['data-chat-queue' => true, 'aria-label' => 'Ảnh chờ gửi', 'hidden' => true])></div>
                                <div @class([$__VIEW_ID__ . '-scontent-1223135', 'ym-input'])>
                                    <textarea @class([$__VIEW_ID__ . '-scontent-12231351']) @attr(['data-chat-input' => true, 'rows' => '2', 'maxlength' => '2000', 'aria-label' => 'Tin nhắn'])></textarea>
                                    <button @class([$__VIEW_ID__ . '-scontent-12231352', 'ym-push']) @attr(['type' => 'submit'])>Gửi</button>
                                </div>
                            </form>
                        </div>
                        <div @class([$__VIEW_ID__ . '-scontent-12232', 'ym-display']) @attr(['data-chat-display' => true, 'hidden' => true])>
                            <img @class([$__VIEW_ID__ . '-scontent-122321', 'ym-them']) @attr(['data-chat-avatar' => true, 'alt' => ''])>
                            <div @class([$__VIEW_ID__ . '-scontent-122322'])>
                                <button @class([$__VIEW_ID__ . '-scontent-1223221']) @attr(['type' => 'button', 'data-chat-images' => true, 'title' => 'Ẩn/hiện ảnh đại diện', 'aria-label' => 'Ẩn/hiện ảnh đại diện'])><i @class([$__VIEW_ID__ . '-scontent-12232211', 'ym-i-display'])></i></button>
                                <img @class([$__VIEW_ID__ . '-scontent-1223222', 'ym-me']) @attr(['src' => $authUser['avatar_url'], 'alt' => ''])>
                            </div>
                        </div>
                    </div>
                    <div @class([$__VIEW_ID__ . '-scontent-1224', 'ym-foot'])>
                        <span @class([$__VIEW_ID__ . '-scontent-12241']) @attr(['data-chat-foot' => true])></span>
                        <button @class([$__VIEW_ID__ . '-scontent-12242']) @attr(['type' => 'button', 'data-chat-mute' => true])></button>
                    </div>
                </div>
            </section>
            <dialog @class([$__VIEW_ID__ . '-scontent-13', 'ym-viewer']) @attr(['data-chat-viewer' => true, 'aria-label' => 'Xem ảnh'])><img @class([$__VIEW_ID__ . '-scontent-131']) @attr(['alt' => ''])></dialog>
        </div>
    @endblock
