@extends('layouts.app')

@section('title', 'Редактировать место хранения')

@section('content')
    <div class="container py-5">
        <div class="glass-card">
            <h1 class="mb-4 text-white-shadow">
                <i class="bi bi-pencil-square me-2"></i>Редактировать место хранения
            </h1>

            <form action="{{ route('places.update', $place) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label for="name" class="form-label text-white-shadow mb-2" style="font-weight: 600;">
                        Название <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="name" id="name" class="form-control-modern @error('name') is-invalid @enderror"
                           value="{{ old('name', $place->name) }}" required placeholder="Введите название места">
                    @error('name')
                        <div class="invalid-feedback text-white-shadow">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="description" class="form-label text-white-shadow mb-2" style="font-weight: 600;">Описание</label>
                    <textarea name="description" id="description" class="form-control-modern @error('description') is-invalid @enderror" rows="4" placeholder="Опишите место">{{ old('description', $place->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback text-white-shadow">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <div class="form-check" style="background: rgba(255,255,255,0.2); padding: 1rem; border-radius: 12px;">
                        <input type="checkbox" name="repair" id="repair" class="form-check-input" {{ old('repair', $place->repair) ? 'checked' : '' }} style="width: 1.25rem; height: 1.25rem;">
                        <label for="repair" class="form-check-label text-white-shadow ms-2" style="font-weight: 500;">
                            Это место для ремонта / мойки
                        </label>
                    </div>
                </div>

                <div class="mb-4">
                    <div class="form-check" style="background: rgba(255,255,255,0.2); padding: 1rem; border-radius: 12px;">
                        <input type="checkbox" name="work" id="work" class="form-check-input" {{ old('work', $place->work) ? 'checked' : '' }} style="width: 1.25rem; height: 1.25rem;">
                        <label for="work" class="form-check-label text-white-shadow ms-2" style="font-weight: 500;">
                            Место в работе (активно)
                        </label>
                    </div>
                </div>

                <div class="d-flex gap-3 flex-wrap">
                    <button type="submit" class="btn btn-primary-modern btn-modern">
                        <i class="bi bi-check-circle me-2"></i>Сохранить изменения
                    </button>
                    <a href="{{ route('places.index') }}" class="btn btn-secondary-modern btn-modern">
                        <i class="bi bi-x-circle me-2"></i>Отмена
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
