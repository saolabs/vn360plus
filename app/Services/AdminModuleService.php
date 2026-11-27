<?php

namespace App\Services;

use Saola\Core\Services\ModuleService;

class AdminModuleService extends ModuleService
{
    protected $context = 'admin';
    protected $module = null;
}
