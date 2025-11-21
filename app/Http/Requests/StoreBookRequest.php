<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;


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
            //
            'title' => 'required|string|max:255',
            'isbn' => [
                        'required',
                        'string',
                        'max:255',
                        Rule::unique('books','isbn')->ignore($this->route('id')),
            ],
            'author_id' => 'required',
            'category_id' => 'required',
            'copies' => 'required|integer|min:1',
            'language' => 'required',
            'description' => 'required',
            'book_cover' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ];
    }

    public function validated($key = null, $default = null)
    {
        $validated = parent::validated();

        if ($this->hasFile('book_cover')) {
            $file = $this->file('book_cover');
            $path = public_path('images');

            if (!File::exists($path)) {
                File::makeDirectory($path, 0777, true, true);
            }

            $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
            $file->move($path, $filename);

            $validated['book_cover'] = 'images/' . $filename;
        }
        return $validated;
    }
}
