<?php

namespace App\Repositories;

use App\Models\Charge;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ChargeRepository extends BaseRepository
{
    public function __construct(Charge $model)
    {
        parent::__construct($model);
    }

    public function paginate(array $filters = []): Model|LengthAwarePaginator
    {
        $query = $this->model->newQuery()->with('partner');

        if (!empty($filters['search'])) {
            $query->where(function($q) use ($filters) {
                $q->where('title', 'like', "%{$filters['search']}%")
                  ->orWhereHas('partner', function($q2) use ($filters) {
                      $q2->where('name', 'like', "%{$filters['search']}%");
                  });
            });
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        return $query->orderBy('created_at', 'desc')->with('partner')->paginate($filters['per_page'] ?? 10);
    }

    protected function beforeSave(array $data): array
    {
        if (isset($data['value'])) {
            $data['value'] = str_replace(',', '.', $data['value']);
        }

        return $data;
    }
}
