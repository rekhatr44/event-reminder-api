<?php

namespace App\Http\Requests\Events;

use App\DTOs\Events\EventDTO;
use App\Enums\Status;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Response;
use Illuminate\Validation\Rules\Enum;

class EventRequest extends FormRequest
{
    public EventDTO $data;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => [
                'required',
                'string',
                'max:255',
            ],
            'description' => [
                'nullable',
                'string',
            ],
            'start_time' => [
                'required',
                'date',
            ],
            'end_time' => [
                'nullable',
                'date',
                'after_or_equal:start_time',
            ],
            'status' => [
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
        $this->data = EventDTO::fromArray(
            $this->validated()
        );
    }
}