<?php
namespace App\Http\Requests\Reminders;

use App\DTOs\Events\Reminders\ReminderDTO;
use App\Enums\Status;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class ReminderRequest extends FormRequest
{
    public ReminderDTO $data;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id'       => [
                'required',
                'exists:users,id',
            ],
            'event_id'      => [
                'nullable',
                Rule::exists('events', 'id')->where(function ($query) {
                    $query->where('user_id', Auth::id());
                }),
            ],
            'title'         => [
                'required',
                'string',
                'max:255',
            ],
            'description'   => [
                'nullable',
                'string',
            ],
            'reminder_time' => [
                'required',
                'date',
            ],
            'status'        => [
                'nullable',
                new Enum(Status::class),
            ],
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(
            response()->json([
                'message' => $validator->errors()->all(),
                'status'  => 'error',
                'code'    => Response::HTTP_UNPROCESSABLE_ENTITY,
            ], Response::HTTP_UNPROCESSABLE_ENTITY)
        );
    }

    protected function passedValidation(): void
    {
        $this->data = ReminderDTO::fromArray(
            $this->validated()
        );
    }
}
