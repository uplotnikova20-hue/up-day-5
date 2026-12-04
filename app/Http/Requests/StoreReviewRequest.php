<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;

class StoreReviewRequest extends FormRequest
{
    public function authorize(): bool 
    { 
        return true; 
    }

    public function rules(): array
    {
        return [
            'booking_id' => ['required', 'exists:bookings,id'],
            'text' => ['required', 'string', 'min:10'],
            'rating'=> ['required', 'integer', 'min:1', 'max:5'],
        ];
    }

    public function messages(): array
    {
        return [
            'booking_id.required' => 'Не указана заявка',
            'text.required' => 'Введите текст отзыва',
            'text.min' => 'Отзыв должен содержать минимум 10 символов',
            'rating.required' => 'Укажите оценку',
            'rating.min' => 'Минимальная оценка — 1',
            'rating.max' => 'Максимальная оценка — 5',
        ];
    }
}