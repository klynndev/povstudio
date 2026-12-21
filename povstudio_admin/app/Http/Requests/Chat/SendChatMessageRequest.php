<?php

namespace App\Http\Requests\Chat;

use Illuminate\Foundation\Http\FormRequest;

class SendChatMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('message')) {
            $this->merge([
                'message' => trim((string) $this->input('message')),
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'visitor_id' => ['required', 'uuid'],
            'conversation_id' => ['nullable', 'integer', 'min:1'],
            'client_message_id' => ['nullable', 'string', 'max:64'],
            'message' => ['required', 'string', 'max:1000'],
        ];
    }
}
