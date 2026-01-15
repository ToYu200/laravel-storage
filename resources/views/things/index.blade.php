@extends('layouts.app')

@section('title', 'Мои вещи')

@section('content')
    <div class="container py-5">
        <!-- Заголовок и кнопка добавления -->
        <div class="glass-card mb-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <h1 class="mb-0 text-white-shadow">
                    <i class="bi bi-box-seam me-2"></i>Мои вещи
                </h1>
                <a href="{{ route('things.create') }}" class="btn btn-success-modern btn-modern mt-2 mt-md-0">
                    <i class="bi bi-plus-lg me-2"></i> Добавить вещь
                </a>
            </div>
        </div>

        <!-- Уведомление об успехе -->
        @if(session('success'))
            <div class="alert alert-success-modern alert-modern alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Пустой список -->
        @if($things->isEmpty())
            <div class="glass-card text-center py-5">
                <i class="bi bi-inbox" style="font-size: 4rem; color: rgba(255,255,255,0.7);"></i>
                <h4 class="text-white-shadow mt-3">У вас пока нет вещей</h4>
                <p class="text-white-shadow mt-2" style="opacity: 0.8;">Добавьте первую вещь, чтобы начать!</p>
                <a href="{{ route('things.create') }}" class="btn btn-primary-modern btn-modern mt-3">
                    <i class="bi bi-plus-circle me-2"></i> Добавить вещь
                </a>
            </div>
        @else
            <!-- Список вещей в карточках -->
            <div class="row">
                @foreach($things as $thing)
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card-modern h-100">
                            <div class="card-body d-flex flex-column p-4">
                                <h5 class="card-title text-white-shadow mb-3" style="font-size: 1.5rem; font-weight: 700;">
                                    {{ $thing->name }}
                                </h5>

                                <p class="card-text text-white-shadow flex-grow-1" style="opacity: 0.85;">
                                    {{ Str::limit($thing->description ?? 'Без описания', 100) }}
                                </p>

                                @if($thing->wrnt)
                                    <p class="text-white-shadow small mb-2" style="opacity: 0.8;">
                                        <i class="bi bi-calendar-check me-1"></i>Гарантия до: {{ $thing->wrnt->format('d.m.Y') }}
                                    </p>
                                @endif

                                <p class="text-white-shadow mb-3" style="opacity: 0.9;">
                                    <i class="bi bi-123 me-1"></i>Количество: <strong>{{ $thing->amount }}</strong> шт. 
                                    <span style="opacity: 0.7;">(доступно: {{ $thing->available_amount }})</span>
                                </p>

                                <!-- Кнопки действий -->
                                <div class="mt-auto d-flex gap-2 flex-wrap">
                                    <a href="{{ route('things.edit', $thing) }}" class="btn btn-primary-modern btn-sm btn-modern flex-fill">
                                        <i class="bi bi-pencil me-1"></i> Редактировать
                                    </a>
                                    <form action="{{ route('things.transfer', $thing) }}" method="GET" class="flex-fill">
                                        <button type="submit" class="btn btn-info-modern btn-sm btn-modern w-100">
                                            <i class="bi bi-arrow-right-circle me-1"></i> Передать
                                        </button>
                                    </form>
                                    <form action="{{ route('things.destroy', $thing) }}" method="POST" class="flex-fill">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger-modern btn-sm btn-modern w-100" onclick="return confirm('Удалить вещь?')">
                                            <i class="bi bi-trash me-1"></i> Удалить
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
