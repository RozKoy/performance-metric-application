<?php

namespace App\Http\Requests\Web\Management\Units;

use App\Support\Permissions;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class StoreUnitRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can(Permissions::UNITS_CREATE) ?? false;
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
            'code'          => ['required', 'string', 'max:50', Rule::unique('units', 'code')],
            'name'          => ['required', 'string', 'max:255'],
            'description'   => ['nullable', 'string', 'max:500'],
            'unit_level_id' => ['required', 'uuid', Rule::exists('unit_levels', 'id')->whereNull('deleted_at')],
            'parent_id'     => ['nullable', 'uuid', Rule::exists('units', 'id')->whereNull('deleted_at')],
            'users'         => ['array'],
            'users.*'       => ['uuid', Rule::exists('users', 'id')],
        ];
    }
}
