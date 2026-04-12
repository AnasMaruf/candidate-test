<?php

namespace App\Http\Requests\CltLayup;

use App\Enums\ImportConflictStrategy;
use App\Models\Supplier;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ImportLayupRequest extends FormRequest
{
    public function authorize(): bool
    {
        $supplier = $this->route('supplier');

        return $supplier instanceof Supplier && ($this->user()?->can('update', $supplier) ?? false);
    }

    public function rules(): array
    {
        return [
            'import_file' => ['required_without:pending_import_id', 'file', 'extensions:csv,xlsx,json'],
            'conflict_strategy' => ['required_without:pending_import_id', Rule::enum(ImportConflictStrategy::class)],
            'dry_run' => ['nullable', 'boolean'],
            'pending_import_id' => ['nullable', 'string'],
            'conflict_resolutions' => ['required_with:pending_import_id'],
        ];
    }

    public function messages(): array
    {
        return [
            'import_file.extensions' => 'The import file must be a file of type: csv, xlsx, json.',
        ];
    }
}
