<?php

namespace App\Http\Requests\Web\Management\Units;

use App\Models\Unit;
use App\Support\Permissions;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateUnitRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can(Permissions::UNITS_UPDATE) ?? false;
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $code = $this->input('code');
        $name = $this->input('name');

        $this->merge([
            'code' => is_string($code) ? trim($code) : $code,
            'name' => is_string($name) ? trim($name) : $name,
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $unit = $this->route('unit');

        $forbiddenParentIds = $unit instanceof Unit
            ? [$unit->id, ...$unit->descendantIds()]
            : [];

        return [
            'code'          => ['required', 'string', 'max:50', Rule::unique('units', 'code')->ignore($unit)],
            'name'          => ['required', 'string', 'max:255'],
            'description'   => ['nullable', 'string', 'max:500'],
            'unit_level_id' => ['required', 'uuid', Rule::exists('unit_levels', 'id')->whereNull('deleted_at')],
            'parent_id'     => ['nullable', 'uuid', Rule::exists('units', 'id')->whereNull('deleted_at'), Rule::notIn($forbiddenParentIds)],
            'users'         => ['array'],
            'users.*'       => ['uuid', Rule::exists('users', 'id')],
        ];
    }

    /**
     * Get the custom validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'parent_id.not_in' => __('message.management.units.validation.parent_invalid'),
        ];
    }
}
