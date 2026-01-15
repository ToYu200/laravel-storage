@extends('layouts.app')

@section('title', 'Редактировать вещь')

@section('content')
    <div class="container py-5">
        <div class="glass-card">
            <h1 class="mb-4 text-white-shadow">
                <i class="bi bi-pencil-square me-2"></i>Редактировать вещь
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

            <form action="{{ route('things.update', $thing) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="form-label text-white-shadow mb-2" style="font-weight: 600;">
                        Название <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="name" class="form-control-modern @error('name') is-invalid @enderror"
                           value="{{ old('name', $thing->name) }}" required placeholder="Введите название вещи">
                    @error('name')
                        <div class="invalid-feedback text-white-shadow">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label text-white-shadow mb-2" style="font-weight: 600;">Описание</label>
                    <textarea name="description" class="form-control-modern @error('description') is-invalid @enderror" rows="4" placeholder="Опишите вещь">{{ old('description', $thing->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback text-white-shadow">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label text-white-shadow mb-2" style="font-weight: 600;">Гарантия / срок годности</label>
                    <input type="date" name="wrnt" class="form-control-modern @error('wrnt') is-invalid @enderror"
                           value="{{ old('wrnt', $thing->wrnt ? $thing->wrnt->format('Y-m-d') : '') }}">
                    @error('wrnt')
                        <div class="invalid-feedback text-white-shadow">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="amount" class="form-label text-white-shadow mb-2" style="font-weight: 600;">
                        Количество <span class="text-danger">*</span>
                    </label>
                    <input type="number" name="amount" id="amount" class="form-control-modern @error('amount') is-invalid @enderror"
                           value="{{ old('amount', $thing->amount) }}" min="1" required placeholder="Количество">
                    @error('amount')
                        <div class="invalid-feedback text-white-shadow">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="place_id" class="form-label text-white-shadow mb-2" style="font-weight: 600;">Место хранения</label>
                    <select name="place_id" id="place_id" class="form-control-modern @error('place_id') is-invalid @enderror">
                        <option value="">-- Не выбрано --</option>
                        @foreach(auth()->user()->places as $place)
                            <option value="{{ $place->id }}" {{ old('place_id', $thing->place_id) == $place->id ? 'selected' : '' }}>
                                {{ $place->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('place_id')
                        <div class="invalid-feedback text-white-shadow">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-3 flex-wrap">
                    <button type="submit" class="btn btn-primary-modern btn-modern">
                        <i class="bi bi-check-circle me-2"></i>Сохранить изменения
                    </button>
                    <a href="{{ route('things.index') }}" class="btn btn-secondary-modern btn-modern">
                        <i class="bi bi-x-circle me-2"></i>Отмена
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
