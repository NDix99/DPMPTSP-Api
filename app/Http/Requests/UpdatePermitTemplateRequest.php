<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePermitTemplateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isAdmin();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $templateId = $this->route('permit_template');

        return [
            'dinas_id' => 'sometimes|exists:dinas,id',
            'code' => [
                'sometimes',
                'string',
                'max:50',
                Rule::unique('permit_templates', 'code')->ignore($templateId)
            ],
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'category' => 'nullable|string|max:100',
            'blade_template_name' => 'sometimes|string|max:255',
            'form_fields' => 'sometimes|array',
            'form_fields.fields' => 'sometimes|array|min:1',
            'form_fields.fields.*.name' => 'required_with:form_fields|string',
            'form_fields.fields.*.label' => 'required_with:form_fields|string',
            'form_fields.fields.*.type' => 'required_with:form_fields|string|in:text,textarea,number,email,date,select,radio,checkbox,file',
            'form_fields.fields.*.required' => 'required_with:form_fields|boolean',
            'field_mapping' => 'sometimes|array|min:1',
            'required_documents' => 'nullable|array',
            'required_documents.*' => 'string',
            'estimated_days' => 'sometimes|integer|min:1|max:365',
            'fee' => 'sometimes|numeric|min:0',
            'is_active' => 'boolean',
            'order' => 'integer|min:0',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'dinas_id.exists' => 'Dinas tidak ditemukan',
            'code.unique' => 'Kode template sudah digunakan',
            'estimated_days.min' => 'Estimasi hari minimal 1 hari',
            'fee.min' => 'Biaya tidak boleh negatif',
        ];
    }
}
