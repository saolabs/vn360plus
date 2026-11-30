import { pollCursor, splitFaces, type ChatMessage } from '../../resources/saola/web/app/services/ChatPage';

const m = (id: number, from: string, read = false) => ({ id, from, read_at: read ? 'x' : null }) as ChatMessage;

describe('pollCursor', () => {
    it('lùi tới tin chưa được xem nhưng không quá 40 tin', () => {
        expect(pollCursor([], 'an')).toBe(0);
        expect(pollCursor([m(1, 'an', true), m(2, 'binh')], 'an')).toBe(2);
        expect(pollCursor([m(1, 'an', true), m(5, 'an'), m(9, 'binh')], 'an')).toBe(4);
        const long = Array.from({ length: 100 }, (_, i) => m(i + 1, 'an'));
        expect(pollCursor(long, 'an')).toBe(61);
    });
});

describe('splitFaces', () => {
    it('đổi mã Yahoo, giữ nguyên địa chỉ web và chữ dính liền', () => {
        expect(splitFaces('vui :)) quá')).toEqual([{ text: 'vui ' }, { text: ':))', face: expect.any(Number) }, { text: ' quá' }]);
        expect(splitFaces('xem http://a.vn/x:) nhé').some((p) => p.face)).toBe(false);
        expect(splitFaces('tỉ lệ 1:S2').some((p) => p.face)).toBe(false);
    });
});
