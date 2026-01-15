@extends('layouts.app')

@section('title', 'Мои места хранения')

@section('content')
    <div class="container py-5">
        <div class="glass-card mb-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <h1 class="mb-0 text-white-shadow">
                    <i class="bi bi-house-door me-2"></i>Мои места хранения
                </h1>
                <a href="{{ route('places.create') }}" class="btn btn-success-modern btn-modern mt-2 mt-md-0">
                    <i class="bi bi-plus-lg me-2"></i> Добавить место
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success-modern alert-modern alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if($places->isEmpty())
            <div class="glass-card text-center py-5">
                <i class="bi bi-inbox" style="font-size: 4rem; color: rgba(255,255,255,0.7);"></i>
                <h4 class="text-white-shadow mt-3">У вас пока нет мест хранения</h4>
                <p class="text-white-shadow mt-2" style="opacity: 0.8;">Добавьте первое место, чтобы начать!</p>
                <a href="{{ route('places.create') }}" class="btn btn-primary-modern btn-modern mt-3">
                    <i class="bi bi-plus-circle me-2"></i> Добавить место
                </a>
            </div>
        @else
            <div class="row">
                @foreach($places as $place)
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card-modern h-100">
                            <div class="card-body d-flex flex-column p-4">
                                <h5 class="card-title text-white-shadow mb-3" style="font-size: 1.5rem; font-weight: 700;">
                                    {{ $place->name }}
                                </h5>
                                <p class="card-text text-white-shadow flex-grow-1" style="opacity: 0.85;">
                                    {{ Str::limit($place->description ?? 'Без описания', 100) }}
                                </p>

                                <div class="mb-3">
                                    @if($place->repair) 
                                        <span class="badge badge-modern" style="background: rgba(255, 193, 7, 0.3); color: #856404;">
                                            <i class="bi bi-tools me-1"></i>Ремонт / Мойка
                                        </span> 
                                    @endif
                                    @if(!$place->work) 
                                        <span class="badge badge-modern" style="background: rgba(235, 51, 73, 0.3); color: #7f1d1d;">
                                            <i class="bi bi-x-circle me-1"></i>Не в работе
                                        </span> 
                                    @endif
                                </div>

                                <p class="text-white-shadow mb-3" style="opacity: 0.9;">
                                    <i class="bi bi-box-seam me-1"></i>Вещей здесь: <strong>{{ $place->things()->count() }}</strong>
                                </p>

                                <div class="mt-auto d-flex gap-2 flex-wrap">
                                    <a href="{{ route('places.edit', $place) }}" class="btn btn-primary-modern btn-sm btn-modern flex-fill">
                                        <i class="bi bi-pencil me-1"></i> Редактировать
                                    </a>
                                    <form action="{{ route('places.destroy', $place) }}" method="POST" class="flex-fill">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger-modern btn-sm btn-modern w-100" onclick="return confirm('Удалить место?')">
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
