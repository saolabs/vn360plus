import { bindImageShrink, fitSide, refuse, shrink } from '../../resources/saola/web/app/services/ImageShrink';

describe('ImageShrink', () => {
    it('giữ tỉ lệ, không phóng to', () => {
        expect(fitSide(4000, 3000)).toEqual([1920, 1440]);
        expect(fitSide(800, 600)).toEqual([800, 600]);
    });

    it('không đụng ảnh động, ảnh nhỏ và giữ bản gốc khi trình duyệt không nén được', async () => {
        for (const [type, size] of [['image/gif', 9e5], ['image/png', 100], ['image/jpeg', 9e5]] as const) {
            const file = new File([new Uint8Array(size)], 'a', { type });
            expect(await shrink(file)).toBe(file);
        }
    });

    it('từ chối tệp sai loại hoặc quá lớn trước khi gửi', async () => {
        const make = (name: string, type: string, size: number) => new File([new Uint8Array(size)], name, { type });
        const MB = 1024 * 1024;
        expect(await refuse(make('a.gif', 'image/gif', 2 * MB + 1), 'image')).toBe('ảnh động tối đa 2 MB');
        expect(await refuse(make('a.webp', 'image/webp', 5 * MB + 1), 'image')).toBe('ảnh tối đa 5 MB');
        expect(await refuse(make('a.heic', 'image/heic', 10), 'image')).toContain('chỉ nhận');
        expect(await refuse(make('a.png', 'image/png', MB), 'cursor')).toContain('512 KB');
        expect(await refuse(make('a.mp3', 'audio/mpeg', 16 * MB), 'audio')).toBe('tối đa 15 MB');
        expect(await refuse(make('a.exe', '', 10), 'audio')).toContain('chỉ nhận');
        expect(await refuse(make('a.mp3', 'audio/mpeg', MB), 'audio')).toBe('');
    });

    it('bỏ qua ô không phải ảnh hay nhạc', () => {
        document.body.innerHTML = '<div class="y360-shell"><input type="file" accept=".zip"></div>';
        bindImageShrink();
        let heard = 0;
        document.querySelector('input')!.addEventListener('change', () => heard++);
        document.querySelector('input')!.dispatchEvent(new Event('change', { bubbles: true }));
        expect(heard).toBe(1);
    });
});
