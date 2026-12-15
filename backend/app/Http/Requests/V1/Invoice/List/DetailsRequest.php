<?php

namespace App\Http\Requests\V1\Invoice\List;

use App\Constants\CommonConstant;
use App\Constants\HttpStatusConstant;
use App\Constants\InvoiceConstants;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class DetailsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'text' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'string', Rule::in(InvoiceConstants::VALID_STATUSES)],
            'due_from' => ['nullable', 'date'],
            'due_to' => ['nullable', 'date'],
            'page' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
            'sort_by' => ['nullable', 'string', 'in:created_at,issue_date,due_date,total,invoice_number'],
            'sort_order' => ['nullable', 'string', 'in:asc,desc'],
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $firstError = $validator->errors()->first();
        throw new HttpResponseException(response()->json([
            'status' => CommonConstant::ERROR,
            'message' => $firstError,
        ], HttpStatusConstant::UNPROCESSABLE_ENTITY));
    }

    public function attributes(): array
    {
        return [
            'text' => 'Search text',
            'status' => 'Status',
            'due_from' => 'Due date from',
            'due_to' => 'Due date to',
            'page' => 'Page',
            'per_page' => 'Items per page',
            'sort_by' => 'Sort field',
            'sort_order' => 'Sort order',
        ];
    }

    protected $fields = [
        'text',
        'status',
        'due_from',
        'due_to',
        'page',
        'per_page',
        'sort_by',
        'sort_order',
    ];
}
