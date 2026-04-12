<?php

namespace App\Http\Requests\CltLayup;

use App\Enums\LayupStatus;
use App\Models\CltLayup;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCltLayupRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', CltLayup::class) ?? false;
    }

    public function rules(): array
    {
        return [
            'supplier_id' => ['required', 'integer', Rule::exists('suppliers', 'id')],
            'name' => ['required', 'string', 'max:255'],
            'thickness' => ['required', 'string', 'max:50'],
            'ply_count' => ['required', 'integer', 'min:1', 'max:99'],
            'species_grade' => ['required', 'string', 'max:255'],
            'revision' => ['required', 'string', 'max:50'],
            'status' => ['required', Rule::enum(LayupStatus::class)],
        ];
    }
}
