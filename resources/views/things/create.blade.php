@extends('layouts.app')

@section('title', 'Добавить вещь')

@section('content')
    <div class="container py-5">
        <div class="glass-card">
            <h1 class="mb-4 text-white-shadow">
                <i class="bi bi-plus-circle me-2"></i>Добавить новую вещь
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

            <form action="{{ route('things.store') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="form-label text-white-shadow mb-2" style="font-weight: 600;">
                        Название <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="name" class="form-control-modern" required value="{{ old('name') }}" placeholder="Введите название вещи">
                </div>

                <div class="mb-4">
                    <label class="form-label text-white-shadow mb-2" style="font-weight: 600;">Описание</label>
                    <textarea name="description" class="form-control-modern" rows="4" placeholder="Опишите вещь (необязательно)">{{ old('description') }}</textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label text-white-shadow mb-2" style="font-weight: 600;">Гарантия / срок годности</label>
                    <input type="date" name="wrnt" class="form-control-modern" value="{{ old('wrnt') }}">
                </div>
                
                <div class="mb-4">
                    <label for="amount" class="form-label text-white-shadow mb-2" style="font-weight: 600;">
                        Количество <span class="text-danger">*</span>
                    </label>
                    <input type="number" name="amount" id="amount" class="form-control-modern @error('amount') is-invalid @enderror"
                           value="{{ old('amount', 1) }}" min="1" required placeholder="Количество">
                    @error('amount')
                        <div class="invalid-feedback text-white-shadow">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-4">
                    <label for="place_id" class="form-label text-white-shadow mb-2" style="font-weight: 600;">Место хранения</label>
                    <select name="place_id" id="place_id" class="form-control-modern @error('place_id') is-invalid @enderror">
                        <option value="">-- Не выбрано --</option>
                        @foreach(auth()->user()->places as $place)
                            <option value="{{ $place->id }}" {{ old('place_id') == $place->id ? 'selected' : '' }}>
                                {{ $place->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('place_id')
                        <div class="invalid-feedback text-white-shadow">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-3 flex-wrap">
                    <button type="submit" class="btn btn-success-modern btn-modern">
                        <i class="bi bi-check-circle me-2"></i>Сохранить вещь
                    </button>
                    <a href="{{ route('things.index') }}" class="btn btn-secondary-modern btn-modern">
                        <i class="bi bi-x-circle me-2"></i>Отмена
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
