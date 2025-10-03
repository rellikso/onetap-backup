<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreAIArticleRequest extends FormRequest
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
        $langs = config('languages');

        return [
            /*'categories' => ['required', 'array'],
            'categories.*.og_image' => ['nullable', 'url'],

            // Перебираем языки
            ...collect($langs)->flatMap(function ($lang) {
                return [
                    'categories.*.' . $lang . '.name' => ['required', 'string'],
                    'categories.*.' . $lang . '.meta_title' => ['required', 'string'],
                    'categories.*.' . $lang . '.meta_description' => ['required', 'string'],
                    'categories.*.' . $lang . '.meta_keywords' => ['required', 'string'],

                    'article.' . $lang . '.title' => ['required', 'string'],
                    'article.' . $lang . '.meta_title' => ['required', 'string'],
                    'article.' . $lang . '.meta_description' => ['required', 'string'],
                    'article.' . $lang . '.meta_keywords' => ['required', 'string'],
                    'article.' . $lang . '.intro' => ['required', 'string'],
                    'article.' . $lang . '.content' => ['required', 'string'],
                ];
            })->toArray(),

            'article' => ['required', 'array'],
            'article.categories' => ['nullable', 'array'],
            'article.categories.*' => ['string', 'exists:blog_categories,name'],

            'article.article_cover_uk' => ['nullable', 'url'],
            'article.article_cover_en' => ['nullable', 'url'],
            'article.article_cover_ru' => ['nullable', 'url'],*/
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'message' => 'Validation failed',
            'errors' => $validator->errors(),
        ], 422));
    }
}
