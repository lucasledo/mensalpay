<?php

namespace App\Http\Controllers\Api;

use App\Services\PartnerService;
use App\Http\Requests\Partner\PartnerStoreRequest;
use App\Http\Requests\Partner\PartnerUpdateRequest;
use Illuminate\Http\Request;

class PartnerController extends ApiController
{
    public function __construct(
        PartnerService $service
    ) {
        parent::__construct($service);
        $this->storeRequest  = PartnerStoreRequest::class;
        $this->updateRequest = PartnerUpdateRequest::class;
    }

    public function options()
    {
        return $this->service->options();
    }

    public function search(Request $request)
    {
        $query = $request->input('search', '');
        return $this->service->search($query);
    }
}