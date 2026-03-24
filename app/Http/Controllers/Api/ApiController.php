<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Requests\BaseRequest;
use App\Services\BaseService;
use Illuminate\Database\Eloquent\Model;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class ApiController extends Controller
{
    protected string $storeRequest;
    protected string $updateRequest;

    public function __construct(protected BaseService $service){}

    public function index(Request $request)
    {
        return $this->service->list($request->all());
    }

    public function show($id): JsonResponse
    {
        try {
            $model = $this->service->find($id);
            if (!$model) {
                return $this->response(null, 'Registro não encontrado', 404);
            }
            return $this->response($model);
        } catch (\Throwable $th) {
            report($th);
            return $this->response(null, 'Erro ao buscar registro - ' . $th->getMessage(), 500);
        }
    }

    public function store(): JsonResponse
    {
        $request = app($this->storeRequest);

        try {
            
            $model = $this->service->create($request->validated());

            return $this->response($model, 'Registro criado com sucesso', 201);

        } catch (\Throwable $th) {
            report($th);
            return $this->response(null, 'Erro ao criar registro - ' . $th->getMessage(), 500);
        }        
    }

    public function update($id): JsonResponse
    {
        $request = app($this->updateRequest);

        try {
          
          $model = $this->service->find($id);
          $model = $this->service->update($model, $request->validated());
          
          return $this->response($model, 'Registro atualizado com sucesso');

        } catch (\Throwable $th) {
            report($th);
            return $this->response(null, 'Erro ao atualizar registro - ' . $th->getMessage(), 500);
        }
    }

    public function destroy($id): JsonResponse
     {
        try {
            $model = $this->service->find($id);
            if (!$model) {
                return $this->response(null, 'Registro não encontrado', 404);
            }

            $this->service->delete($model);
            return $this->response(null, 'Registro deletado com sucesso', 204);
            
        } catch (\Throwable $th) {
            report($th);
            return $this->response(null, 'Erro ao deletar registro - ' . $th->getMessage(), 500);
        }
    }

    protected function response($data = null, $message = null, $status = 200)
    {
        return response()->json([
            'data'      => $data,
            'message'   => $message,
        ], $status);
    }
}