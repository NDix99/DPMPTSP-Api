<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePermitTemplateRequest extends FormRequest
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
        return [
            'dinas_id' => 'required|exists:dinas,id',
            'code' => 'required|string|max:50|unique:permit_templates,code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'nullable|string|max:100',
            'blade_template_name' => 'required|string|max:255',
            'form_fields' => 'required|array',
            'form_fields.fields' => 'required|array|min:1',
            'form_fields.fields.*.name' => 'required|string',
            'form_fields.fields.*.label' => 'required|string',
            'form_fields.fields.*.type' => 'required|string|in:text,textarea,number,email,date,select,radio,checkbox,file',
            'form_fields.fields.*.required' => 'required|boolean',
            'field_mapping' => 'required|array|min:1',
            'required_documents' => 'nullable|array',
            'required_documents.*' => 'string',
            'estimated_days' => 'required|integer|min:1|max:365',
            'fee' => 'required|numeric|min:0',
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
            'dinas_id.required' => 'Dinas harus dipilih',
            'dinas_id.exists' => 'Dinas tidak ditemukan',
            'code.required' => 'Kode template harus diisi',
            'code.unique' => 'Kode template sudah digunakan',
            'name.required' => 'Nama template harus diisi',
            'blade_template_name.required' => 'Nama template Blade harus diisi',
            'form_fields.required' => 'Form fields harus diisi',
            'form_fields.fields.required' => 'Minimal harus ada 1 field',
            'field_mapping.required' => 'Field mapping harus diisi',
            'estimated_days.required' => 'Estimasi hari harus diisi',
            'estimated_days.min' => 'Estimasi hari minimal 1 hari',
            'fee.required' => 'Biaya harus diisi',
            'fee.min' => 'Biaya tidak boleh negatif',
        ];
    }
}
