<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Http\Requests\api\v1\ApiFormRequest;

class groupUserReq extends ApiFormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'user_id' => 'nullable|integer|exists:users,id|required_without_all:user_ids',
            'user_ids' => 'nullable|array|required_without_all:user_id',
            'user_ids.*' => 'integer|exists:users,id'
        ];
    }
}
