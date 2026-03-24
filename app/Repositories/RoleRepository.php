<?php

namespace App\Repositories;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class RoleRepository extends BaseRepository
{
    public function __construct(Role $model)
    {
        parent::__construct($model);
    }

    public function paginate(array $filters = []): Model|LengthAwarePaginator
    {
        $query = $this->model->newQuery();

        if (!empty($filters['search'])) {
            $query->where('name', 'like', "%{$filters['search']}%");
        }

        return $query
            ->with('permissions:id,name')
            ->orderByDesc('id')
            ->paginate($filters['per_page'] ?? 10); 
    }

    public function permissions()
    {
        return Permission::pluck('name', 'id');
    }
}