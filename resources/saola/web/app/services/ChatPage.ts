/**
 * Trang Tin nhắn: danh sách bạn bên trái, hội thoại bên phải.
 * ponytail: hỏi tin mới mỗi 3 giây; đông người dùng thì chuyển sang socket Reverb (kênh private-chat.{id} đã có,
 * cần cho phiên web ký kênh).
 */
import faces from './emoticons.json';

export type ChatMessage = { id: number; from: string; to: string; type: string; body: string; sent_at: string; read_at: string | null };
type Friend = { username: string; name: string; avatar_url: string; online: boolean; unread: number; last_message: ChatMessage | null };

const BASE = '/tin-nhan/du-lieu/friends';
const FACES = new Map<string, number>();
for (const face of faces) for (const code of face.codes) if (!FACES.has(code)) FACES.set(code, face.id);
// Cùng luật với App\Support\Emoticons: mã dài thắng, địa chỉ web giữ nguyên, mã dính chữ/số thì không đổi.
const FACE_RE = new RegExp('((?:https?://|www\\.)\\S+|' + [...FACES.keys()].sort((a, b) => b.length - a.length).map((code) => {
    const quoted = code.replace(/[.*+?^${}()|[\]\\\-]/g, (c) => (c === '-' ? '\\x2d' : '\\' + c));
    const endsWord = /[A-Za-z0-9]$/.test(code);
    const before = /^[A-Za-z0-9]/.test(code) ? '(?<![\\p{L}\\p{N}])' : endsWord ? '(?<!\\p{N})' : '';
    return before + quoted + (endsWord ? '(?![\\p{L}\\p{N}])' : '');
}).join('|') + ')', 'u');

/** Tách tin thành chữ và mặt cười (`face` là số ảnh Yahoo). */
export function splitFaces(text: string): { text: string; face?: number }[] {
    return text.split(FACE_RE).filter(Boolean).map((part) => ({ text: part, face: FACES.get(part) }));
}
const PAGE = 50;

/**
 * Mốc `after` cho lần hỏi kế: lùi tới tin mình gửi mà bạn chưa xem (để cập nhật «Đã xem»),
 * nhưng không lùi quá 40 tin, vì máy chủ chỉ trả 50 tin một lần.
 */
export function pollCursor(messages: ChatMessage[], me: string): number {
    if (!messages.length) return 0;
    const unseen = messages.find((m) => m.from === me && !m.read_at);
    const last = messages[messages.length - 1].id;
    const floor = messages[messages.length - 40]?.id ?? 0;
    return unseen ? Math.max(unseen.id - 1, floor) : last;
}

function el<K extends keyof HTMLElementTagNameMap>(tag: K, className = '', text = ''): HTMLElementTagNameMap[K] {
    const node = document.createElement(tag);
    node.className = className;
    node.textContent = text; // chữ của người dùng luôn đi qua textContent
    return node;
}

const clock = (iso: string) => new Date(iso).toLocaleTimeString('vi-VN', { hour: '2-digit', minute: '2-digit' });
const day = (iso: string) => new Date(iso).toLocaleDateString('vi-VN');
const preview = (m: ChatMessage, me: string) => (m.from === me ? 'Bạn: ' : '') + (m.type === 'buzz' ? 'BUZZ!!!' : m.body);

export function mountChatPage(): void {
    const root = document.querySelector<HTMLElement>('[data-chat]');
    if (!root || root.dataset.bound) return;
    root.dataset.bound = '1';

    const part = <T extends HTMLElement = HTMLElement>(name: string) => root.querySelector<T>(`[data-chat-${name}]`)!;
    const list = part('friends'), log = part('log'), title = part('title'), blog = part<HTMLAnchorElement>('blog');
    const form = part<HTMLFormElement>('form'), input = part<HTMLTextAreaElement>('input'), search = part<HTMLInputElement>('search'), error = part('error');
    const me = root.dataset.me || '';

    let friends: Friend[] = [];
    let active = '';
    let messages = new Map<number, ChatMessage>();
    let hasOlder = false;
    let sending = false;
    let polling = false;
    let ticks = 0;

    async function api<T>(path: string, body?: object): Promise<T> {
        const response = await fetch(BASE + path, {
            method: body ? 'POST' : 'GET',
            credentials: 'same-origin',
            headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': root!.dataset.csrf || '', ...(body ? { 'Content-Type': 'application/json' } : {}) },
            body: body ? JSON.stringify(body) : undefined,
        });
        if (response.status === 401 || response.status === 419) location.assign('/dang-nhap');
        if (!response.ok) throw new Error(response.status === 429 ? 'Bạn gửi nhanh quá, chờ một chút nhé.' : response.status === 404 ? 'Hai bạn không còn là bạn bè.' : 'Không kết nối được, thử lại nhé.');
        return (await response.json()).data as T;
    }

    const fail = (reason: unknown) => {
        error.textContent = reason instanceof Error ? reason.message : String(reason);
        error.hidden = false;
    };

    const ordered = () => [...messages.values()].sort((a, b) => a.id - b.id);

    function renderFriends(): void {
        const query = search.value.trim().toLowerCase();
        const shown = friends.filter((f) => `${f.name} ${f.username}`.toLowerCase().includes(query));
        list.replaceChildren(...shown.map((f) => {
            const row = el('button', `y360-chat-friend${f.username === active ? ' is-active' : ''}${f.unread ? ' is-unread' : ''}`);
            row.type = 'button';
            const face = el('span', `y360-chat-face${f.online ? ' is-online' : ''}`);
            const img = el('img');
            img.src = f.avatar_url;
            img.alt = '';
            face.append(img);
            const text = el('span', 'y360-chat-who');
            text.append(el('strong', '', f.name), el('small', '', f.last_message ? preview(f.last_message, me) : 'Chưa có tin nhắn'));
            row.append(face, text);
            if (f.unread) row.append(el('b', 'y360-chat-unread', String(f.unread)));
            row.addEventListener('click', () => void open(f.username));
            return row;
        }));
        if (!shown.length) {
            const empty = el('p', '', friends.length ? 'Không tìm thấy bạn nào.' : 'Chưa có bạn bè để trò chuyện. ');
            if (!friends.length) {
                const link = el('a', '', 'Ghé Cộng đồng làm quen');
                link.href = '/cong-dong';
                empty.append(link);
            }
            list.append(empty);
        }
    }

    function renderLog(stick: boolean): void {
        const atBottom = log.scrollHeight - log.scrollTop - log.clientHeight < 60;
        const items = ordered();
        const nodes: HTMLElement[] = [];
        if (hasOlder) {
            const older = el('button', 'y360-chat-older', 'Xem tin cũ hơn');
            older.type = 'button';
            older.addEventListener('click', () => void loadOlder());
            nodes.push(older);
        }
        let previousDay = '';
        for (const m of items) {
            if (day(m.sent_at) !== previousDay) nodes.push(el('p', 'y360-chat-day', (previousDay = day(m.sent_at))));
            const bubble = el('div', `y360-chat-msg${m.from === me ? ' is-mine' : ''}${m.type === 'buzz' ? ' is-buzz' : ''}`);
            const content = el('span');
            if (m.type === 'buzz') content.textContent = 'BUZZ!!!';
            else content.append(...splitFaces(m.body).map((part) => {
                if (!part.face) return document.createTextNode(part.text);
                const img = el('img', 'y360-smiley');
                img.src = `/static/saola/emoticons/${part.face}.gif`;
                img.alt = img.title = part.text;
                return img;
            }));
            bubble.append(content, el('time', '', clock(m.sent_at)));
            nodes.push(bubble);
        }
        const last = items[items.length - 1];
        if (last && last.from === me) nodes.push(el('p', 'y360-chat-seen', last.read_at ? 'Đã xem' : 'Đã gửi'));
        if (!items.length) nodes.push(el('p', 'y360-chat-day', active ? 'Hãy gửi lời chào đầu tiên.' : 'Chọn một người bạn để bắt đầu trò chuyện.'));
        log.replaceChildren(...nodes);
        if (stick || atBottom) log.scrollTop = log.scrollHeight;
    }

    /** Gộp tin vào khung đang mở; trả về các tin đến mới. */
    function merge(incoming: ChatMessage[]): ChatMessage[] {
        const fresh = incoming.filter((m) => m.from !== me && !messages.has(m.id));
        for (const m of incoming) messages.set(m.id, m);
        return fresh;
    }

    async function markRead(username: string): Promise<void> {
        const unread = ordered().filter((m) => m.from === username && !m.read_at);
        // Như Buzz!: chỉ tính đã đọc khi cửa sổ đang được dùng, không phải đang mở ở phía sau.
        if (!unread.length || document.hidden || !document.hasFocus()) return;
        const upTo = unread[unread.length - 1].id;
        await api(`/${encodeURIComponent(username)}/read`, { up_to: upTo });
        for (const m of unread) m.read_at = new Date().toISOString();
        const friend = friends.find((f) => f.username === username);
        if (friend) friend.unread = 0;
        renderFriends();
    }

    async function loadFriends(): Promise<void> {
        friends = await api<Friend[]>('');
        renderFriends();
    }

    async function open(username: string): Promise<void> {
        const friend = friends.find((f) => f.username === username);
        if (!friend) return;
        active = username;
        messages = new Map();
        hasOlder = false;
        error.hidden = true;
        title.textContent = friend.name;
        blog.href = `/${friend.username}`;
        blog.textContent = 'Xem blog';
        form.hidden = false;
        input.value = '';
        root!.classList.add('is-open');
        renderFriends();
        log.replaceChildren(el('p', 'y360-chat-day', 'Đang tải…'));
        try {
            const history = await api<ChatMessage[]>(`/${encodeURIComponent(username)}/messages`);
            if (active !== username) return; // đã bấm sang người khác
            merge(history);
            hasOlder = history.length === PAGE;
            renderLog(true);
            await markRead(username);
            if (matchMedia('(min-width: 721px)').matches) input.focus();
        } catch (reason) {
            fail(reason);
        }
    }

    async function loadOlder(): Promise<void> {
        const username = active, first = ordered()[0];
        if (!first) return;
        try {
            const older = await api<ChatMessage[]>(`/${encodeURIComponent(username)}/messages?before=${first.id}`);
            if (active !== username) return;
            const fromBottom = log.scrollHeight - log.scrollTop;
            for (const m of older) messages.set(m.id, m);
            hasOlder = older.length === PAGE;
            renderLog(false);
            log.scrollTop = log.scrollHeight - fromBottom;
        } catch (reason) {
            fail(reason);
        }
    }

    async function send(type: 'text' | 'buzz'): Promise<void> {
        const username = active, body = input.value.trim();
        if (!username || sending || (type === 'text' && !body)) return;
        sending = true;
        error.hidden = true;
        try {
            const sent = await api<ChatMessage>(`/${encodeURIComponent(username)}/messages`, { type, body, client_id: `web-${Date.now()}-${Math.random().toString(36).slice(2)}` });
            if (active !== username) return;
            if (type === 'text' && input.value.trim() === body) input.value = '';
            messages.set(sent.id, sent);
            renderLog(true);
            await loadFriends();
        } catch (reason) {
            fail(reason); // giữ nguyên chữ đang gõ để gửi lại
        } finally {
            sending = false;
        }
    }

    async function poll(): Promise<void> {
        if (!root!.isConnected) return void window.clearInterval(timer); // đã rời trang
        if (polling || document.hidden) return;
        polling = true;
        try {
            const username = active;
            if (username) {
                const before = JSON.stringify(ordered());
                const fresh = merge(await api<ChatMessage[]>(`/${encodeURIComponent(username)}/messages?after=${pollCursor(ordered(), me)}`));
                if (active === username) {
                    if (JSON.stringify(ordered()) !== before) renderLog(false);
                    if (fresh.some((m) => m.type === 'buzz')) {
                        root!.classList.remove('is-buzzed');
                        void root!.offsetWidth; // chạy lại hiệu ứng rung
                        root!.classList.add('is-buzzed');
                    }
                    await markRead(username);
                }
            }
            if (++ticks % 3 === 0) await loadFriends();
        } catch (reason) {
            fail(reason);
        } finally {
            polling = false;
        }
    }

    search.addEventListener('input', renderFriends);
    part('back').addEventListener('click', () => root.classList.remove('is-open'));
    part('faces').addEventListener('click', () => {
        root.classList.toggle('show-faces');
        input.focus(); // bảng mặt cười được dựng khi ô nhập nhận con trỏ
    });
    part('buzz').addEventListener('click', () => void send('buzz'));
    form.addEventListener('submit', (event) => {
        event.preventDefault();
        void send('text');
    });
    input.addEventListener('keydown', (event) => {
        // Enter gửi, Shift+Enter xuống dòng; đang gõ dấu tiếng Việt thì để bộ gõ xử lý.
        if (event.key === 'Enter' && !event.shiftKey && !event.isComposing) {
            event.preventDefault();
            void send('text');
        }
    });

    const timer = window.setInterval(() => void poll(), 3000);
    renderLog(false);
    loadFriends()
        .then(() => {
            const wanted = new URLSearchParams(location.search).get('voi');
            if (wanted) void open(wanted);
        })
        .catch(fail);
}
