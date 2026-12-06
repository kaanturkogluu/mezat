<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'brand_name' => ['required', 'string', 'max:100'],
            'brand_tagline' => ['nullable', 'string', 'max:140'],
            'announcement_text' => ['nullable', 'string', 'max:220'],
            'whatsapp_phone' => ['required', 'string', 'max:30'],
            'whatsapp_display' => ['nullable', 'string', 'max:40'],
            'whatsapp_template' => ['required', 'string', 'max:400'],
            'footer_about' => ['nullable', 'string', 'max:500'],
            'legal_notice' => ['nullable', 'string', 'max:400'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'brand_name.required' => 'Marka adı zorunludur.',
            'whatsapp_phone.required' => 'WhatsApp telefon numarası zorunludur.',
            'whatsapp_template.required' => 'WhatsApp mesaj şablonu zorunludur.',
        ];
    }
}
