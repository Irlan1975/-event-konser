<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTicketCategoryRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:100'],
            'price' => ['required', 'numeric', 'min:0', 'max:999999999'],
            'stock' => ['required', 'integer', 'min:0', 'max:1000000'],
            'sale_start' => ['nullable', 'date'],
            'sale_end' => ['nullable', 'date', 'after:sale_start'],
            'description' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'price.numeric' => 'Harga tiket harus berupa angka.',
            'stock.integer' => 'Stok tiket harus berupa bilangan bulat.',
            'sale_end.after' => 'Akhir penjualan harus setelah awal penjualan.',
        ];
    }
}
