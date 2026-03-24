<?php

namespace App\Services;

use App\Repositories\ChargeRepository;

class ChargeService extends BaseService
{
    public function __construct(ChargeRepository $repository)
    {
        parent::__construct($repository);
    }
}
