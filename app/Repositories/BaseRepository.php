<?php

namespace App\Repositories;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

abstract class BaseRepository
{
    public function __construct(protected Model $model)
    {
        $this->model = $model;
    }

    public function get(): Model|Collection
    {
        return $this->model->get();
    }

    public function all(): Collection
    {
        return $this->model->all();
    }

    public function paginate(array $filters = []): Model|LengthAwarePaginator
    {
        return $this->model
            ->newQuery()
            ->paginate($filters['per_page'] ?? 10);
    }

    public function find(int $id): ?Model
    {
        return $this->model->find($id);
    }

    public function create(array $data): Model
    {
        $data = $this->beforeSave($data);

        return $this->model->create($data);
    }

    public function update(Model $model, array $data): Model
    {
        $data = $this->beforeSave($data);

        $model->update($data);

        return $model;
    }

    public function delete(Model $model): bool
    {
        return $model->delete();
    }

    protected function beforeSave(array $data): array
    {
        return $data;
    }
}