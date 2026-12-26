<?php

namespace App\Http\Requests\Admin;

use App\Enums\PostStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PostRequest extends FormRequest
{
    public const STATES = ['AC', 'AL', 'AP', 'AM', 'BA', 'CE', 'DF', 'ES', 'GO', 'MA', 'MT', 'MS', 'MG', 'PA', 'PB', 'PR', 'PE', 'PI', 'RJ', 'RN', 'RS', 'RO', 'RR', 'SC', 'SP', 'SE', 'TO'];

    public function rules(): array
    {
        $image = ['image', 'mimes:jpg,jpeg,png,webp', 'max:8192', 'dimensions:max_width=8000,max_height=8000'];

        return [
            'title' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:150'],
            'excerpt' => ['required', 'string', 'max:300'],
            'body' => ['required', 'string', 'max:200000'],
            'category_id' => ['required', 'exists:categories,id'],
            'tags' => ['nullable', 'string', 'max:300'],
            'status' => ['required', Rule::enum(PostStatus::class)],
            'published_at' => ['nullable', 'date'],
            'is_featured' => ['boolean'],
            'location_name' => ['nullable', 'string', 'max:120'],
            'state' => ['nullable', Rule::in(self::STATES)],
            'latitude' => ['nullable', 'required_with:longitude', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'required_with:latitude', 'numeric', 'between:-180,180'],
            'cover' => ['nullable', ...$image],
            'cover_alt' => ['nullable', 'string', 'max:200'],
            'gallery' => ['array', 'max:12'],
            'gallery.*' => $image,
            'captions' => ['array'],
            'captions.*' => ['nullable', 'string', 'max:200'],
            'meta_title' => ['nullable', 'string', 'max:70'],
            'meta_description' => ['nullable', 'string', 'max:170'],
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'título', 'slug' => 'endereço', 'excerpt' => 'resumo', 'body' => 'texto', 'category_id' => 'categoria',
            'published_at' => 'data de publicação', 'location_name' => 'lugar', 'state' => 'estado', 'cover' => 'capa',
            'cover_alt' => 'descrição da capa', 'gallery.*' => 'foto da galeria',
            'meta_title' => 'título para buscadores', 'meta_description' => 'descrição para buscadores',
        ];
    }
}
