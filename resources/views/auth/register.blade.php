@extends('welcome')
@section('title', 'Регистрация')
@section('content')
<div class="row">
    <div class="col">
        <div class="card">
            <h3 class="mb-4 text-center">Регистрация на портале Конференции.РФ</h3>
            <form action="{{ route('register') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Логин *</label>
                    <input type="text" name="login" class="form-control @error('login') is-invalid @enderror" value="{{ old('login') }}" required>
                    <small class="text-muted">Минимум 6 символов, латинские буквы и цифры</small>
                    @error('login') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Пароль *</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                    <small class="text-muted">Минимум 8 символов</small>
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Подтверждение пароля *</label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">ФИО *</label>
                    <input type="text" name="fio" class="form-control @error('fio') is-invalid @enderror" value="{{ old('fio') }}" required>
                    @error('fio') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Телефон *</label>
                    <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}" required>
                    @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Email *</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <button type="submit" class="btn btn-primary w-100">Зарегистрироваться</button>
            </form>
            <p class="mt-3 text-center mb-0">Уже зарегистрированы? <a href="{{ route('login') }}">Войти</a></p>
        </div>
    </div>
</div>
@endsection