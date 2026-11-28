<?php

namespace App\Modules\Blast\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBlastRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $icons = array_keys(config('yahoo360.emoticons', []));
        $moodTypes = array_keys(config('yahoo360.blast_moods', []));

        return [
            'content' => ['required', 'string', 'max:150'],
            'icon' => ['required', 'string', Rule::in($icons)],
            'mood_type' => ['nullable', 'string', Rule::in($moodTypes)],
            'link' => ['nullable', 'url:http,https', 'max:500'],
        ];
    }
}
