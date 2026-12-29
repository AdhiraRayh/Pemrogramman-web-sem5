<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // POST: semua field wajib
        if ($this->isMethod('post')) {
            return [
                'title'       => ['required', 'string', 'max:255', 'unique:media,title'],
                'type'        => ['required', Rule::in(['anime', 'manga', 'light_novel'])],
                'genres'      => ['nullable', 'array'],
                'genres.*'    => ['string'],
                'score'       => ['nullable', 'numeric', 'between:0,10'],
                'year'        => ['nullable', 'integer', 'between:1900,2100'],
                'total_units' => ['nullable', 'integer', 'min:1'],
                'thumbnail'   => ['sometimes','required', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:10240'],
            ];
        }

        // PATCH: pakai "sometimes" supaya field yang tidak dikirim tidak dianggap error
        return [
            'title'       => ['sometimes', 'required', 'string', 'max:255',
                              Rule::unique('media', 'title')->ignore($this->route('media'))],
            'type'        => ['sometimes', 'required', Rule::in(['anime', 'manga', 'light_novel'])],
            'genres'      => ['sometimes', 'nullable', 'array'],
            'genres.*'    => ['string'],
            'score'       => ['sometimes', 'nullable', 'numeric', 'between:0,10'],
            'year'        => ['sometimes', 'nullable', 'integer', 'between:1900,2100'],
            'total_units' => ['sometimes', 'nullable', 'integer', 'min:1'],
            'thumbnail'   => ['sometimes', 'required', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:10240'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul media wajib diisi.',
            'title.unique'   => 'Judul media sudah terdaftar.',
            'type.in'        => 'Jenis harus anime, manga, atau light_novel.',
            'score.between'  => 'Skor harus antara 0 sampai 10.',
        ];
    }
}
