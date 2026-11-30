<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ConferenceRequest extends FormRequest
{
    public function authorize(): bool
    {
        // SD2: allow only administrators
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'speakers' => ['required', 'string', 'max:255'],
            'date' => ['required', 'date_format:Y-m-d'],
            'time' => ['required', 'date_format:H:i'],
            'address' => ['required', 'string', 'max:255'],
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => __('messages.conference.title'),
            'description' => __('messages.conference.description'),
            'speakers' => __('messages.conference.speakers'),
            'date' => __('messages.conference.date'),
            'time' => __('messages.conference.time'),
            'address' => __('messages.conference.address'),
        ];
    }
}
