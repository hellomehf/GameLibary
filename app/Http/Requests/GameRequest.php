<?php

namespace App\Http\Requests;

use App\Models\Game;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GameRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'genre' => ['required', Rule::in(Game::GENRES)],
            'platform' => ['required', Rule::in(Game::PLATFORMS)],
            'developer' => ['nullable', 'string', 'max:255'],
            'publisher' => ['nullable', 'string', 'max:255'],
            'release_date' => ['nullable', 'date', 'before_or_equal:'.now()->addDays(365)->toDateString()],
            'rating' => ['nullable', 'numeric', 'min:0', 'max:10'],
            'esrb_rating' => ['nullable', Rule::in(['E', 'E10+', 'T', 'M', 'AO', 'RP'])],
            'status' => ['required', Rule::in(Game::STATUSES)],
            'is_public' => ['sometimes', 'boolean'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['exists:tags,id'],
        ];
    }
}
