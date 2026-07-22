<?php
namespace App\Http\Controllers;
use App\Http\Requests\Company\CreateCompanyRequest;
use App\Http\Requests\Company\ReadCompanyRequest;
use App\Http\Requests\Company\UpdateCompanyRequest;
use App\Http\Requests\Company\DeleteCompanyRequest;
use App\Services\CompanyService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
class CompanyController extends Controller
{
    public function __construct(private CompanyService $service) {}
    public function create(CreateCompanyRequest $request): JsonResponse { $data=$this->service->create($request->user(),$request->validated()); return ApiResponse::success('Company created successfully.',$data,201); }
    public function read(ReadCompanyRequest $request): JsonResponse { $data=$this->service->read($request->user(),$request->validated()); return ApiResponse::success('Company data retrieved successfully.',$data); }
    public function update(UpdateCompanyRequest $request): JsonResponse { $data=$this->service->update($request->user(),$request->validated()); return ApiResponse::success('Company updated successfully.',$data); }
    public function delete(DeleteCompanyRequest $request): JsonResponse { $this->service->delete($request->user(),$request->validated()['id']); return ApiResponse::success('Company deleted successfully.'); }
}
