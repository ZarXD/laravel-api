<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class StoreProductsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
       return true;
    }

    protected function failedValidation(Validator $validator) {
        throw new HttpResponseException(
        response()->json([
            'success' => false,
            'message' => 'Validation Error',
            'errors' => $validator->errors()
            ], 422)
        );
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // Ambil ID dari URL (untuk pengecekan unique)
        $productId = $this->route('product'); 

        // Cek apakah ini request POST (tambah data) atau PATCH/PUT (update data)
        $isUpdate = $this->isMethod('patch') || $this->isMethod('put');

        return [
            // 'sometimes' artinya: validasi hanya dijalankan jika key ini ada di request.
            // 'required' diganti 'sometimes' kalau lagi update biar nggak wajib dikirim semua.
            
            'code' => [
                $isUpdate ? 'sometimes' : 'required',
                'string',
                'max:255',
                Rule::unique('products', 'code')->ignore($productId),
            ],
            'products_name' => [
                $isUpdate ? 'sometimes' : 'required', 
                'string', 
                'max:255'
            ],
            'price' => [
                $isUpdate ? 'sometimes' : 'required', 
                'numeric', 
                'min:0'
            ],
            'stock' => [
                $isUpdate ? 'sometimes' : 'required', 
                'integer', 
                'min:0'
            ],
            'category' => [
                $isUpdate ? 'sometimes' : 'required', 
                'string', 
                'max:255'
            ],
            
            'image'        => 'nullable|string|max:255',
            'description'  => 'nullable|string',
            'rating'       => 'nullable|numeric|min:0|max:5',
            'expired_date' => 'nullable|date',
        ];
    }
}
