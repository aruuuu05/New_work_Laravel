<?php
namespace App\Http\Controllers;
use App\Http\Requests\Message\CreateMessageRequest;
use App\Http\Requests\Message\ReadMessageRequest;
use App\Http\Requests\Message\UpdateMessageRequest;
use App\Http\Requests\Message\DeleteMessageRequest;
use App\Services\MessageService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
class MessageController extends Controller
{
    public function __construct(private MessageService $service) {}
    public function create(CreateMessageRequest $request): JsonResponse { $data=$this->service->create($request->user(),$request->validated()); return ApiResponse::success('Message created successfully.',$data,201); }
    public function read(ReadMessageRequest $request): JsonResponse { $data=$this->service->read($request->user(),$request->validated()); return ApiResponse::success('Message data retrieved successfully.',$data); }
    public function update(UpdateMessageRequest $request): JsonResponse { $data=$this->service->update($request->user(),$request->validated()); return ApiResponse::success('Message updated successfully.',$data); }
    public function delete(DeleteMessageRequest $request): JsonResponse { $this->service->delete($request->user(),$request->validated()['id']); return ApiResponse::success('Message deleted successfully.'); }
}
