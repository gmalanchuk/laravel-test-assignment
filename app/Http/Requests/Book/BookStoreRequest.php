<?php

namespace App\Http\Requests\Book;

use Illuminate\Foundation\Http\FormRequest;

class BookStoreRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'price' => ['required', 'integer', 'min:0'],
            'author_id' => ['required', 'exists:App\\Entities\\Author,id'],
            'publisher_id' => ['required', 'exists:App\\Entities\\Publisher,id'],
        ];
    }
}
