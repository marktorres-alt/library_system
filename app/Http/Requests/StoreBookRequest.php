<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookRequest extends FormRequest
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
        return [
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbn' => 'required|string|unique:books,isbn',
            'publisher' => 'required|string|max:255',
            'year' => 'required|integer|min:1900|max:' . date('Y'),
            'genre' => 'required|string|max:100',
            'quantity' => 'required|integer|min:1',
            'shelf_location' => 'required|string|max:50',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];
    }

    /**
     * Get custom error messages for validation attributes.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'The book title is required.',
            'title.max' => 'The book title may not be greater than 255 characters.',
            'author.required' => 'The author name is required.',
            'author.max' => 'The author name may not be greater than 255 characters.',
            'isbn.required' => 'The ISBN is required.',
            'isbn.unique' => 'The ISBN has already been taken.',
            'isbn.max' => 'The ISBN may not be greater than 255 characters.',
            'publisher.required' => 'The publisher name is required.',
            'publisher.max' => 'The publisher name may not be greater than 255 characters.',
            'year.required' => 'The publication year is required.',
            'year.integer' => 'The publication year must be a valid integer.',
            'year.min' => 'The publication year must be at least 1900.',
            'year.max' => 'The publication year may not be greater than ' . date('Y') . '.',
            'genre.required' => 'The genre is required.',
            'genre.max' => 'The genre may not be greater than 100 characters.',
            'quantity.required' => 'The quantity is required.',
            'quantity.integer' => 'The quantity must be a valid integer.',
            'quantity.min' => 'The quantity must be at least 1.',
            'shelf_location.required' => 'The shelf location is required.',
            'shelf_location.max' => 'The shelf location may not be greater than 50 characters.',
            'cover_image.required' => 'The cover image is required.',
            'cover_image.image' => 'The cover image must be a valid image file.',
            'cover_image.mimes' => 'The cover image must be a file of type: jpeg, png, jpg, or gif.',
            'cover_image.max' => 'The cover image may not be greater than 2048 kilobytes.',
        ];
    }
}
