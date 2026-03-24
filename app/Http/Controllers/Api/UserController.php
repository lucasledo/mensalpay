<?php

namespace App\Http\Controllers\Api;

use App\Services\UserService;
use App\Http\Requests\User\UserStoreRequest;
use App\Http\Requests\User\UserUpdateRequest;
use Spatie\Permission\Models\Role;

class UserController extends ApiController
{
    public function __construct(UserService $service)
    {
        parent::__construct($service);
        $this->storeRequest  = UserStoreRequest::class;
        $this->updateRequest = UserUpdateRequest::class;
    }

    public function roles()
    {
        return $this->response(
            Role::pluck('name', 'id')
        );
    }
}
