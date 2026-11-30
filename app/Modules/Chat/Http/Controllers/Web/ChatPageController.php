<?php

namespace App\Modules\Chat\Http\Controllers\Web;

use App\Http\Controllers\WebController;
use Illuminate\Http\Request;

/** Trang tin nhắn trên web. Dữ liệu đi qua các đường /tin-nhan/du-lieu/*, dùng chung bộ xử lý với API chat. */
class ChatPageController extends WebController
{
    protected $module = 'chat';

    public function index(Request $request)
    {
        $viewer = $request->user();

        return $this->responseModule([
            'pageTheme' => $viewer->effectiveTheme(),
            'authUser' => $viewer->toSummaryArray(),
            'csrfToken' => csrf_token(),
            'flashNotice' => (string) session('status', ''),
        ], 'index');
    }
}
