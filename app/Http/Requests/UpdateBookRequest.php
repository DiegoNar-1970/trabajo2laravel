<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBookRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'book_name' => 'sometimes|required|string|max:255',
            'book_author_name' => 'sometimes|required|string|max:255',
            'book_price' => 'sometimes|required|numeric|min:0',
            'book_stock' => 'sometimes|required|integer|min:0',
            'book_status' => 'sometimes|required|boolean',
        ];
    }
}
