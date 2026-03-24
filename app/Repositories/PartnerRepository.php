<?php

namespace App\Repositories;

use App\Models\Partner;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class PartnerRepository extends BaseRepository
{
    public function __construct(Partner $model)
    {
        parent::__construct($model);
    }

    public function paginate(array $filters = []): Model|LengthAwarePaginator
    { 
        $query = $this->model->newQuery()->with('parentPartner');

        if (!empty($filters['search'])) {
            $query->where(function($q) use ($filters) {
                $q->where('name', 'like', "%{$filters['search']}%")
                  ->orWhere('phone', $filters['search'])
                  ->orWhere('document', $filters['search']);
            });
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if(!empty($filters['degree'])) {
            $query->where('degree', $filters['degree']);
        }

        return $query->orderBy('name')->paginate($filters['per_page'] ?? 10);
    }

    protected function beforeSave(array $data): array
    {
        if (isset($data['document'])) {
            $data['document'] = onlyNumbers($data['document']);
        }

        if (isset($data['phone'])) {
            $data['phone'] = onlyNumbers($data['phone']);
        }

        return $data;
    }

    public function search($query)
    {
        return $this->model->newQuery()
            ->where('name', 'like', "%{$query}%")
            ->orderBy('name')
            ->limit(10)
            ->get(['id', 'name']);
    }
}