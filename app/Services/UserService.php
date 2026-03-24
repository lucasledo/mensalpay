<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\UserRepository;
use Illuminate\Database\Eloquent\Model;

class UserService extends BaseService
{
    public function __construct(UserRepository $repository)
    {
        parent::__construct($repository);
    }

    public function create(array $data): Model
    {
        $roles = $data['roles'] ?? [];
        unset($data['roles']);

        $user = parent::create($data);

        $user->syncRoles($roles);

        return $user;
    }

    public function update(Model $user, array $data): Model
    {
        $roles = $data['roles'] ?? null;
        unset($data['roles']);

        $user = parent::update($user, $data);

        if ($roles !== null) {
            $user->syncRoles($roles);
        }

        return $user;
    }
}