import { describe, expect, it, vi } from 'vitest';
import { bindEmoticons } from '../../resources/saola/web/app/services/Emoticons';

describe('bảng mặt cười', () => {
    it('hiện một lần dưới ô đang gõ và chèn mã đúng chỗ con trỏ, không vượt giới hạn', () => {
        document.body.innerHTML = '<textarea name="content" maxlength="8">ab cd</textarea><input name="other">';
        bindEmoticons(document);
        const box = document.querySelector('textarea')!;
        const input = vi.fn();
        box.addEventListener('input', input);
        box.dispatchEvent(new FocusEvent('focusin', { bubbles: true }));
        box.dispatchEvent(new FocusEvent('focusin', { bubbles: true }));
        expect(document.querySelectorAll('.y360-emo')).toHaveLength(1);

        box.setSelectionRange(2, 2);
        const smile = document.querySelector<HTMLButtonElement>('.y360-emo button[title="smile :)"]')!;
        smile.click();
        expect(box.value).toBe('ab :) cd');
        expect(input).toHaveBeenCalledTimes(1);
        smile.click();
        expect(box.value).toBe('ab :) cd');
    });
});
