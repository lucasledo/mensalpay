<?php

namespace App\Services;

use App\Models\Setting;
use App\Repositories\RoleRepository;
use Illuminate\Database\Eloquent\Model;

class RoleService extends BaseService
{
    public function __construct(RoleRepository $repository)
    {
        parent::__construct($repository);
    }

    public function permissions()
    {
        return $this->repository->permissions();
    }

    public function create(array $data): Model
    {
        $permissions = $data['permissions'] ?? [];
        unset($data['permissions']);

        $role = parent::create($data);

        $role->syncPermissions($permissions);

        return $role;
    }

    public function update(Model $role, array $data): Model
    {
        $permissions = $data['permissions'] ?? null;
        unset($data['permissions']);

        $role = parent::update($role, $data);

        if ($permissions !== null) {
            $role->syncPermissions($permissions);
        }

        return $role;
    }
}