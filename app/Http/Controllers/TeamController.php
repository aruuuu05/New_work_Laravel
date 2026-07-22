<?php
namespace App\Http\Controllers;
use App\Http\Requests\Team\CreateTeamRequest;
use App\Http\Requests\Team\ReadTeamRequest;
use App\Http\Requests\Team\UpdateTeamRequest;
use App\Http\Requests\Team\DeleteTeamRequest;
use App\Services\TeamService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
class TeamController extends Controller
{
    public function __construct(private TeamService $service) {}
    public function create(CreateTeamRequest $request): JsonResponse { $data=$this->service->create($request->user(),$request->validated()); return ApiResponse::success('Team created successfully.',$data,201); }
    public function read(ReadTeamRequest $request): JsonResponse { $data=$this->service->read($request->user(),$request->validated()); return ApiResponse::success('Team data retrieved successfully.',$data); }
    public function update(UpdateTeamRequest $request): JsonResponse { $data=$this->service->update($request->user(),$request->validated()); return ApiResponse::success('Team updated successfully.',$data); }
    public function delete(DeleteTeamRequest $request): JsonResponse { $this->service->delete($request->user(),$request->validated()['id']); return ApiResponse::success('Team deleted successfully.'); }
}
