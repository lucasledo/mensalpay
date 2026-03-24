<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Charge\ChargeStoreRequest;
use App\Http\Requests\Charge\ChargeUpdateRequest;
use App\Services\ChargeService;

class ChargeController extends ApiController
{
    public function __construct(ChargeService $service)
    {
        parent::__construct($service);
        $this->storeRequest = ChargeStoreRequest::class;
        $this->updateRequest = ChargeUpdateRequest::class;
    }
}
