<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;

class UpdateStatusRequest extends FormRequest
{
    public function authorize(): bool 
    { 
        return true; 
    }

    public function rules(): array
    {
        return [
            'status' => ['required', 'in:new,scheduled,completed'],
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => 'Выберите статус',
            'status.in' => 'Недопустимый статус заявки',
        ];
    }
}