import { loginRedirect } from '../../resources/saola/web/app/services/LoginRedirect';

describe('loginRedirect', () => {
    it('chỉ tải lại trang đích khi session.auth trả 401', () => {
        const go = vi.fn();
        const interceptor = loginRedirect(() => '/viet-bai', go);

        interceptor.response({ statusCode: 200, data: {} });
        interceptor.response({ statusCode: 401, data: { message: 'Sai mật khẩu' } });
        expect(go).not.toHaveBeenCalled();

        interceptor.response({ statusCode: 401, data: { message: 'Authentication required.' } });
        expect(go).toHaveBeenCalledWith('/viet-bai');
    });
});
