<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreConcertRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'genre' => ['required', 'string', 'max:80'],
            'description' => ['required', 'string'],
            'poster' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'venue' => ['required', 'string', 'max:150'],
            'address' => ['required', 'string'],
            'city' => ['required', 'string', 'max:80'],
            'map_url' => ['nullable', 'url', 'max:500'],
            'official_url' => ['nullable', 'url', 'max:500'],
            'official_source' => ['nullable', 'string', 'max:150'],
            'is_demo' => ['nullable', 'boolean'],
            'start_at' => ['required', 'date'],
            'end_at' => ['nullable', 'date', 'after:start_at'],
            'status' => ['required', 'in:draft,published'],
            'terms' => ['nullable', 'string'],
            'rundown' => ['nullable', 'array'],
            'rundown.*.time' => ['nullable', 'string', 'max:20'],
            'rundown.*.activity' => ['nullable', 'string', 'max:150'],
            'faqs' => ['nullable', 'array'],
            'faqs.*.question' => ['nullable', 'string', 'max:200'],
            'faqs.*.answer' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'start_at.required' => 'Tanggal dan jam konser wajib diisi.',
            'end_at.after' => 'Jam selesai harus setelah jam mulai.',
            'poster.max' => 'Ukuran poster maksimal 4 MB.',
        ];
    }
}
