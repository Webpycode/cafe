<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AddRequest extends APIRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'work_shift_id' => 'required|integer|exists:shift_workers,work_shift_id',
            'table_id' => 'required|integer|exists:orders,table_id',
            'number_of_person' => 'integer',

        ];
    }
}
