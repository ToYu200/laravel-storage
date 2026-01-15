@extends('layouts.app')

@section('title', 'Передать вещь')

@section('content')
    <div class="container py-5">
        <div class="glass-card">
            <h1 class="mb-4 text-white-shadow">
                <i class="bi bi-arrow-right-circle me-2"></i>Передать вещь: {{ $thing->name }}
            </h1>

            <form action="{{ route('things.transfer.store', $thing) }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label for="user_id" class="form-label text-white-shadow mb-2" style="font-weight: 600;">Кому передать</label>
                    <select name="user_id" id="user_id" class="form-control-modern @error('user_id') is-invalid @enderror" required>
                        <option value="">-- Выберите пользователя --</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                        @endforeach
                    </select>
                    @error('user_id')
                        <div class="invalid-feedback text-white-shadow">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="amount" class="form-label text-white-shadow mb-2" style="font-weight: 600;">Количество</label>
                    <input type="number" name="amount" id="amount" class="form-control-modern @error('amount') is-invalid @enderror"
                           value="{{ old('amount', 1) }}" min="1" max="{{ $thing->available_amount }}" required placeholder="Количество">
                    <small class="text-white-shadow mt-2 d-block" style="opacity: 0.8;">
                        <i class="bi bi-info-circle me-1"></i>Доступно для передачи: <strong>{{ $thing->available_amount }}</strong> шт.
                    </small>
                    @error('amount')
                        <div class="invalid-feedback text-white-shadow">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-3 flex-wrap">
                    <button type="submit" class="btn btn-primary-modern btn-modern">
                        <i class="bi bi-send me-2"></i>Передать
                    </button>
                    <a href="{{ route('things.index') }}" class="btn btn-secondary-modern btn-modern">
                        <i class="bi bi-x-circle me-2"></i>Отмена
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
