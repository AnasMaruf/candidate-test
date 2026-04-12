<?php

namespace App\Http\Requests\CltLayer;

use App\Enums\LayerAngle;
use App\Enums\LayerGrade;
use App\Models\CltLayer;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCltLayerRequest extends FormRequest
{
    public function authorize(): bool
    {
        $layer = $this->route('clt_layer') ?? $this->route('cltLayer');

        return $layer instanceof CltLayer && ($this->user()?->can('update', $layer) ?? false);
    }

    public function rules(): array
    {
        return [
            'clt_layup_id' => ['required', 'integer', Rule::exists('clt_layups', 'id')],
            'layer_order' => ['required', 'integer', 'min:1', 'max:99'],
            'thickness' => ['required', 'numeric', 'min:0.01'],
            'width' => ['required', 'numeric', 'min:1'],
            'angle' => ['required', Rule::enum(LayerAngle::class)],
            'grade' => ['required', Rule::enum(LayerGrade::class)],
        ];
    }
}
