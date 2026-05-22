<?php

namespace App\Http\Requests;

use App\Enums\PointRecordStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePointRecordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', \App\Models\PointRecord::class);
    }

    public function rules(): array
    {
        return [
            'action' => ['required', Rule::in(['iniciar', 'pausa', 'finalizar'])],
        ];
    }

    public function status(): PointRecordStatus
    {
        return match ($this->string('action')->toString()) {
            'iniciar' => PointRecordStatus::Start,
            'pausa' => PointRecordStatus::Pause,
            'finalizar' => PointRecordStatus::End,
        };
    }
}
