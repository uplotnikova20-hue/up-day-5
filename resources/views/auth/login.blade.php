@extends('welcome')
@section('title', 'Вход')
@section('content')
<div class="row">
    <div class="col">
        <div class="card">
            <h3 class="mb-4 text-center">Вход в систему</h3>
            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Логин</label>
                    <input type="text" name="login" class="form-control @error('login') is-invalid @enderror" value="{{ old('login') }}" required>
                    @error('login') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Пароль</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Войти</button>
            </form>
            <p class="mt-3 text-center mb-0">Еще не зарегистрированы? <a href="{{ route('register') }}">Регистрация</a></p>
        </div>
    </div>
</div>
@endsection