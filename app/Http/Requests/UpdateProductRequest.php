<?php

namespace App\Http\Requests;

use App\Models\Product;
use App\StockStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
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
        /** @var Product|null $product */
        $product = $this->route('product');

        return [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:180'],
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('products', 'code')->ignore($product?->id),
            ],
            'material' => ['nullable', 'string', 'max:120'],
            'dimensions' => ['nullable', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:5000'],
            'price' => ['nullable', 'numeric', 'min:0', 'max:9999999.99'],
            'show_price' => ['nullable', 'boolean'],
            'stock_status' => ['required', Rule::enum(StockStatus::class)],
            'is_featured' => ['nullable', 'boolean'],
            'is_new' => ['nullable', 'boolean'],
            'is_legal_collector_item' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'images' => ['nullable', 'array', 'max:12'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:6144'],
            'attr_labels' => ['nullable', 'array'],
            'attr_labels.*' => ['nullable', 'string', 'max:100'],
            'attr_values' => ['nullable', 'array'],
            'attr_values.*' => ['nullable', 'string', 'max:250'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'category_id.required' => 'Lütfen bir kategori seçin.',
            'name.required' => 'Ürün adı zorunludur.',
            'code.required' => 'Ürün kodu zorunludur.',
            'code.unique' => 'Bu ürün kodu başka bir üründe kullanılıyor.',
            'images.*.image' => 'Yüklenen dosyalar geçerli bir görsel olmalıdır.',
            'images.*.max' => 'Her fotoğraf en fazla 6 MB olabilir.',
        ];
    }
}
