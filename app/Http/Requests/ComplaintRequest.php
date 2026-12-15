<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ComplaintRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'user';
    }

    public function rules(): array
    {
        return [
            'type' => ['required', Rule::in(['complaint', 'aspiration'])],
            'category_id' => ['required', Rule::exists('categories', 'id')->where('is_active', true)],
            'title' => ['required', 'string', 'min:5', 'max:150'],
            'description' => ['required', 'string', 'min:20', 'max:5000'],
            'location' => ['nullable', 'string', 'max:255'],
            'incident_date' => ['nullable', 'date_format:Y-m-d', 'before_or_equal:today'],
            'latitude' => ['required','numeric','between:-90,90'],
            'longitude' => ['required','numeric','between:-180,180'],
            'attachments' => [$this->route('complaint')?->attachments()->whereIn('mime_type',['image/jpeg','image/png'])->exists() ? 'nullable' : 'required', 'array', 'min:1', 'max:3'],
            'attachments.*' => ['file', 'image', 'extensions:jpg,jpeg,png', 'mimes:jpg,jpeg,png', 'mimetypes:image/jpeg,image/png', 'max:5120'],
        ];
    }
}
