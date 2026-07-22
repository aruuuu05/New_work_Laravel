<?php
namespace App\Http\Controllers;
use App\Http\Requests\Channel\CreateChannelRequest;
use App\Http\Requests\Channel\ReadChannelRequest;
use App\Http\Requests\Channel\UpdateChannelRequest;
use App\Http\Requests\Channel\DeleteChannelRequest;
use App\Services\ChannelService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
class ChannelController extends Controller
{
    public function __construct(private ChannelService $service) {}
    public function create(CreateChannelRequest $request): JsonResponse { $data=$this->service->create($request->user(),$request->validated()); return ApiResponse::success('Channel created successfully.',$data,201); }
    public function read(ReadChannelRequest $request): JsonResponse { $data=$this->service->read($request->user(),$request->validated()); return ApiResponse::success('Channel data retrieved successfully.',$data); }
    public function update(UpdateChannelRequest $request): JsonResponse { $data=$this->service->update($request->user(),$request->validated()); return ApiResponse::success('Channel updated successfully.',$data); }
    public function delete(DeleteChannelRequest $request): JsonResponse { $this->service->delete($request->user(),$request->validated()['id']); return ApiResponse::success('Channel deleted successfully.'); }
}
