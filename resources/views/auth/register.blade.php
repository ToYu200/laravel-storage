@extends('layouts.app')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="glass-card">
                    <h1 class="mb-4 text-white-shadow text-center">
                        <i class="bi bi-person-plus me-2"></i>Регистрация
                    </h1>

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="mb-4">
                            <label class="form-label text-white-shadow mb-2" style="font-weight: 600;">Имя</label>
                            <input type="text" name="name" class="form-control-modern" required placeholder="Введите ваше имя">
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-white-shadow mb-2" style="font-weight: 600;">Email</label>
                            <input type="email" name="email" class="form-control-modern" required placeholder="Введите ваш email">
                            @error('email')
                                <div class="text-white-shadow mt-2" style="opacity: 0.9;">
                                    <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-white-shadow mb-2" style="font-weight: 600;">Пароль</label>
                            <input type="password" name="password" class="form-control-modern" required placeholder="Введите пароль">
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-white-shadow mb-2" style="font-weight: 600;">Подтверждение пароля</label>
                            <input type="password" name="password_confirmation" class="form-control-modern" required placeholder="Подтвердите пароль">
                        </div>

                        <button type="submit" class="btn btn-success-modern btn-modern w-100 mb-3">
                            <i class="bi bi-person-plus me-2"></i>Зарегистрироваться
                        </button>
                    </form>

                    <div class="text-center">
                        <p class="text-white-shadow" style="opacity: 0.9;">
                            Уже есть аккаунт? 
                            <a href="{{ route('login') }}" class="text-white-shadow" style="text-decoration: underline; font-weight: 600;">Войти</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
