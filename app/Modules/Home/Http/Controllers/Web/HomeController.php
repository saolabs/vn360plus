<?php

namespace App\Modules\Home\Http\Controllers\Web;

use App\Http\Controllers\WebController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends WebController
{
    protected $module = 'home';

    public function index(Request $request): View|JsonResponse
    {
        $viewer = $request->user();
        $base = [
            'pageTheme' => $viewer ? $viewer->effectiveTheme() : 'classic',
            'authUser' => $viewer?->toSummaryArray() ?? [],
            'csrfToken' => csrf_token(),
            'flashNotice' => (string) session('status', ''),
        ];

        if ($viewer) {
            return $this->responseModule([
                ...$base,
                'latestBlast' => [],
                'emoticons' => [],
                'feedItems' => [],
                'pendingRequests' => [],
            ], 'dashboard');
        }

        return $this->responseModule([
            ...$base,
            'publicPosts' => [],
        ], 'landing');
    }
}
