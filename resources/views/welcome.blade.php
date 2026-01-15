@extends('layouts.app')

@section('title', 'Главная страница')

@section('content')
    <div class="container py-5">
        <!-- Заголовок -->
        <div class="text-center mb-5">
            <h1 class="display-3 fw-bold text-white-shadow mb-4" style="font-size: 3.5rem;">
                Добро пожаловать в<br>Storage of Things!
            </h1>
            <p class="lead text-white-shadow mt-3" style="font-size: 1.5rem; font-weight: 400;">
                Организуйте хранение своих вещей и делитесь ими с друзьями
            </p>
        </div>

        <!-- Кнопки действий -->
        <div class="row justify-content-center mb-5">
            @auth
                <div class="col-md-4 mb-3">
                    <a href="{{ route('things.index') }}" class="btn btn-primary-modern btn-modern btn-lg w-100" style="padding: 1.5rem 2rem; font-size: 1.25rem;">
                        <i class="bi bi-box-seam me-2"></i> Мои вещи
                    </a>
                </div>
                <div class="col-md-4 mb-3">
                    <a href="{{ route('places.index') }}" class="btn btn-success-modern btn-modern btn-lg w-100" style="padding: 1.5rem 2rem; font-size: 1.25rem;">
                        <i class="bi bi-house-door me-2"></i> Мои места хранения
                    </a>
                </div>
            @else
                <div class="col-md-6 mb-4">
                    <a href="{{ route('register') }}" class="btn btn-success-modern btn-modern btn-lg w-100">
                        <i class="bi bi-person-plus me-2"></i> Зарегистрироваться
                    </a>
                </div>
            @endauth
        </div>
        @auth
            <div class="row justify-content-center mt-4">
                <div class="col-md-6 mb-4">
                    <a href="{{ route('received.things') }}" class="btn btn-info-modern btn-modern btn-lg w-100">
                        <i class="bi bi-gift me-2"></i> Вещи, которые мне передали
                    </a>
                </div>
            </div>
        @endauth

        <!-- Преимущества (карточки) -->
        <div class="row text-center mt-5">
            <div class="col-md-4 mb-4">
                <div class="card-modern h-100">
                    <div class="card-body p-4">
                        <div class="mb-4">
                            <i class="bi bi-shield-lock-fill" style="font-size: 4rem; color: rgba(255,255,255,0.8);"></i>
                        </div>
                        <h5 class="card-title text-white-shadow mb-3" style="font-size: 1.5rem;">Защита ваших вещей</h5>
                        <p class="card-text text-white-shadow" style="opacity: 0.9;">
                            Только вы решаете, кому и на какое время передать вещь
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card-modern h-100">
                    <div class="card-body p-4">
                        <div class="mb-4">
                            <i class="bi bi-list-check" style="font-size: 4rem; color: rgba(255,255,255,0.8);"></i>
                        </div>
                        <h5 class="card-title text-white-shadow mb-3" style="font-size: 1.5rem;">Простота управления</h5>
                        <p class="card-text text-white-shadow" style="opacity: 0.9;">
                            Всё в одном месте: вещи, места хранения, история использования
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card-modern h-100">
                    <div class="card-body p-4">
                        <div class="mb-4">
                            <i class="bi bi-people-fill" style="font-size: 4rem; color: rgba(255,255,255,0.8);"></i>
                        </div>
                        <h5 class="card-title text-white-shadow mb-3" style="font-size: 1.5rem;">Обмен с друзьями</h5>
                        <p class="card-text text-white-shadow" style="opacity: 0.9;">
                            Делитесь вещами с друзьями и знакомыми
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Призыв к действию (кнопка внизу) -->
        @guest
            <div class="text-center mt-5">
                <a href="{{ route('register') }}" class="btn btn-success-modern btn-modern btn-lg px-5">
                    <i class="bi bi-person-plus me-2"></i> Зарегистрироваться
                </a>
            </div>
        @else
            <div class="text-center mt-5">
                <a href="{{ route('things.create') }}" class="btn btn-primary-modern btn-modern btn-lg px-5">
                    <i class="bi bi-plus-circle me-2"></i> Добавить вещь
                </a>
            </div>
        @endguest
    </div>
@endsection
