<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool 
    { 
        return true; 
    }

    public function rules(): array
    {
        return [
            'login'=> ['required', 'min:6', 'regex:/^[a-zA-Z0-9]+$/', 'unique:users,login'],
            'password'=> ['required', 'min:8', 'confirmed'],
            'fio'=> ['required', 'string', 'max:255'],
            'phone'=> ['required', 'string', 'max:20'],
            'email'=> ['required', 'email', 'unique:users,email'],
        ];
    }

    public function messages(): array
    {
        return [
            'login.required' => 'Логин обязателен',
            'login.min' => 'Логин должен содержать минимум 6 символов',
            'login.regex' => 'Логин может содержать только латинские буквы и цифры',
            'login.unique' => 'Такой логин уже существует',
            'password.required' => 'Пароль обязателен',
            'password.min' => 'Пароль должен содержать минимум 8 символов',
            'password.confirmed' => 'Пароли не совпадают',
            'fio.required' => 'ФИО обязательно',
            'phone.required' => 'Телефон обязателен',
            'email.required' => 'Email обязателен',
            'email.email' => 'Некорректный email',
            'email.unique' => 'Такой email уже зарегистрирован',
        ];
    }
}