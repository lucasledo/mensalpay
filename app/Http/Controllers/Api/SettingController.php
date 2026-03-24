<?php

namespace App\Http\Controllers\Api;

use App\Services\SettingService;
use App\Http\Requests\Setting\SettingStoreRequest;
use App\Http\Requests\Setting\SettingUpdateRequest;

class SettingController extends ApiController
{
    public function __construct(SettingService $service) 
    {
        parent::__construct($service);
        $this->storeRequest     = SettingStoreRequest::class;
        $this->updateRequest    = SettingUpdateRequest::class;
    }

    public function public()
    {
        return $this->response($this->service->public());
    }
}