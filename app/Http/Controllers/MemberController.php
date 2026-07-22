<?php
namespace App\Http\Controllers;
use App\Http\Requests\Member\CreateMemberRequest;
use App\Http\Requests\Member\ReadMemberRequest;
use App\Http\Requests\Member\UpdateMemberRequest;
use App\Http\Requests\Member\DeleteMemberRequest;
use App\Services\MemberService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
class MemberController extends Controller
{
    public function __construct(private MemberService $service) {}
    public function create(CreateMemberRequest $request): JsonResponse { $data=$this->service->create($request->user(),$request->validated()); return ApiResponse::success('Member added successfully.',$data,201); }
    public function read(ReadMemberRequest $request): JsonResponse { $data=$this->service->read($request->user(),$request->validated()); return ApiResponse::success('Member data retrieved successfully.',$data); }
    public function update(UpdateMemberRequest $request): JsonResponse { $data=$this->service->update($request->user(),$request->validated()); return ApiResponse::success('Member updated successfully.',$data); }
    public function delete(DeleteMemberRequest $request): JsonResponse { $this->service->delete($request->user(),$request->validated()); return ApiResponse::success('Member removed successfully.'); }
}
