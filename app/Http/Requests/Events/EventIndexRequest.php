<?php
namespace App\Http\Requests\Events;

use App\Enums\Status;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Response;
use Illuminate\Validation\Rules\Enum;

class EventIndexRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'paginate'           => [
                'boolean',
                'required',
            ],
            'per_page'           => [
                'required_if:paginate,true',
                'nullable',
                'integer',
                'min:1',
            ],
            'page'               => [
                'required_if:paginate,true',
                'nullable',
                'integer',
                'min:1',
            ],

            'filters'            => [
                'nullable',
                'array',
            ],

            'filters.statuses'   => [
                'nullable',
                'array',
            ],
            'filters.statuses.*' => [
                new Enum(Status::class),
            ],

            'filters.from_date'  => [
                'nullable',
                'date',
                'required_with:filters.to_date',
            ],
            'filters.to_date'    => [
                'nullable',
                'date',
                'required_with:filters.from_date',
                'after_or_equal:filters.from_date',
            ],

            'filters.type'       => [
                'nullable',
                'in:upcoming,past',
            ],

            'filters.search'     => [
                'nullable',
                'string',
                'max:255',
            ],

            'filters.sort_by'    => [
                'nullable',
                'in:start_time,created_at,status',
            ],
            'filters.order'      => [
                'nullable',
                'in:asc,desc',
            ],

        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'paginate' => filter_var($this->paginate, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE),
            'filters'  => is_string($this->filters)
                ? json_decode($this->filters, true)
                : $this->filters,
        ]);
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

}
