<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Request untuk /api/tarik-data. Tanpa token user; akses dijaga shared secret
 * header X-Tarik-Data-Key yang harus sama dengan services.tarik_data.key.
 */
class TarikDataRequest extends FormRequest
{
    public function authorize(): bool
    {
        $key = (string) config('services.tarik_data.key');

        return $key !== '' && hash_equals($key, (string) $this->header('X-Tarik-Data-Key'));
    }

    public function rules(): array
    {
        return [
            'email' => 'required_without:all|nullable|email',
            'all' => 'nullable|boolean',
            'search' => 'nullable|string|max:100',
            'page' => 'nullable|integer|min:1',
            'per_page' => 'nullable|integer|min:1|max:100',
        ];
    }
}
