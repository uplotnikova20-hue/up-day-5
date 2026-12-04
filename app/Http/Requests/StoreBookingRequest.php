<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool 
    { 
        return true; 
    }

    public function rules(): array
    {
        return [
            'room_id'=> ['required', 'exists:rooms,id'],
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'payment_method' => ['required', 'in:card,cash,invoice'],
        ];
    }

    public function messages(): array
    {
        return [
            'room_id.required' => 'Выберите помещение',
            'room_id.exists' => 'Помещение не найдено',
            'start_date.required' => 'Укажите дату начала конференции',
            'start_date.after_or_equal' => 'Дата должна быть не раньше сегодня',
            'payment_method.required' => 'Выберите способ оплаты',
        ];
    }
}