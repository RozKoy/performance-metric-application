<?php

namespace App\Http\Requests\Web\Management\UnitLevels;

use App\Support\Permissions;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateUnitLevelRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can(Permissions::UNIT_LEVELS_UPDATE) ?? false;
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
        return [
            'code'        => ['required', 'string', 'max:50', Rule::unique('unit_levels', 'code')->ignore($this->route('unitLevel'))],
            'name'        => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:500'],
            'position'    => ['required', 'integer', 'min:0'],
        ];
    }
}
