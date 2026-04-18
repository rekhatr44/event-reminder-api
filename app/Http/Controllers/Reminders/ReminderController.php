<?php
namespace App\Http\Controllers\Reminders;

use App\Http\Controllers\Controller;
use App\Http\Requests\Reminders\ReminderIndexRequest;
use App\Http\Requests\Reminders\ReminderRequest;
use App\Http\Resources\Reminders\ReminderResource;
use App\Models\Reminders\Reminder;
use App\Services\Reminders\ReminderService;
use Exception;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class ReminderController extends Controller
{
    public function __construct(
        protected ReminderService $service
    ) {
        $this->middleware('auth:sanctum');
    }

    public function index(ReminderIndexRequest $request)
    {
        try {
            $reminders = $this->service->list($request->validated());

            return ReminderResource::collection($reminders);

        } catch (Exception $e) {
            return $this->errorResponse($e);
        }
    }

    public function show(Reminder $reminder)
    {
        try {
            return $this->successResponse(
                "Reminder fetched successfully",
                new ReminderResource($reminder->load('event', 'user'))
            );

        } catch (Exception $e) {
            return $this->errorResponse($e);
        }
    }

    public function store(ReminderRequest $request)
    {
        try {
            DB::beginTransaction();

            $reminder = $this->service->create($request->data);

            DB::commit();

            return $this->successResponse(
                "Reminder created successfully",
                new ReminderResource($reminder->load('event'))
            );

        } catch (Exception $e) {
            DB::rollBack();
            return $this->errorResponse($e);
        }
    }

    public function update(ReminderRequest $request, Reminder $reminder)
    {
        try {
            DB::beginTransaction();

            $reminder = $this->service->update($reminder, $request->data);

            DB::commit();

            return $this->successResponse(
                "Reminder updated successfully",
                new ReminderResource($reminder)
            );

        } catch (Exception $e) {
            DB::rollBack();
            return $this->errorResponse($e);
        }
    }

    public function destroy(Reminder $reminder)
    {
        try {
            DB::beginTransaction();

            $this->service->delete($reminder);

            DB::commit();

            return $this->successResponse("Reminder deleted successfully");

        } catch (Exception $e) {
            DB::rollBack();
            return $this->errorResponse($e);
        }
    }

    public function markPending(Reminder $reminder)
    {
        try {
            DB::beginTransaction();

            $reminder = $this->service->markPending($reminder);

            DB::commit();

            return $this->successResponse("Reminder marked as Pending",
                new ReminderResource($reminder)
            );

        } catch (Exception $e) {
            DB::rollBack();
            return $this->errorResponse($e);
        }
    }

    public function markDone(Reminder $reminder)
    {
        try {
            DB::beginTransaction();

            $reminder = $this->service->markDone($reminder);

            DB::commit();

            return $this->successResponse("Reminder marked as done",
                new ReminderResource($reminder)
            );

        } catch (Exception $e) {
            DB::rollBack();
            return $this->errorResponse($e);
        }
    }

    public function cancel(Reminder $reminder)
    {
        try {
            DB::beginTransaction();

            $reminder = $this->service->cancel($reminder);

            DB::commit();

            return $this->successResponse("Reminder cancelled successfully",
                new ReminderResource($reminder)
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
