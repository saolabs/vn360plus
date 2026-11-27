<?php

namespace App\Modules\Blast\Http\Controllers\Web;

use App\Http\Controllers\WebController;
use App\Modules\Blast\Http\Requests\StoreBlastRequest;
use App\Modules\Blast\Services\BlastServiceInterface;

class BlastController extends WebController
{
    protected $module = 'blast';

    public function __construct(private BlastServiceInterface $blastService)
    {
        parent::__construct();
    }

    public function store(StoreBlastRequest $request)
    {
        $blast = $this->blastService->postBlast($request->user(), $request->validated());

        if ($this->wantsJsonResponse($request)) {
            return $this->response([
                'blast' => $blast->toViewArray(),
                'message' => trans('y360.blast.updated'),
            ], null, ['forceJson' => true, 'status' => 201]);
        }

        return redirect()->back()->with('status', trans('y360.blast.updated'));
    }
}
