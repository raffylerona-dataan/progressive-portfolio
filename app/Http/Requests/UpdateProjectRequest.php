<?php

namespace App\Http\Requests;

use Closure;
use Illuminate\Foundation\Http\FormRequest;

class UpdateProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->is_owner === true;
    }

    public function rules(): array
    {
        $safeLink = function (string $attribute, mixed $value, Closure $fail): void {
            if (!is_string($value)) {
                return;
            }

            $localImage = str_starts_with($value, '/images/')
                && !str_contains($value, '..')
                && !str_contains($value, '\\')
                && !preg_match('/[\x00-\x1f\x7f]/', $value);
            $webUrl = filter_var($value, FILTER_VALIDATE_URL)
                && in_array(strtolower((string) parse_url($value, PHP_URL_SCHEME)), ['http', 'https'], true);

            if (!$localImage && !$webUrl) {
                $fail('Use an HTTP(S) URL or a local path beginning with /images/.');
            }
        };

        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'category' => ['required', 'string', 'max:255'],
            'technologies' => ['nullable', 'string', 'max:255'],
            'project_url' => ['nullable', 'string', 'max:2048', $safeLink],
            'image_url' => ['nullable', 'string', 'max:2048', $safeLink],
        ];
    }
}
