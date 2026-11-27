<?php

namespace App\Modules\User\Http\Controllers\Api;

use App\Http\Controllers\ApiController;
use App\Modules\User\Http\Requests\CreateUserRequest;
use App\Modules\User\Http\Requests\ListUsersRequest;
use App\Modules\User\Http\Requests\UpdateUserRequest;
use App\Modules\User\Http\Resources\UserResource;
use App\Modules\User\Models\User;
use App\Modules\User\Services\UserServiceInterface;
use Illuminate\Support\Facades\Gate;

class UserController extends ApiController
{
    public function __construct(private UserServiceInterface $userService)
    {
        parent::__construct();
    }

    public function index(ListUsersRequest $request)
    {
        $page = $this->userService->paginateUsers($request->validated());

        return $this->jsonSuccess([
            'users' => UserResource::collection($page->items())->resolve($request),
            'pagination' => ['current_page' => $page->currentPage(), 'last_page' => $page->lastPage(), 'per_page' => $page->perPage(), 'total' => $page->total()],
        ]);
    }

    public function show(User $user)
    {
        Gate::authorize('view', $user);

        return $this->jsonSuccess(UserResource::make($user)->resolve());
    }

    public function store(CreateUserRequest $request)
    {
        $user = $this->userService->create($request->validated());

        return $this->jsonCreated(UserResource::make($user)->resolve(), 'User created successfully');
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $updated = $this->userService->update($user->getKey(), $request->userData());
        abort_unless($updated, 404);

        return $this->jsonSuccess(UserResource::make($updated)->resolve(), 'User updated successfully');
    }

    public function destroy(User $user)
    {
        Gate::authorize('delete', $user);
        abort_unless($this->userService->delete($user->getKey()), 404);

        return $this->jsonSuccess(null, 'User deleted successfully');
    }
}
