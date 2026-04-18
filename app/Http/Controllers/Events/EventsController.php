<?php
namespace App\Http\Controllers\Events;

use App\Http\Controllers\Controller;
use App\Http\Requests\Events\EventIndexRequest;
use App\Http\Requests\Events\EventRequest;
use App\Http\Resources\Events\EventResource;
use App\Models\Events\Event;
use App\Services\Events\EventService;
use Exception;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class EventsController extends Controller
{
    public function __construct(
        protected EventService $service
    ) {
        $this->middleware('auth:sanctum');
    }

    public function index(EventIndexRequest $request)
    {
        try {
            $events = $this->service->list($request->validated());

            return EventResource::collection($events);

        } catch (Exception $e) {
            return $this->errorResponse($e);
        }
    }

    public function show(Event $event)
    {
        try {

            return $this->successResponse(
                "Event fetched successfully",
                new EventResource($event->load('user', 'reminders'))
            );

        } catch (Exception $e) {
            return $this->errorResponse($e);
        }
    }

    public function store(EventRequest $request)
    {
        try {
            DB::beginTransaction();

            $event = $this->service->create($request->data);

            DB::commit();

            return $this->successResponse(
                "Event record created successfully",
                new EventResource($event->load('user'))
            );

        } catch (Exception $e) {
            DB::rollBack();
            return $this->errorResponse($e);
        }
    }

    public function update(EventRequest $request, Event $event)
    {
        try {
            DB::beginTransaction();

            $event = $this->service->update($event, $request->data);

            DB::commit();

            return $this->successResponse(
                "Event record updated successfully",
                new EventResource($event->load('user'))
            );

        } catch (Exception $e) {
            DB::rollBack();
            return $this->errorResponse($e);
        }
    }

    public function destroy(Event $event)
    {
        try {
            DB::beginTransaction();

            $this->service->delete($event);

            DB::commit();

            return $this->successResponse(
                "Event record deleted successfully"
            );

        } catch (Exception $e) {
            DB::rollBack();
            return $this->errorResponse($e);
        }
    }

    public function markDone(Event $event)
    {
        try {
            DB::beginTransaction();

            $event = $this->service->markDone($event);

            DB::commit();

            return $this->successResponse(
                "Event marked as done",
                new EventResource($event->load('user'))
            );

        } catch (Exception $e) {
            DB::rollBack();
            return $this->errorResponse($e);
        }
    }

    public function markPending(Event $event)
    {
        try {
            DB::beginTransaction();

            $event = $this->service->markPending($event);

            DB::commit();

            return $this->successResponse(
                "Event marked as pending",
                new EventResource($event->load('user'))
            );

        } catch (Exception $e) {
            DB::rollBack();
            return $this->errorResponse($e);
        }
    }

    public function cancel(Event $event)
    {
        try {
            DB::beginTransaction();

            $event = $this->service->cancel($event);

            DB::commit();

            return $this->successResponse(
                "Event cancelled successfully",
                new EventResource($event->load('user'))
            );

        } catch (Exception $e) {
            DB::rollBack();
            return $this->errorResponse($e);
        }
    }

    private function successResponse(string $message, $data = null, int $code = Response::HTTP_OK)
    {
        return response()->json([
            'status'  => 'success',
            'code'    => $code,
            'message' => $message,
            'data'    => $data,
        ], $code);
    }

    private function errorResponse(Exception $e, string $message = "An unexpected error occurred.", int $code = Response::HTTP_INTERNAL_SERVER_ERROR)
    {
        report($e);

        return response()->json([
            'status'  => 'error',
            'code'    => $code,
            'message' => $message,
            'error'   => $e->getMessage(),
        ], $code);
    }
}
