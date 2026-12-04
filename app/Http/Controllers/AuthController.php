<?php
namespace App\Http\Controllers;
use App\Models\User;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\LoginRequest;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showRegister() { return view('auth.register'); }

    public function register(RegisterRequest $request)
    {
        User::create([
            'login'    => $request->login,
            'password' => Hash::make($request->password),
            'fio'      => $request->fio,
            'phone'    => $request->phone,
            'email'    => $request->email,
        ]);
        return redirect()->route('login')->with('success', 'Регистрация успешна! Войдите в систему.');
    }

    public function showLogin() { return view('auth.login'); }

    public function login(LoginRequest $request)
    {
        $user = User::where('login', $request->login)->first();
        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors(['login' => 'Неверный логин или пароль'])->withInput();
        }
        session(['user_id' => $user->id, 'user_role' => $user->role, 'user_name' => $user->fio]);
        return $user->role === 'admin'
            ? redirect()->route('admin.index')
            : redirect()->route('dashboard');
    }

    public function logout()
    {
        session()->flush();
        return redirect()->route('login');
    }
}