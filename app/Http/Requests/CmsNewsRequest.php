<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CmsNewsRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $rules = [
            'category_id' => 'required|exists:cms_news_categories,id',
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'featured_image' => 'nullable|string',
            'author' => 'nullable|string|max:255',
            'published_at' => 'nullable|date',
            'is_published' => 'boolean'
        ];

        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $rules['category_id'] = 'sometimes|exists:cms_news_categories,id';
            $rules['title'] = 'sometimes|string|max:255';
            $rules['content'] = 'sometimes|string';
        }

        return $rules;
    }
}
