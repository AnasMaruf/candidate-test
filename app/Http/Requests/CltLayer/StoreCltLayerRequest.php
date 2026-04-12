<?php

namespace App\Http\Requests\CltLayer;

use App\Enums\LayerAngle;
use App\Enums\LayerGrade;
use App\Models\CltLayer;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCltLayerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', CltLayer::class) ?? false;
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
