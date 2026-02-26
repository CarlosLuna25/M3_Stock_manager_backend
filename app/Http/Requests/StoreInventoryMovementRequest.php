<?php

namespace App\Http\Requests;

use App\Models\InventoryMovement;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreInventoryMovementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'type' => 'required|in:entrada,salida,transferencia,ajuste',
            'material_id' => 'required|exists:materials,id',
            'quantity' => 'required|integer', // positivo o negativo según tipo
            'unit_cost' => 'nullable|numeric|min:0',
            'note' => 'nullable|string|max:1000',
            'movement_date' => 'required|date',
            'project_id' => 'nullable|exists:projects,id',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $type = $this->input('type');
            $quantity = (int) $this->input('quantity');

            if (in_array($type, [InventoryMovement::TYPE_ENTRADA, InventoryMovement::TYPE_AJUSTE]) && $quantity < 0) {
                $validator->errors()->add('quantity', 'Para entrada o ajuste positivo la cantidad debe ser positiva.');
            }
            if (in_array($type, [InventoryMovement::TYPE_SALIDA, InventoryMovement::TYPE_TRANSFERENCIA]) && $quantity > 0) {
                $validator->errors()->add('quantity', 'Para salida o transferencia la cantidad debe ser negativa.');
            }
            if (in_array($type, [InventoryMovement::TYPE_SALIDA, InventoryMovement::TYPE_TRANSFERENCIA]) && $quantity < 0) {
                $material = \App\Models\Material::find($this->input('material_id'));
                if ($material && $material->stock + $quantity < 0) {
                    $validator->errors()->add('quantity', 'No hay stock suficiente. Stock actual: ' . $material->stock);
                }
            }
        });
    }
}
