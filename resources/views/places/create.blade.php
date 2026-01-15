@extends('layouts.app')

@section('title', 'Добавить место хранения')

@section('content')
    <div class="container py-5">
        <div class="glass-card">
            <h1 class="mb-4 text-white-shadow">
                <i class="bi bi-plus-circle me-2"></i>Добавить новое место хранения
            </h1>

            @if($errors->any())
                <div class="alert alert-danger-modern alert-modern mb-4">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('places.store') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="form-label text-white-shadow mb-2" style="font-weight: 600;">
                        Название <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="name" class="form-control-modern" required value="{{ old('name') }}" placeholder="Введите название места">
                </div>

                <div class="mb-4">
                    <label class="form-label text-white-shadow mb-2" style="font-weight: 600;">Описание</label>
                    <textarea name="description" class="form-control-modern" rows="4" placeholder="Опишите место (необязательно)">{{ old('description') }}</textarea>
                </div>

                <div class="mb-4">
                    <div class="form-check" style="background: rgba(255,255,255,0.2); padding: 1rem; border-radius: 12px;">
                        <input type="checkbox" name="repair" class="form-check-input" id="repair" {{ old('repair') ? 'checked' : '' }} style="width: 1.25rem; height: 1.25rem;">
                        <label class="form-check-label text-white-shadow ms-2" for="repair" style="font-weight: 500;">
                            Это место для ремонта / мойки
                        </label>
                    </div>
                </div>

                <div class="mb-4">
                    <div class="form-check" style="background: rgba(255,255,255,0.2); padding: 1rem; border-radius: 12px;">
                        <input type="checkbox" name="work" class="form-check-input" id="work" {{ old('work', true) ? 'checked' : '' }} style="width: 1.25rem; height: 1.25rem;">
                        <label class="form-check-label text-white-shadow ms-2" for="work" style="font-weight: 500;">
                            Место в работе (активно)
                        </label>
                    </div>
                </div>

                <div class="d-flex gap-3 flex-wrap">
                    <button type="submit" class="btn btn-success-modern btn-modern">
                        <i class="bi bi-check-circle me-2"></i>Сохранить место
                    </button>
                    <a href="{{ route('places.index') }}" class="btn btn-secondary-modern btn-modern">
                        <i class="bi bi-x-circle me-2"></i>Отмена
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
