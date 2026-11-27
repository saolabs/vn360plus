<?php

namespace App\Modules\User\Http\Requests;

use App\Modules\User\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('update', $this->targetUser());
    }

    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => ['sometimes', 'required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($this->targetUser())],
            'password' => ['sometimes', 'nullable', 'string', 'min:12', 'max:255', 'confirmed'],
        ];
    }

    public function targetUser(): User
    {
        return $this->route('user');
    }

    public function userData(): array
    {
        $data = $this->validated();
        if (empty($data['password'])) {
            unset($data['password']);
        }

        return $data;
    }
}
