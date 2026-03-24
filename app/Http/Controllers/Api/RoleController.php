<?php

namespace App\Http\Controllers\Api;

use App\Services\RoleService;
use App\Http\Requests\Role\RoleStoreRequest;
use App\Http\Requests\Role\RoleUpdateRequest;

class RoleController extends ApiController
{
    public function __construct(RoleService $service) 
    {
        parent::__construct($service);
        $this->storeRequest  = RoleStoreRequest::class;
        $this->updateRequest = RoleUpdateRequest::class;
    }

    public function permissions()
    {
        return $this->response($this->service->permissions());
    }
}
