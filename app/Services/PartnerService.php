<?php

namespace App\Services;

use App\Models\Partner;
use App\Repositories\PartnerRepository;
use Illuminate\Support\Collection;

class PartnerService extends BaseService
{
    public function __construct(PartnerRepository $repository)
    {
        parent::__construct($repository);
    }

    public function options()
    {
        return $this->repository->all()->pluck('name', 'id');
    }

    public function search(string $query = ''): Collection
    {
        return $this->repository->search($query);
    }
}