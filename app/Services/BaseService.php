<?php

namespace App\Services;

use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Model;

abstract class BaseService
{
    public function __construct(protected BaseRepository $repository)
    {
        $this->repository = $repository;
    }

    public function get()
    {
        return $this->repository->get();
    }

    public function find(int $id): ?Model
    {
        return $this->repository->find($id);
    }

    public function list(array $filters)
    {
        return $this->repository->paginate($filters);
    }

    public function create(array $data): Model
    {
        return $this->repository->create($data);
    }

    public function update(Model $model, array $data): Model
    {
        return $this->repository->update($model, $data);
    }

    public function delete(Model $model): bool
    {
        return $this->repository->delete($model);
    }

}