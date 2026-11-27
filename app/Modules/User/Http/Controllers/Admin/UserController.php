<?php

namespace App\Modules\User\Http\Controllers\Admin;

use App\Http\Controllers\AdminController;

/** User list/form behavior is rendered by the shared admin package from provider metadata. */
class UserController extends AdminController
{
    protected $module = 'users';
}
